<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\KnowledgeEntry;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Models\Document;
use Illuminate\Support\Facades\Storage;

class AdminKnowledgeController extends Controller
{
    // Knowledge categories
    private const CATEGORIES = [
        'Library Services',
        'Borrowing & Returning',
        'E-Resources',
        'Account Support',
        'Facilities',
        'Research Support',
        'Policies & Guidelines',
        'General Information',
    ];

    /**
     * Display all knowledge entries.
     */
    public function index(Request $request)
    {
        // Validate date range filter
        $request->validate([
            'date_from' => [
                'nullable',
                'date_format:Y-m-d'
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

        // Initialize knowledge query
        $query = KnowledgeEntry::with([
            'creator',
            'updater',
            'document'
        ]);

        // Search knowledge
        $search = trim((string) $request->query('search', ''));

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', '%' . $search . '%')
                    ->orWhere('content', 'like', '%' . $search . '%')
                    ->orWhere('keywords', 'like', '%' . $search . '%')
                    ->orWhere('source_name', 'like', '%' . $search . '%');
            });
        }

        // Filter by category
        if (in_array(
            $request->query('category'),
            self::CATEGORIES,
            true
        )) {
            $query->where(
                'category',
                $request->query('category')
            );
        }

        // Filter by status
        if (in_array(
            $request->query('status'),
            ['draft', 'published'],
            true
        )) {
            $query->where(
                'status',
                $request->query('status')
            );
        }

        // Filter by source type
        if (in_array(
            $request->query('source_type'),
            ['manual', 'website', 'file'],
            true
        )) {
            $query->where(
                'source_type',
                $request->query('source_type')
            );
        }

        // Filter by From Date
        if ($request->filled('date_from')) {
            $query->whereDate(
                'updated_at',
                '>=',
                $request->query('date_from')
            );
        }

        // Filter by To Date
        if ($request->filled('date_to')) {
            $query->whereDate(
                'updated_at',
                '<=',
                $request->query('date_to')
            );
        }

        // Pagination
        $knowledgeEntries = $query
            ->latest('updated_at')
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        /* =====================================
           AJAX Response
        ===================================== */

        if ($request->ajax()) {

            return response()->json([
                'success' => true,

                'html' => view(
                    'admin.knowledge.partials.results',
                    compact('knowledgeEntries')
                )->render(),

                'total' => $knowledgeEntries->total(),

                'current_page' => $knowledgeEntries->currentPage(),

                'last_page' => $knowledgeEntries->lastPage(),
            ]);

        }

        /* =====================================
           Normal Page Response
        ===================================== */

        // Statistics
        $totalKnowledge = KnowledgeEntry::count();

        $publishedKnowledge = KnowledgeEntry::published()
            ->count();

        $draftKnowledge = KnowledgeEntry::draft()
            ->count();

        $categories = self::CATEGORIES;

        return view('admin.knowledge.index', compact(
            'knowledgeEntries',
            'totalKnowledge',
            'publishedKnowledge',
            'draftKnowledge',
            'categories'
        ));
    }

/**
 * Show the create knowledge form.
 */
public function create(Request $request)
{
    $categories = self::CATEGORIES;

    $document = null;

    // Validate optional document ID
    $request->validate([
        'document_id' => [
            'nullable',
            'integer',
            'exists:documents,id',
        ],
    ]);

    // Check whether knowledge is created from a document
    if ($request->filled('document_id')) {

        $document = Document::findOrFail(
            $request->input('document_id')
        );

        // Only allow successfully processed documents
        if ($document->processing_status !== 'completed') {

            return redirect()
                ->route('admin.documents.show', $document)
                ->with(
                    'error',
                    'Only successfully processed documents can be used to create knowledge entries.'
                );
        }

        // Ensure extracted text is available
        if (trim($document->extracted_text ?? '') === '') {

            return redirect()
                ->route('admin.documents.show', $document)
                ->with(
                    'error',
                    'This document does not contain any extracted text.'
                );
        }
    }

    // Return the knowledge creation page
    return view('admin.knowledge.create', compact(
        'categories',
        'document'
    ));
}
    
/**
 * Store a new knowledge entry.
 */
public function store(Request $request)
{
    $validated = $this->validateKnowledge($request);

    // Track administrator
    $validated['created_by'] = $request->user()->id;
    $validated['updated_by'] = $request->user()->id;

    // =====================================
    // File Upload Source
    // =====================================

    if ($validated['source_type'] === 'file') {

        // Retrieve source document
        $document = Document::findOrFail(
            $validated['document_id']
        );

        // Check document processing status
        if ($document->processing_status !== 'completed') {

            return back()
                ->withInput()
                ->withErrors([
                    'document_id' =>
                        'Only successfully processed documents can be used.'
                ]);
        }

        // Check extracted text
        if (trim($document->extracted_text ?? '') === '') {

            return back()
                ->withInput()
                ->withErrors([
                    'document_id' =>
                        'The selected document does not contain extracted text.'
                ]);
        }

        // Set source information from the document
        $validated['document_id'] = $document->id;

        $validated['source_name'] = $document->original_name;

        $validated['source_url'] = null;

    }

    // =====================================
    // Website URL Source
    // =====================================

    elseif ($validated['source_type'] === 'website') {

        $validated['document_id'] = null;

    }

    // =====================================
    // Manual Entry Source
    // =====================================

    else {

        $validated['document_id'] = null;

        $validated['source_url'] = null;

    }

    // =====================================
    // Save Knowledge Entry
    // =====================================

    KnowledgeEntry::create($validated);

    return redirect()
        ->route('admin.knowledge.index')
        ->with(
            'success',
            'Knowledge entry created successfully.'
        );
}

    
/**
 * Display a knowledge entry.
 */
public function show(KnowledgeEntry $knowledge)
{
    $knowledge->load([
        'creator',
        'updater',
        'document'
    ]);

    // Check whether the original document exists
    $documentFileExists = false;

    if ($knowledge->document) {

        $documentFileExists = Storage::disk('local')->exists(
            $knowledge->document->file_path
        );

    }

    return view('admin.knowledge.show', compact(
        'knowledge',
        'documentFileExists'
    ));
}

    
/**
 * Show the edit knowledge form.
 */
public function edit(KnowledgeEntry $knowledge)
{
    $categories = self::CATEGORIES;

    // Load the related source document
    $knowledge->load('document');

    return view('admin.knowledge.edit', compact(
        'knowledge',
        'categories'
    ));
}

    
/**
 * Update an existing knowledge entry.
 */
public function update(
    Request $request,
    KnowledgeEntry $knowledge
) {
    // =====================================
    // Protect existing file-based knowledge
    // =====================================

    if ($knowledge->source_type === 'file') {

        $document = $knowledge->document;

        // Ensure the original document still exists
        if (!$document) {
            return back()
                ->withInput()
                ->withErrors([
                    'document_id' =>
                        'The original source document could not be found.'
                ]);
        }

        // Preserve original document information
        $request->merge([
            'source_type' => 'file',
            'document_id' => $document->id,
            'source_name' => $document->original_name,
            'source_url' => null,
        ]);

    } elseif ($request->input('source_type') === 'file') {

        // Prevent manual or website knowledge
        // from being converted directly into file knowledge
        return back()
            ->withInput()
            ->withErrors([
                'source_type' =>
                    'File-based knowledge must be created from Document Management.'
            ]);
    }

    // Validate knowledge information
    $validated = $this->validateKnowledge($request);

    // Track administrator
    $validated['updated_by'] = $request->user()->id;

    // =====================================
    // File Upload Source
    // =====================================

    if ($knowledge->source_type === 'file') {

        $validated['source_type'] = 'file';

        $validated['document_id'] = $document->id;

        $validated['source_name'] = $document->original_name;

        $validated['source_url'] = null;

    }

    // =====================================
    // Website URL Source
    // =====================================

    elseif ($validated['source_type'] === 'website') {

        $validated['document_id'] = null;

    }

    // =====================================
    // Manual Entry Source
    // =====================================

    else {

        $validated['document_id'] = null;

        $validated['source_url'] = null;

    }

    // Update knowledge entry
    $knowledge->update($validated);

    return redirect()
        ->route('admin.knowledge.index')
        ->with(
            'success',
            'Knowledge entry updated successfully.'
        );
}


    /**
     * Delete a knowledge entry.
     */
    public function destroy(KnowledgeEntry $knowledge)
    {
        $knowledge->delete();

        return redirect()
            ->route('admin.knowledge.index')
            ->with(
                'success',
                'Knowledge entry deleted successfully.'
            );
    }

   
    
/**
 * Validate knowledge information.
 */
private function validateKnowledge(Request $request): array
{
    return $request->validate([
        'title' => [
            'required',
            'string',
            'max:255'
        ],

        'category' => [
            'required',
            Rule::in(self::CATEGORIES)
        ],

        'content' => [
            'required',
            'string'
        ],

        'keywords' => [
            'nullable',
            'string',
            'max:2000'
        ],

        'source_type' => [
            'required',
            Rule::in(['manual', 'website', 'file'])
        ],

        'source_name' => [
            'nullable',
            'string',
            'max:255'
        ],

        'source_url' => [
            'exclude_unless:source_type,website',
            'required',
            'url:http,https',
            'max:2048'
        ],

        'document_id' => [
            'exclude_unless:source_type,file',
            'required',
            'integer',
            'exists:documents,id'
        ],

        'status' => [
            'required',
            Rule::in(['draft', 'published'])
        ],

        'next_review_date' => [
            'nullable',
            'date_format:Y-m-d'
        ],
    ]);
}

}
