
@extends('layouts.admin')

@section('title', 'Document Details')

@section('page-title', 'Document Details')

@section('page-description', 'View and manage document information.')

@section('content')

@php
    $isProcessed = $document->processing_status === 'completed';

    $isProcessing = $document->processing_status === 'processing';

    $hasExtractedText = trim($document->extracted_text ?? '') !== '';

    $canCreateKnowledge = $isProcessed && $hasExtractedText;

    $canDelete = !$isProcessing && $totalKnowledgeEntries === 0;

    $statusLabel = match($document->processing_status) {
        'pending' => 'Pending',
        'processing' => 'Processing',
        'completed' => 'Processed',
        'failed' => 'Failed',
        default => 'Unknown',
    };

    if ($document->file_size >= 1048576) {
        $formattedSize = number_format(
            $document->file_size / 1048576, 2
        ) . ' MB';
    } elseif ($document->file_size >= 1024) {
        $formattedSize = number_format(
            $document->file_size / 1024, 2
        ) . ' KB';
    } else {
        $formattedSize = $document->file_size . ' B';
    }
@endphp

<div class="doc-page">

    {{-- Back Button --}}
    <a href="{{ route('admin.documents.index') }}"
       class="doc-back-link">

        <svg width="20"
             height="20"
             viewBox="0 0 24 24"
             fill="none"
             stroke="currentColor"
             stroke-width="2">

            <path d="m12 19-7-7 7-7"/>
            <path d="M5 12h14"/>

        </svg>

        Back to Documents

    </a>

    {{-- Success Message --}}
    @if(session('success'))

        <div class="doc-alert doc-alert-success"
             role="status">

            {{ session('success') }}

        </div>

    @endif

    {{-- Error Message --}}
    @if(session('error'))

        <div class="doc-alert doc-alert-error"
             role="alert">

            {{ session('error') }}

        </div>

    @endif

    {{-- Document Heading --}}
    <div class="doc-detail-heading">

        <div class="doc-detail-file">

            <div class="doc-detail-file-icon doc-file-{{ $document->file_type }}">

                <svg width="36"
                     height="36"
                     viewBox="0 0 24 24"
                     fill="none"
                     stroke="currentColor"
                     stroke-width="1.5">

                    <path d="M14 2H6a2 2 0 0 0-2 2v16
                             a2 2 0 0 0 2 2h12
                             a2 2 0 0 0 2-2V8Z"/>

                    <path d="M14 2v6h6"/>
                    <path d="M8 13h8M8 17h8"/>

                </svg>

            </div>

            <div class="doc-detail-file-title">

                <h2>{{ $document->original_name }}</h2>

                <p>
                    {{ strtoupper($document->file_type) }}
                    Document &middot; {{ $formattedSize }}
                </p>

                <span class="doc-status-badge doc-status-{{ $document->processing_status }}">

                    {{ $statusLabel }}

                </span>

            </div>

        </div>

    </div>

    {{-- Document Action Buttons --}}
    <div class="doc-detail-actions">

        {{-- Create Knowledge --}}
        @if($canCreateKnowledge)

            <a href="{{ route('admin.documents.knowledge.create', $document) }}"
               class="doc-btn doc-btn-primary">

                + Create Knowledge

            </a>

        @else

            <button type="button"
                    class="doc-btn doc-btn-primary"
                    title="Only successfully processed documents can be used."
                    disabled>

                + Create Knowledge

            </button>

        @endif

        {{-- Download --}}
        @if($fileExists)

            <a href="{{ route('admin.documents.download', $document) }}"
               class="doc-btn doc-btn-secondary">

                Download

            </a>

        @else

            <button type="button"
                    class="doc-btn doc-btn-secondary"
                    title="Original file not found."
                    disabled>

                Download

            </button>

        @endif

        {{-- Reprocess --}}
        <form action="{{ route('admin.documents.reprocess', $document) }}"
              method="POST"
              onsubmit="return confirm('Are you sure you want to reprocess this document?');">

            @csrf

            <button type="submit"
                    class="doc-btn doc-btn-secondary"
                    @disabled($isProcessing || !$fileExists)>

                Reprocess

            </button>

        </form>

        {{-- Delete --}}
        <form action="{{ route('admin.documents.destroy', $document) }}"
              method="POST"
              onsubmit="return confirm('Are you sure you want to permanently delete this document?');">

            @csrf
            @method('DELETE')

            <button type="submit"
                    class="doc-btn doc-btn-danger"
                    @disabled(!$canDelete)>

                Delete

            </button>

        </form>

    </div>

    {{-- Missing Original File Warning --}}
    @if(!$fileExists)

        <div class="doc-alert doc-alert-error">

            The original document file could not be found.
            Download and reprocessing are unavailable.

        </div>

    @endif

    {{-- Linked Knowledge Warning --}}
    @if($totalKnowledgeEntries > 0)

        <div class="doc-alert doc-alert-info">

            This document is linked to existing knowledge
            entries and cannot be deleted.

        </div>

    @endif

    {{-- Document Information --}}
    <div class="doc-card doc-detail-card">

        <div class="doc-card-header">

            <h3>Document Information</h3>

            <p>General information about the uploaded document.</p>

        </div>

        <div class="doc-information-grid">

            <div class="doc-information-item">

                <span>Original File Name</span>

                <strong>{{ $document->original_name }}</strong>

            </div>

            <div class="doc-information-item">

                <span>File Type</span>

                <strong>{{ strtoupper($document->file_type) }}</strong>

            </div>

            <div class="doc-information-item">

                <span>File Size</span>

                <strong>{{ $formattedSize }}</strong>

            </div>

            <div class="doc-information-item">

                <span>MIME Type</span>

                <strong>{{ $document->mime_type ?? '-' }}</strong>

            </div>

            <div class="doc-information-item">

                <span>Uploaded By</span>

                <strong>{{ $document->uploader?->name ?? 'Unknown User' }}</strong>

            </div>

            <div class="doc-information-item">

                <span>Processing Status</span>

                <div>

                    <span class="doc-status-badge doc-status-{{ $document->processing_status }}">

                        {{ $statusLabel }}

                    </span>

                </div>

            </div>

            <div class="doc-information-item">

                <span>Uploaded At</span>

                <strong>
                    {{ $document->created_at?->format('d M Y, h:i A') ?? '-' }}
                </strong>

            </div>

            <div class="doc-information-item">

                <span>Last Successfully Processed At</span>

                <strong>
                    {{ $document->processed_at?->format('d M Y, h:i A') ?? 'Not processed yet' }}
                </strong>

            </div>

            <div class="doc-information-item">

                <span>Original File Availability</span>

                <strong>

                    {{ $fileExists ? 'Available' : 'Not Found' }}

                </strong>

            </div>

            <div class="doc-information-item">

                <span>Linked Knowledge Entries</span>

                <strong>{{ $totalKnowledgeEntries }}</strong>

            </div>

        </div>

    </div>

    {{-- Processing Error --}}
    @if($document->processing_status === 'failed')

        <div class="doc-card doc-error-card">

            <div class="doc-card-header">

                <h3>Processing Error</h3>

                <p>The system was unable to process this document.</p>

            </div>

            <div class="doc-processing-error">

                {{ $document->error_message ?? 'An unknown processing error occurred.' }}

            </div>

            <p class="doc-error-hint">

                You may reprocess this document if the original
                file is available, or upload a corrected document.

            </p>

        </div>

    @endif

    {{-- Extracted Text --}}
    <div class="doc-card doc-detail-card">

        <div class="doc-card-header doc-card-header-actions">

            <div>

                <h3>Extracted Text</h3>

                <p>
                    Text extracted automatically from the
                    uploaded document.
                </p>

            </div>

            @if($hasExtractedText)

                <button type="button"
                        id="doc-copy-text"
                        class="doc-btn doc-btn-secondary">

                    Copy Text

                </button>

            @endif

        </div>

        @if($hasExtractedText)

            @if(!$isProcessed)

                <div class="doc-alert doc-alert-info">

                    This is previously extracted text.
                    The latest processing attempt was not successful.

                </div>

            @endif

            <div class="doc-text-statistics">

                <span>
                    Characters:
                    {{ number_format(mb_strlen($document->extracted_text)) }}
                </span>

            </div>

            <div class="doc-extracted-text"
                 id="doc-extracted-text">{{ $document->extracted_text }}</div>

        @else

            <div class="doc-empty-state">

                <h3>No extracted text available</h3>

                <p>
                    Text will appear here after the document
                    has been successfully processed.
                </p>

            </div>

        @endif

    </div>

    {{-- Linked Knowledge Entries --}}
    <div class="doc-card doc-detail-card">

        <div class="doc-card-header doc-card-header-actions">

            <div>

                <h3>Linked Knowledge Entries</h3>

                <p>
                    Knowledge entries created from this document.
                </p>

            </div>

            <span class="doc-count-badge">

                {{ $totalKnowledgeEntries }} Entries

            </span>

        </div>

        @if($totalKnowledgeEntries > 0)

            <div class="doc-table-wrapper">

                <table class="doc-table">

                    <thead>

                        <tr>
                            <th>Title</th>
                            <th>Category</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>

                    </thead>

                    <tbody>

                        @foreach($document->knowledgeEntries as $knowledge)

                            <tr>

                                <td>{{ $knowledge->title }}</td>

                                <td>{{ $knowledge->category }}</td>

                                <td>

                                    <span class="doc-knowledge-status doc-knowledge-{{ $knowledge->status }}">

                                        {{ ucfirst($knowledge->status) }}

                                    </span>

                                </td>

                                <td>

                                    <a href="{{ route('admin.knowledge.show', $knowledge) }}"
                                       class="doc-btn doc-btn-secondary">

                                        View

                                    </a>

                                </td>

                            </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>

        @else

            <div class="doc-empty-state">

                <div class="doc-empty-icon">

                    <svg width="42"
                         height="42"
                         viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="1.5">

                        <path d="M12 7v14"/>
                        <path d="M3 4h5a4 4 0 0 1 4 4
                                 4 4 0 0 1 4-4h5v14h-5
                                 a4 4 0 0 0-4 3
                                 4 4 0 0 0-4-3H3Z"/>

                    </svg>

                </div>

                <h3>No linked knowledge entries</h3>

                <p>
                    Create a knowledge entry using the extracted
                    content of this document.
                </p>

                @if($canCreateKnowledge)

                    <a href="{{ route('admin.documents.knowledge.create', $document) }}"
                       class="doc-btn doc-btn-primary">

                        + Create Knowledge

                    </a>

                @endif

            </div>

        @endif

    </div>

</div>

@endsection

