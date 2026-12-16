
@extends('layouts.admin')

@section('title', 'Document Management')

@section('page-title', 'Document Management')

@section('page-description', 'Upload, process and manage library documents.')

@section('content')

<div class="doc-page">

    {{-- Page Heading --}}
    <div class="doc-heading">
        <div>
            <h2>Document Management</h2>
            <p>Upload, process and manage library documents.</p>
        </div>

        <a href="{{ route('admin.documents.create') }}"
           class="doc-btn doc-btn-primary">
            + Upload Document
        </a>
    </div>

    {{-- Success Message --}}
    @if(session('success'))
        <div class="doc-alert doc-alert-success">
            {{ session('success') }}
        </div>
    @endif

    {{-- Error Message --}}
    @if(session('error'))
        <div class="doc-alert doc-alert-error">
            {{ session('error') }}
        </div>
    @endif

    {{-- Validation Errors --}}
    @if($errors->any())
        <div class="doc-alert doc-alert-error">
            {{ $errors->first() }}
        </div>
    @endif

    {{-- Statistics Cards --}}
    <div class="doc-stats">

        {{-- Total Documents --}}
        <div class="doc-stat-card">
            <div class="doc-stat-icon doc-icon-blue">
                <svg width="24" height="24"
                     viewBox="0 0 24 24"
                     fill="none"
                     stroke="currentColor"
                     stroke-width="2">
                    <path d="M14 2H6a2 2 0 0 0-2 2v16
                             a2 2 0 0 0 2 2h12
                             a2 2 0 0 0 2-2V8Z"/>
                    <path d="M14 2v6h6"/>
                    <path d="M8 13h8M8 17h8"/>
                </svg>
            </div>

            <div>
                <p>Total Documents</p>
                <h3>{{ number_format($totalDocuments) }}</h3>
            </div>
        </div>

        {{-- Processed Documents --}}
        <div class="doc-stat-card">
            <div class="doc-stat-icon doc-icon-green">
                <svg width="24" height="24"
                     viewBox="0 0 24 24"
                     fill="none"
                     stroke="currentColor"
                     stroke-width="2">
                    <circle cx="12" cy="12" r="10"/>
                    <path d="m9 12 2 2 4-4"/>
                </svg>
            </div>

            <div>
                <p>Processed</p>
                <h3>{{ number_format($processedDocuments) }}</h3>
            </div>
        </div>

        {{-- Pending and Processing Documents --}}
        <div class="doc-stat-card">
            <div class="doc-stat-icon doc-icon-orange">
                <svg width="24" height="24"
                     viewBox="0 0 24 24"
                     fill="none"
                     stroke="currentColor"
                     stroke-width="2">
                    <circle cx="12" cy="12" r="10"/>
                    <path d="M12 6v6l4 2"/>
                </svg>
            </div>

            <div>
                <p>Pending / Processing</p>
                <h3>
                    {{ number_format(
                        $pendingDocuments + $processingDocuments
                    ) }}
                </h3>
            </div>
        </div>

        {{-- Failed Documents --}}
        <div class="doc-stat-card">
            <div class="doc-stat-icon doc-icon-red">
                <svg width="24" height="24"
                     viewBox="0 0 24 24"
                     fill="none"
                     stroke="currentColor"
                     stroke-width="2">
                    <circle cx="12" cy="12" r="10"/>
                    <path d="M12 8v4"/>
                    <path d="M12 16h.01"/>
                </svg>
            </div>

            <div>
                <p>Failed</p>
                <h3>{{ number_format($failedDocuments) }}</h3>
            </div>
        </div>

    </div>

    {{-- Document Management Card --}}
    <div class="doc-card">

        <div class="doc-card-header">
            <h3>Document Entries</h3>
            <p>Search, filter and manage your uploaded documents.</p>
        </div>

        {{-- Search and Filter Form --}}
        <form action="{{ route('admin.documents.index') }}"
              method="GET"
              id="doc-filter-form"
              class="doc-filter-form">

            {{-- Search --}}
            <div class="doc-search">
                <label for="search">Search Documents</label>

                <input type="search"
                       id="search"
                       name="search"
                       placeholder="Search file name..."
                       value="{{ request('search') }}"
                       autocomplete="off">
            </div>

            {{-- File Type and Status Filters --}}
            <div class="doc-filter-grid">

                {{-- File Type --}}
                <div class="doc-form-group">
                    <label for="file_type">File Type</label>

                    <select name="file_type" id="file_type">

                        <option value="">All File Types</option>

                        <option value="pdf"
                            @selected(request('file_type') === 'pdf')>
                            PDF
                        </option>

                        <option value="docx"
                            @selected(request('file_type') === 'docx')>
                            DOCX
                        </option>

                        <option value="txt"
                            @selected(request('file_type') === 'txt')>
                            TXT
                        </option>

                    </select>
                </div>

                {{-- Processing Status --}}
                <div class="doc-form-group">
                    <label for="status">Processing Status</label>

                    <select name="status" id="status">

                        <option value="">All Status</option>

                        <option value="pending"
                            @selected(request('status') === 'pending')>
                            Pending
                        </option>

                        <option value="processing"
                            @selected(request('status') === 'processing')>
                            Processing
                        </option>

                        <option value="completed"
                            @selected(request('status') === 'completed')>
                            Processed
                        </option>

                        <option value="failed"
                            @selected(request('status') === 'failed')>
                            Failed
                        </option>

                    </select>
                </div>

            </div>

            {{-- Date Range Filter --}}
            <div class="doc-date-filter-grid">

                {{-- From Date --}}
                <div class="doc-form-group">
                    <label for="date_from">From Date</label>

                    <input type="date"
                           id="date_from"
                           name="date_from"
                           value="{{ old('date_from', request('date_from')) }}">

                    @error('date_from')
                        <small class="doc-date-error">
                            {{ $message }}
                        </small>
                    @enderror
                </div>

                {{-- To Date --}}
                <div class="doc-form-group">
                    <label for="date_to">To Date</label>

                    <input type="date"
                           id="date_to"
                           name="date_to"
                           value="{{ old('date_to', request('date_to')) }}">

                    @error('date_to')
                        <small class="doc-date-error">
                            {{ $message }}
                        </small>
                    @enderror
                </div>

            </div>

            <p class="doc-date-filter-hint">
                Filter documents by their upload date.
            </p>

            {{-- Filter Actions --}}
            <div class="doc-filter-actions">

                <a href="{{ route('admin.documents.index') }}"
                   class="doc-btn doc-btn-secondary"
                   data-doc-reset>
                    Reset
                </a>

                <button type="submit"
                        id="doc-apply-filters"
                        class="doc-btn doc-btn-primary">
                    Apply Filters
                </button>

            </div>

        </form>

        {{-- AJAX Error Message --}}
        <div id="doc-ajax-error"
             class="doc-alert doc-alert-error"
             role="alert"
             hidden>
        </div>

        {{-- Document Results Section --}}
        <div class="doc-results-section">

            {{-- Loading Indicator --}}
            <div id="doc-loading"
                 class="doc-loading"
                 role="status"
                 aria-live="polite"
                 hidden>

                <span class="doc-loading-spinner"
                      aria-hidden="true"></span>

                <span>Loading documents...</span>

            </div>

            {{-- Document Results --}}
            <div id="doc-results"
                 class="doc-results"
                 aria-busy="false">

                @include('admin.documents.partials.results')

            </div>

        </div>

    </div>

</div>

@endsection
