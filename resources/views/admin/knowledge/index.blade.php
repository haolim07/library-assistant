
@extends('layouts.admin')

@section('title', 'Knowledge Base')

@section('page-title', 'Knowledge Base')

@section('page-description', 'Manage and organize library knowledge entries.')

@section('content')

<div class="kb-page">

    {{-- Page Heading --}}
    <div class="kb-heading">
        <div>
            <h2>Knowledge Base</h2>
            <p>
                Create, manage and review library knowledge.
            </p>
        </div>

        <a href="{{ route('admin.knowledge.create') }}"
           class="kb-btn kb-btn-primary">
            + Add Knowledge
        </a>
    </div>

    {{-- Success Message --}}
    @if(session('success'))
        <div class="kb-alert kb-alert-success">
            {{ session('success') }}
        </div>
    @endif

    {{-- Error Message --}}
    @if($errors->any())
        <div class="kb-alert kb-alert-error">
            {{ $errors->first() }}
        </div>
    @endif

    {{-- Statistics --}}
    <div class="kb-stats">

        <div class="kb-stat-card">
            <div class="kb-stat-icon kb-icon-blue">
                <svg width="24" height="24"
                     viewBox="0 0 24 24"
                     fill="none"
                     stroke="currentColor"
                     stroke-width="2">
                    <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/>
                    <path d="M6.5 2H20V22H6.5A2.5 2.5 0 0 1 4 19.5V4.5A2.5 2.5 0 0 1 6.5 2Z"/>
                </svg>
            </div>

            <div>
                <p>Total Knowledge</p>
                <h3>{{ number_format($totalKnowledge) }}</h3>
            </div>
        </div>

        <div class="kb-stat-card">
            <div class="kb-stat-icon kb-icon-green">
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
                <p>Published</p>
                <h3>{{ number_format($publishedKnowledge) }}</h3>
            </div>
        </div>

        <div class="kb-stat-card">
            <div class="kb-stat-icon kb-icon-orange">
                <svg width="24" height="24"
                     viewBox="0 0 24 24"
                     fill="none"
                     stroke="currentColor"
                     stroke-width="2">
                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8Z"/>
                    <path d="M14 2v6h6"/>
                    <path d="M8 13h8M8 17h8"/>
                </svg>
            </div>

            <div>
                <p>Draft</p>
                <h3>{{ number_format($draftKnowledge) }}</h3>
            </div>
        </div>

    </div>

    {{-- Knowledge List --}}
    <div class="kb-card">

        <div class="kb-card-header">
            <h3>Knowledge Entries</h3>
            <p>Search, filter and manage your knowledge base.</p>
        </div>

        {{-- Search & Filters --}}
        <form action="{{ route('admin.knowledge.index') }}"
              method="GET"
              id="kb-filter-form"
              class="kb-filter-form">

            {{-- Search Knowledge --}}
            <div class="kb-search">
                <label for="search">Search Knowledge</label>

                <input type="search"
                       id="search"
                       name="search"
                       placeholder="Search title, content or keywords..."
                       value="{{ request('search') }}"
                       autocomplete="off">
            </div>

            <div class="kb-filter-grid">

                {{-- Category Filter --}}
                <div class="kb-form-group">
                    <label for="category">Category</label>

                    <select name="category" id="category">
                        <option value="">All Categories</option>

                        @foreach($categories as $category)
                            <option value="{{ $category }}"
                                @selected(request('category') === $category)>
                                {{ $category }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Status Filter --}}
                <div class="kb-form-group">
                    <label for="status">Status</label>

                    <select name="status" id="status">
                        <option value="">All Status</option>

                        <option value="published"
                            @selected(request('status') === 'published')>
                            Published
                        </option>

                        <option value="draft"
                            @selected(request('status') === 'draft')>
                            Draft
                        </option>
                    </select>
                </div>

                {{-- Source Type Filter --}}
                <div class="kb-form-group">
                    <label for="source_type">Source Type</label>

                    <select name="source_type" id="source_type">
                        <option value="">All Sources</option>

                        <option value="manual"
                            @selected(request('source_type') === 'manual')>
                            Manual Entry
                        </option>

                        <option value="website"
                            @selected(request('source_type') === 'website')>
                            Website URL
                        </option>

                        <option value="file"
                            @selected(request('source_type') === 'file')>
                            File Upload
                        </option>
                    </select>
                </div>

            </div>

            {{-- Date Range Filter --}}
            <div class="kb-date-filter-grid">

                {{-- From Date --}}
                <div class="kb-form-group">
                    <label for="date_from">From Date</label>

                    <input type="date"
                           id="date_from"
                           name="date_from"
                           value="{{ old('date_from', request('date_from')) }}">

                    @error('date_from')
                        <small class="kb-date-error">
                            {{ $message }}
                        </small>
                    @enderror
                </div>

                {{-- To Date --}}
                <div class="kb-form-group">
                    <label for="date_to">To Date</label>

                    <input type="date"
                           id="date_to"
                           name="date_to"
                           value="{{ old('date_to', request('date_to')) }}">

                    @error('date_to')
                        <small class="kb-date-error">
                            {{ $message }}
                        </small>
                    @enderror
                </div>

            </div>

            <p class="kb-date-filter-hint">
                Filter knowledge entries by their last updated date.
            </p>

            {{-- Filter Actions --}}
            <div class="kb-filter-actions">

                <a href="{{ route('admin.knowledge.index') }}"
                   class="kb-btn kb-btn-secondary"
                   data-kb-reset>
                    Reset
                </a>

                <button type="submit"
                        class="kb-btn kb-btn-primary"
                        id="kb-apply-filters">
                    Apply Filters
                </button>

            </div>

        </form>

        {{-- AJAX Error Message --}}
        <div id="kb-ajax-error"
             class="kb-alert kb-alert-error"
             role="alert"
             hidden>
        </div>

        {{-- AJAX Results Section --}}
        <div class="kb-results-section">

            {{-- Loading Indicator --}}
            <div id="kb-loading"
                 class="kb-loading"
                 role="status"
                 aria-live="polite"
                 hidden>

                <span class="kb-loading-spinner"
                      aria-hidden="true">
                </span>

                <span>
                    Loading knowledge entries...
                </span>

            </div>

            {{-- AJAX Results Container --}}
            <div id="kb-results"
                 class="kb-results"
                 aria-busy="false">

                @include('admin.knowledge.partials.results')

            </div>

        </div>

    </div>

</div>

@endsection
