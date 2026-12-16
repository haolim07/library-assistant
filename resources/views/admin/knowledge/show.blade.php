
@extends('layouts.admin')

@section('title', 'Knowledge Details')

@section('page-title', 'Knowledge Details')

@section('page-description', 'View library knowledge information.')

@section('content')

<div class="kb-page">

    {{-- Page Heading --}}
    <div class="kb-heading">
        <div>
            <h2>Knowledge Details</h2>
            <p>View detailed knowledge information.</p>
        </div>

        <a href="{{ route('admin.knowledge.index') }}"
           class="kb-btn kb-btn-secondary">
            &larr; Back to List
        </a>
    </div>

    {{-- Success Message --}}
    @if(session('success'))
        <div class="kb-alert kb-alert-success">
            {{ session('success') }}
        </div>
    @endif

    {{-- Main Information --}}
    <div class="kb-card kb-detail-card">

        <div class="kb-detail-header">

            <div>
                <h2>{{ $knowledge->title }}</h2>

                <p>{{ $knowledge->category }}</p>
            </div>

            <span class="kb-status-badge
                kb-status-{{ $knowledge->status }}">

                {{ ucfirst($knowledge->status) }}

            </span>

        </div>

        {{-- Content --}}
        <div class="kb-detail-section">

            <h3>Knowledge Content</h3>

            <div class="kb-detail-content">
                {!! nl2br(e($knowledge->content)) !!}
            </div>

        </div>

        {{-- Keywords --}}
        <div class="kb-detail-section">

            <h3>Keywords</h3>

            @if($knowledge->keywords)

                <div class="kb-keyword-list">

                    @foreach(explode(',', $knowledge->keywords) as $keyword)

                        @if(trim($keyword) !== '')
                            <span class="kb-keyword">
                                {{ trim($keyword) }}
                            </span>
                        @endif

                    @endforeach

                </div>

            @else

                <p>No keywords provided.</p>

            @endif

        </div>

    </div>

    <div class="kb-detail-grid">

        {{-- Source Information --}}
        <div class="kb-card kb-detail-card">

            <div class="kb-card-header">
                <h3>Source Information</h3>
                <p>Original source of this knowledge.</p>
            </div>

            <div class="kb-info-item">

                <span>Source Type</span>

                <strong>
                    @switch($knowledge->source_type)

                        @case('manual')
                            Manual Entry
                            @break

                        @case('website')
                            Website URL
                            @break

                        @case('file')
                            File Upload
                            @break

                        @default
                            Unknown

                    @endswitch
                </strong>

            </div>

            <div class="kb-info-item">

                <span>Source Name</span>

                <strong>
                    {{ $knowledge->source_name ?? 'Not provided' }}
                </strong>

            </div>

            @if($knowledge->source_url)

                <div class="kb-info-item">

                    <span>Source URL</span>

                    @if(in_array(
                        strtolower(parse_url(
                            $knowledge->source_url,
                            PHP_URL_SCHEME
                        ) ?? ''),
                        ['http', 'https'],
                        true
                    ))

                        <a href="{{ $knowledge->source_url }}"
                           target="_blank"
                           rel="noopener noreferrer">

                            {{ $knowledge->source_url }}

                        </a>

                    @else

                        <p>{{ $knowledge->source_url }}</p>

                    @endif

                </div>

            @endif

            
{{-- Uploaded Document --}}
@if($knowledge->source_type === 'file')

    @if($knowledge->document)

        @php
            $document = $knowledge->document;

            $fileSize = $document->file_size;

            if ($fileSize >= 1048576) {
                $formattedFileSize =
                    number_format($fileSize / 1048576, 2) . ' MB';
            } elseif ($fileSize >= 1024) {
                $formattedFileSize =
                    number_format($fileSize / 1024, 2) . ' KB';
            } else {
                $formattedFileSize = $fileSize . ' Bytes';
            }

            $processingStatus = match($document->processing_status) {
                'completed' => 'Processed',
                'processing' => 'Processing',
                'pending' => 'Pending',
                'failed' => 'Failed',
                default => 'Unknown',
            };
        @endphp

        {{-- Document Name --}}
        <div class="kb-info-item">

            <span>Document Name</span>

            <strong>
                {{ $document->original_name }}
            </strong>

        </div>

        {{-- File Type --}}
        <div class="kb-info-item">

            <span>File Type</span>

            <strong>
                {{ strtoupper($document->file_type) }}
            </strong>

        </div>

        {{-- File Size --}}
        <div class="kb-info-item">

            <span>File Size</span>

            <strong>
                {{ $formattedFileSize }}
            </strong>

        </div>

        {{-- Processing Status --}}
        <div class="kb-info-item">

            <span>Processing Status</span>

            <strong>
                {{ $processingStatus }}
            </strong>

        </div>

        {{-- Original File Availability --}}
        <div class="kb-info-item">

            <span>Original File</span>

            <strong>
                {{ $documentFileExists
                    ? 'Available'
                    : 'Unavailable' }}
            </strong>

        </div>

        {{-- Document Actions --}}
        <div class="kb-form-actions">

            <a href="{{ route('admin.documents.show', $document) }}"
               class="kb-btn kb-btn-primary">

                View Document

            </a>

            @if($documentFileExists)

                <a href="{{ route('admin.documents.download', $document) }}"
                   class="kb-btn kb-btn-secondary">

                    Download File

                </a>

            @endif

        </div>

        {{-- Missing Original File Warning --}}
        @unless($documentFileExists)

            <div class="kb-alert kb-alert-error">

                The original document file is unavailable.

            </div>

        @endunless

    @else

        <div class="kb-alert kb-alert-error">

            The original source document could not be found.

        </div>

    @endif

@endif


        </div>

        {{-- Review Information --}}
        <div class="kb-card kb-detail-card">

            <div class="kb-card-header">
                <h3>Review Information</h3>
                <p>Knowledge maintenance information.</p>
            </div>

            <div class="kb-info-item">

                <span>Last Reviewed</span>

                <strong>
                    {{ $knowledge->last_reviewed_at
                        ? \Illuminate\Support\Carbon::parse(
                            $knowledge->last_reviewed_at
                        )->format('d M Y')
                        : 'Not reviewed yet' }}
                </strong>

            </div>

            <div class="kb-info-item">

                <span>Next Review Date</span>

                <strong>
                    {{ $knowledge->next_review_date
                        ? \Illuminate\Support\Carbon::parse(
                            $knowledge->next_review_date
                        )->format('d M Y')
                        : 'Not scheduled' }}
                </strong>

            </div>

            <div class="kb-info-item">

                <span>Created At</span>

                <strong>
                    {{ $knowledge->created_at?->format('d M Y, h:i A') }}
                </strong>

            </div>

            <div class="kb-info-item">

                <span>Last Updated</span>

                <strong>
                    {{ $knowledge->updated_at?->format('d M Y, h:i A') }}
                </strong>

            </div>

        </div>

    </div>

    {{-- Actions --}}
    <div class="kb-form-actions">

        <form action="{{ route('admin.knowledge.destroy', $knowledge) }}"
              method="POST"
              onsubmit="return confirm('Are you sure you want to delete this knowledge entry?');">

            @csrf
            @method('DELETE')

            <button type="submit"
                    class="kb-btn kb-btn-danger">
                Delete Knowledge
            </button>

        </form>

        <a href="{{ route('admin.knowledge.edit', $knowledge) }}"
           class="kb-btn kb-btn-primary">

            Edit Knowledge

        </a>

    </div>

</div>

@endsection
