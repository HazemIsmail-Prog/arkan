<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\Document;
use App\Services\AttachmentService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DocumentController extends Controller
{
    public function index(Request $request)
    {
        abort_if(! $request->user()->hasPermissionTo('view_all_document'), 403);
        if (request()->wantsJson()) {
            $filters = request()->filters;

            return Document::query()
                ->with('attachments')
                ->when($filters['date'], function ($query) use ($filters) {
                    $query->where('date', $filters['date']);
                })
                ->when($filters['type'], function ($query) use ($filters) {
                    $query->where('type', 'like', '%'.$filters['type'].'%');
                })
                ->when($filters['ref'], function ($query) use ($filters) {
                    $query->where('ref', 'like', '%'.$filters['ref'].'%');
                })
                ->when($filters['subject'], function ($query) use ($filters) {
                    $query->where('subject', 'like', '%'.$filters['subject'].'%');
                })
                ->when($filters['sent_from'], function ($query) use ($filters) {
                    $query->where('sent_from', 'like', '%'.$filters['sent_from'].'%');
                })
                ->when($filters['sent_to'], function ($query) use ($filters) {
                    $query->where('sent_to', 'like', '%'.$filters['sent_to'].'%');
                })
                ->orderBy($filters['sort'] ?? 'id', $filters['sort_direction'] ?? 'desc')
                ->paginate(request()->per_page ?? 10);
        }

        return view('pages.documents', ['companies' => Company::options()]);
    }

    public function store(Request $request)
    {
        abort_if(! $request->user()->hasPermissionTo('create_document'), 403);
        $validated = $request->validate([
            'date' => 'nullable|date',
            'type' => 'nullable|string|max:255',
            'ref' => 'nullable|string|max:255',
            'subject' => 'required|string|max:255',
            'description' => 'nullable|string|max:255',
            'sent_from' => 'nullable|string|max:255',
            'sent_to' => 'nullable|string|max:255',
        ]);
        $document = Document::create($validated);

        return response()->json($document, JsonResponse::HTTP_CREATED);
    }

    public function update(Request $request, Document $document)
    {
        abort_if(! $request->user()->hasPermissionTo('update_document'), 403);
        $validated = $request->validate([
            'date' => 'nullable|date',
            'type' => 'nullable|string|max:255',
            'ref' => 'nullable|string|max:255',
            'subject' => 'required|string|max:255',
            'description' => 'nullable|string|max:255',
            'sent_from' => 'nullable|string|max:255',
            'sent_to' => 'nullable|string|max:255',
        ]);
        $document->update($validated);

        return response()->json($document->load('attachments'));
    }

    public function destroy(Request $request, Document $document)
    {
        abort_if(! $request->user()->hasPermissionTo('delete_document'), 403);
        // begin transaction
        DB::beginTransaction();
        try {

            // loop through the attachments and delete them
            foreach ($document->allAttachments()->get() as $attachment) {

                // delete the attachment from the disk
                AttachmentService::deleteFromDisk($attachment->path);
                $attachment->delete();
            }

            // delete the document
            $document->delete();

            // commit the transaction
            DB::commit();

            return response()->json($document, JsonResponse::HTTP_NO_CONTENT);

            // catch the exception
        } catch (\Exception $e) {
            // roll back the transaction
            DB::rollBack();

            return response()->json(['error' => $e->getMessage()], JsonResponse::HTTP_INTERNAL_SERVER_ERROR);
        }
    }
}
