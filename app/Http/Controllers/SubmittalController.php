<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Services\Submittals\SubmittalAccess;
use App\Services\Submittals\SubmittalListing;
use App\Services\Submittals\SubmittalPayload;
use App\Services\Submittals\SubmittalReportRenderer;
use App\Services\Submittals\SubmittalResolver;
use App\Services\Submittals\SubmittalWriter;
use App\Support\SubmittalPermission;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * Thin HTTP layer for every registered submittal type.
 *
 * Type-specific behaviour lives in config/submittal-schemas/{type}.php and is
 * interpreted by the services below. Adding a submittal type requires no
 * changes to this controller.
 */
class SubmittalController extends Controller
{
    public function __construct(
        private readonly SubmittalResolver $resolver,
        private readonly SubmittalAccess $access,
        private readonly SubmittalListing $listing,
        private readonly SubmittalPayload $payload,
        private readonly SubmittalWriter $writer,
        private readonly SubmittalReportRenderer $report
    ) {}

    public function counts(Request $request): JsonResponse
    {
        $this->access->requireView($request);

        return response()->json([
            'unactioned_counts' => $this->listing->unactionedCounts(),
        ]);
    }

    public function index(Request $request)
    {
        if ($request->routeIs('submittals.index')) {
            $this->access->requireView($request);

            return redirect()->route('tr.index');
        }

        $definition = $this->resolver->definition($this->resolver->typeFrom($request));
        $this->access->requireView($request);

        if ($request->wantsJson()) {
            return $this->listing->paginate($request, $definition);
        }

        return view('pages.submittals', array_merge(
            $this->listing->pageDataFor($definition->type),
            ['companies' => Company::options()]
        ));
    }

    /**
     * Download the current listing view as a PDF report.
     */
    public function report(Request $request)
    {
        $definition = $this->resolver->definition($this->resolver->typeFrom($request));
        $this->access->requireView($request);

        $pdf = $this->report->render($request, $definition);

        return response($pdf['contents'], 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="'.$pdf['filename'].'"',
            'Content-Length' => (string) strlen($pdf['contents']),
            'Cache-Control' => 'private, max-age=0, must-revalidate',
        ]);
    }

    public function show(Request $request)
    {
        $definition = $this->resolver->definition($this->resolver->typeFrom($request));
        $this->access->requireView($request);

        return response()->json(
            $this->resolver->findRecordForResponse($request, $definition)
        );
    }

    public function store(Request $request)
    {
        $definition = $this->resolver->definition($this->resolver->typeFrom($request));

        $this->access->requireEntry($request, $definition->type);

        return response()->json(
            $this->writer->create($definition, $this->payload->forCreate($request, $definition)),
            JsonResponse::HTTP_CREATED
        );
    }

    public function update(Request $request)
    {
        $definition = $this->resolver->definition($this->resolver->typeFrom($request));
        $this->access->requireEntry($request, $definition->type);

        $record = $this->resolver->findRecord($request, $definition);
        $this->access->requireNotActioned($record, actionRoute: false);

        return response()->json($this->writer->update(
            $record,
            $this->payload->forUpdate($request, $definition, $record),
            $definition
        ));
    }

    /**
     * Response-stage endpoint used by the separate response form
     * (for example the contractor's response on an SVN). Requires the
     * type's entry permission and cannot run once the record is actioned.
     */
    public function respond(Request $request)
    {
        $definition = $this->resolver->definition($this->resolver->typeFrom($request));
        abort_unless($definition->isRespondable(), 404);

        $this->access->requireEntry($request, $definition->type);

        $record = $this->resolver->findRecord($request, $definition);
        $this->access->requireNotActioned($record, actionRoute: false);

        return response()->json($this->writer->update(
            $record,
            $this->payload->forRespond($request, $definition, $record),
            $definition
        ));
    }

    /**
     * Approver-only endpoint used by the separate "Take Action" form.
     */
    public function action(Request $request)
    {
        $definition = $this->resolver->definition($this->resolver->typeFrom($request));
        abort_unless($definition->isActionable(), 404);

        $this->access->require($request, SubmittalPermission::ACTION);

        $record = $this->resolver->findRecord($request, $definition);
        $this->access->requireNotActioned($record, actionRoute: true);

        return response()->json($this->writer->update(
            $record,
            $this->payload->forAction($request, $definition, $record),
            $definition
        ));
    }

    public function regenerate(Request $request)
    {
        $definition = $this->resolver->definition($this->resolver->typeFrom($request));
        $this->access->requireEntry($request, $definition->type);

        $record = $this->resolver->findRecord($request, $definition);

        return response()->json($this->writer->regenerate($record, $definition));
    }

    /**
     * Re-open an actioned record so it can be actioned again.
     */
    public function unaction(Request $request)
    {
        $definition = $this->resolver->definition($this->resolver->typeFrom($request));
        abort_unless($definition->isActionable(), 404);

        $this->access->require($request, SubmittalPermission::ACTION);

        $record = $this->resolver->findRecord($request, $definition);
        $this->access->requireActioned($record);
        $this->access->requireUnactionWithinWindow($record);

        return response()->json($this->writer->unaction($record, $definition));
    }

    public function destroy(Request $request)
    {
        $definition = $this->resolver->definition($this->resolver->typeFrom($request));
        $this->access->require($request, SubmittalPermission::DELETE);

        $record = $this->resolver->findRecord($request, $definition);

        return $this->writer->delete($record);
    }
}
