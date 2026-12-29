<?php

namespace App\Http\Controllers;

use App\Models\Attachment;
use App\Services\AttachmentService;
use App\Support\AttachmentTypes;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class AttachmentController extends Controller
{
    public function index(Request $request)
    {
        if (request()->wantsJson()) {
            $attachments = Attachment::query()
                ->visibleTo($request->user())
                ->get();

            return response()->json($attachments);
        }

        return view('pages.attachments');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'description_en' => 'required|string|max:255',
            'description_ar' => 'required|string|max:255',
            'expires_at' => 'nullable|date',
            'notify_before' => 'nullable|integer',
            'file' => ['required', 'file', AttachmentTypes::rule(), 'exclude'],
            'attachable_type' => 'required|string|max:255',
            'attachable_id' => 'required|integer',
            'is_confidential' => 'nullable|boolean',
            'is_actioned' => 'nullable|boolean',
            'visible_to_all' => 'nullable|boolean',
            'visible_companies' => 'nullable|array',
            'visible_companies.*' => 'integer|exists:companies,id',
        ]);
        $validated = $this->withVisibility($request, $validated);
        $validated['is_actioned'] = $request->boolean('is_actioned');
        $validated['path'] = AttachmentService::saveToDisk($request->file('file'), $validated['attachable_id'], $validated['attachable_type']);
        $attachment = Attachment::create($validated);

        return response()->json($attachment);
    }

    public function update(Request $request, Attachment $attachment)
    {
        $validated = $request->validate([
            'description_en' => 'required|string|max:255',
            'description_ar' => 'required|string|max:255',
            'expires_at' => 'nullable|date',
            'notify_before' => 'nullable|integer',
            'file' => ['nullable', 'file', AttachmentTypes::rule(), 'exclude'],
            'is_confidential' => 'nullable|boolean',
            'is_actioned' => 'nullable|boolean',
            'visible_to_all' => 'nullable|boolean',
            'visible_companies' => 'nullable|array',
            'visible_companies.*' => 'integer|exists:companies,id',
        ]);
        $validated = $this->withVisibility($request, $validated);

        if (array_key_exists('is_actioned', $validated)) {
            $validated['is_actioned'] = $request->boolean('is_actioned');
        }

        if ($request->hasFile('file')) {
            AttachmentService::deleteFromDisk($attachment->path);
            $validated['path'] = AttachmentService::saveToDisk($request->file('file'), $attachment->attachable_id, $attachment->attachable_type);
        }
        $attachment->update($validated);
        $attachment->touch();

        return response()->json($attachment);
    }

    public function destroy(Attachment $attachment)
    {
        AttachmentService::deleteFromDisk($attachment->path);
        $attachment->delete();

        return response()->json($attachment);
    }

    public function updatePath()
    {
        $attachment = Attachment::all();
        foreach ($attachment as $item) {
            // check if the path starts with attachments/ then skip
            if (! str_starts_with($item->path, 'attachments/')) {
                $new_path = 'attachments/'.$item->attachable_type.'/'.$item->path;
                $item->path = $new_path;
                $item->save();
            }
        }

        return back();
    }

    public function view(Request $request, $encrypted_id)
    {

        $decrypted_attachment = Attachment::find(decrypt($encrypted_id));
        abort_if(! $decrypted_attachment, 404);

        if (! $decrypted_attachment->isVisibleTo($request->user())) {
            abort(403, 'Unauthorized action.');
        }

        if (! $request->user()->hasPermissionTo('view_confidential_attachments') && $decrypted_attachment->is_confidential) {
            abort(403, 'Unauthorized action.');
        }

        return Storage::disk('s3')->response($decrypted_attachment->path);
    }

    /**
     * Normalise the requested company visibility into a single column value.
     *
     * @param  array<string, mixed>  $validated
     * @return array<string, mixed>
     */
    private function withVisibility(Request $request, array $validated): array
    {
        // Simple uploaders (for example Project Settings images) never send
        // visibility fields; absent means visible to all companies.
        $visibleToAll = $request->filled('visible_to_all')
            ? filter_var($request->input('visible_to_all'), FILTER_VALIDATE_BOOLEAN)
            : true;

        // Project Settings images are not company-scoped attachments: the
        // settings page has no company picker, so never require companies
        // for them (stale clients may still send visible_to_all=0).
        $attachableType = $validated['attachable_type'] ?? $request->input('attachable_type');
        if ($attachableType === 'setting') {
            $visibleToAll = true;
        }

        $companyIds = collect($request->input('visible_companies', []))
            ->map(fn ($id): int => (int) $id)
            ->filter()
            ->unique()
            ->values()
            ->all();

        if (! $visibleToAll && $companyIds === []) {
            throw ValidationException::withMessages([
                'visible_companies' => __('Select at least one company.'),
            ]);
        }

        unset($validated['visible_to_all'], $validated['visible_companies']);

        $validated['visible_companies'] = $visibleToAll ? null : $companyIds;

        return $validated;
    }
}
