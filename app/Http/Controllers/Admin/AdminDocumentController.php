<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Document;
use App\Services\DocumentProcessingService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Throwable;

class AdminDocumentController extends Controller
{
    /**
     * Display a listing of documents.
     */
    public function index(Request $request)
    {
        // Validate date range
        $request->validate([
            'date_from' => [
                'nullable',
                'date_format:Y-m-d',
            ],

            'date_to' => [
                'nullable',
                'date_format:Y-m-d',
                ...($request->filled('date_from')
                    ? ['after_or_equal:date_from']
                    : []),
            ],
        ], [
            'date_to.after_or_equal' =>
                'The To Date must be equal to or later than the From Date.',
        ]);

        // Initialize document query
        $query = Document::query();

        // Search documents by original file name
        $search = trim(
            (string) $request->query('search', '')
        );

        if ($search !== '') {
            $query->where(
                'original_name',
                'like',
                '%' . $search . '%'
            );
        }

        // Filter by file type
        $fileType = $request->query('file_type');

        if (in_array($fileType, [
            'pdf',
            'docx',
            'txt'
        ], true)) {
            $query->where('file_type', $fileType);
        }

        // Filter by processing status
        $status = $request->query('status');

        if (in_array($status, [
            'pending',
            'processing',
            'completed',
            'failed'
        ], true)) {
            $query->where(
                'processing_status',
                $status
            );
        }

        // Filter by upload start date
        if ($request->filled('date_from')) {
            $query->whereDate(
                'created_at',
                '>=',
                $request->query('date_from')
            );
        }

        // Filter by upload end date
        if ($request->filled('date_to')) {
            $query->whereDate(
                'created_at',
                '<=',
                $request->query('date_to')
            );
        }

        // Retrieve documents with pagination
        $documents = $query
            ->latest('created_at')
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

            // Return document results for AJAX requests
if ($request->ajax()) {
    return response()->json([
        'success' => true,

        'html' => view(
            'admin.documents.partials.results',
            compact('documents')
        )->render(),

        'total' => $documents->total(),

        'current_page' => $documents->currentPage(),

        'last_page' => $documents->lastPage(),
    ]);
}

        // Document statistics
        $totalDocuments = Document::count();

        $processedDocuments = Document::where(
            'processing_status',
            'completed'
        )->count();

        $pendingDocuments = Document::where(
            'processing_status',
            'pending'
        )->count();

        $processingDocuments = Document::where(
            'processing_status',
            'processing'
        )->count();

        $failedDocuments = Document::where(
            'processing_status',
            'failed'
        )->count();

        // Return document management page
        return view('admin.documents.index', compact(
            'documents',
            'totalDocuments',
            'processedDocuments',
            'pendingDocuments',
            'processingDocuments',
            'failedDocuments'
        ));
    }

    /**
     * Show the form for uploading a document.
     */
    public function create(DocumentProcessingService $service)
    {
        // Get supported document file types
        $supportedTypes = $service->getSupportedTypes();

        // Maximum upload size in MB
        $maxFileSize = 10;

        // Return upload document page
        return view('admin.documents.create', compact(
            'supportedTypes',
            'maxFileSize'
        ));
    }

    /**
     * Upload and process a document.
     */
    public function store(
        Request $request,
        DocumentProcessingService $service
    ) {
        // Validate uploaded document
        $request->validate([
            'document' => [
                'required',
                'file',
                'mimes:pdf,docx,txt',
                'max:10240',
            ],
        ]);

        // Get uploaded file information
        $file = $request->file('document');

        $originalName = $file->getClientOriginalName();
        $fileType = strtolower($file->getClientOriginalExtension());
        $mimeType = $file->getMimeType();
        $fileSize = $file->getSize();

        // Check supported file type
        if (!$service->isSupported($fileType)) {
            return back()->withErrors([
                'document' => 'Unsupported document file type.',
            ]);
        }

        // Store original file
        $filePath = $file->store('documents', 'local');

        if (!$filePath) {
            return back()->withErrors([
                'document' => 'Failed to save the uploaded document.',
            ]);
        }

        // Create document database record
        try {
            $document = Document::create([
                'original_name' => $originalName,
                'file_path' => $filePath,
                'file_type' => $fileType,
                'mime_type' => $mimeType,
                'file_size' => $fileSize,
                'extracted_text' => null,
                'processing_status' => 'pending',
                'error_message' => null,
                'uploaded_by' => $request->user()->id,
                'processed_at' => null,
            ]);

        } catch (Throwable $e) {
            Storage::disk('local')->delete($filePath);

            report($e);

            return back()->withErrors([
                'document' => 'Failed to create document record.',
            ]);
        }

        // Process uploaded document
        try {
            $document->update([
                'processing_status' => 'processing',
                'error_message' => null,
            ]);

            // Get absolute file path
            $absolutePath = Storage::disk('local')->path(
                $document->file_path
            );

            // Extract and clean document text
            $extractedText = $service->extractText(
                $absolutePath,
                $document->file_type
            );

            // Save successful processing result
            $document->update([
                'extracted_text' => $extractedText,
                'processing_status' => 'completed',
                'error_message' => null,
                'processed_at' => now(),
            ]);

            return redirect()
                ->route('admin.documents.index')
                ->with(
                    'success',
                    'Document uploaded and processed successfully.'
                );

        } catch (Throwable $e) {
            // Save failed processing result
            $document->update([
                'extracted_text' => null,
                'processing_status' => 'failed',
                'error_message' => $e->getMessage(),
                'processed_at' => null,
            ]);

            report($e);

            return redirect()
                ->route('admin.documents.index')
                ->with(
                    'error',
                    'Document uploaded, but processing failed.'
                );
        }
    }

    /**
     * Display the specified document.
     */
    public function show(Document $document)
    {
        // Load related information
        $document->load([
            'uploader',
            'knowledgeEntries',
        ]);

        // Check whether the original file exists
        $fileExists = Storage::disk('local')->exists(
            $document->file_path
        );

        // Count linked knowledge entries
        $totalKnowledgeEntries = $document
            ->knowledgeEntries
            ->count();

        // Return document details page
        return view('admin.documents.show', compact(
            'document',
            'fileExists',
            'totalKnowledgeEntries'
        ));
    }

    /**
     * Download the original document file.
     */
    public function download(Document $document)
    {
        // Check whether the original file exists
        if (!Storage::disk('local')->exists($document->file_path)) {
            abort(404, 'Original document file not found.');
        }

        // Download the file using its original name
        return Storage::disk('local')->download(
            $document->file_path,
            $document->original_name
        );
    }

    /**
     * Reprocess an existing document.
     */
    public function reprocess(
        Document $document,
        DocumentProcessingService $service
    ) {
        // Prevent duplicate processing
        if ($document->processing_status === 'processing') {
            return back()->with(
                'error',
                'This document is already being processed.'
            );
        }

        // Check whether the original file exists
        if (!Storage::disk('local')->exists($document->file_path)) {
            $document->update([
                'processing_status' => 'failed',
                'error_message' => 'Original document file not found.',
            ]);

            return redirect()
                ->route('admin.documents.show', $document)
                ->with(
                    'error',
                    'Original document file not found.'
                );
        }

        // Update document status to processing
        $document->update([
            'processing_status' => 'processing',
            'error_message' => null,
        ]);

        try {
            // Get the absolute file path
            $absolutePath = Storage::disk('local')->path(
                $document->file_path
            );

            // Extract and clean document text
            $extractedText = $service->extractText(
                $absolutePath,
                $document->file_type
            );

            // Update document after successful processing
            $document->update([
                'extracted_text' => $extractedText,
                'processing_status' => 'completed',
                'error_message' => null,
                'processed_at' => now(),
            ]);

            return redirect()
                ->route('admin.documents.show', $document)
                ->with(
                    'success',
                    'Document reprocessed successfully.'
                );

        } catch (Throwable $e) {
            // Update document after failed processing
            $document->update([
                'processing_status' => 'failed',
                'error_message' => $e->getMessage(),
            ]);

            return redirect()
                ->route('admin.documents.show', $document)
                ->with(
                    'error',
                    'Document reprocessing failed.'
                );
        }
    }

    /**
     * Delete an existing document.
     */
    public function destroy(Document $document)
    {
        // Prevent deletion while the document is processing
        if ($document->processing_status === 'processing') {
            return back()->with(
                'error',
                'This document is currently being processed and cannot be deleted.'
            );
        }

        // Check whether the document is linked to knowledge entries
        if ($document->knowledgeEntries()->exists()) {
            return back()->with(
                'error',
                'This document is linked to existing knowledge entries and cannot be deleted.'
            );
        }

        try {
            // Delete the original file from local storage
            if (Storage::disk('local')->exists($document->file_path)) {
                $deleted = Storage::disk('local')->delete(
                    $document->file_path
                );

                if (!$deleted) {
                    throw new \RuntimeException(
                        'Failed to delete the original document file.'
                    );
                }
            }

            // Delete the document record from the database
            $document->delete();

            return redirect()
                ->route('admin.documents.index')
                ->with(
                    'success',
                    'Document deleted successfully.'
                );

        } catch (Throwable $e) {
            report($e);

            return back()->with(
                'error',
                'Failed to delete the document. Please try again.'
            );
        }
    }

    /**
     * Create a knowledge entry from a processed document.
     */
    public function createKnowledge(Document $document)
    {
        // Check whether the document has been processed
        if ($document->processing_status !== 'completed') {
            return redirect()
                ->route('admin.documents.show', $document)
                ->with(
                    'error',
                    'Only successfully processed documents can be used to create knowledge entries.'
                );
        }

        // Check whether the document contains extracted text
        if (trim($document->extracted_text ?? '') === '') {
            return redirect()
                ->route('admin.documents.show', $document)
                ->with(
                    'error',
                    'This document does not contain any extracted text.'
                );
        }

        // Redirect to the Knowledge Base creation page
        return redirect()->route(
            'admin.knowledge.create',
            [
                'document_id' => $document->id,
            ]
        );
    }
}
