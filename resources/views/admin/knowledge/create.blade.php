
@extends('layouts.admin')

@section('title', 'Add Knowledge')

@section('page-title', 'Add New Knowledge')

@section('page-description', 'Create a new library knowledge entry.')

@section('content')

@php
    $isDocumentMode = isset($document) && $document !== null;
@endphp

<div class="kb-page">

    {{-- Page Heading --}}
    <div class="kb-heading">
        <div>
            <h2>Add New Knowledge</h2>
            <p>Create and publish library knowledge.</p>
        </div>

        <a href="{{ route('admin.knowledge.index') }}"
           class="kb-btn kb-btn-secondary">
            &larr; Back to List
        </a>
    </div>

    {{-- Validation Errors --}}
    @if($errors->any())
        <div class="kb-alert kb-alert-error">
            <strong>Please correct the following errors:</strong>

            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Create Knowledge Form --}}
    <form action="{{ route('admin.knowledge.store') }}"
          method="POST"
          class="kb-knowledge-form">

        @csrf


{{-- Document Source Information --}}
@if($isDocumentMode)

    <input type="hidden"
           name="document_id"
           value="{{ $document->id }}">

    <div class="kb-card kb-form-section">

        <div class="kb-card-header">
            <h3>Source Document</h3>
            <p>
                This knowledge entry is created from
                a successfully processed document.
            </p>
        </div>

        <div class="kb-form-group">

            <label>Original File Name</label>

            <input type="text"
                   value="{{ $document->original_name }}"
                   readonly>

        </div>

        <div class="kb-form-grid">

            <div class="kb-form-group">

                <label>File Type</label>

                <input type="text"
                       value="{{ strtoupper($document->file_type) }}"
                       readonly>

            </div>

            <div class="kb-form-group">

                <label>Processing Status</label>

                <input type="text"
                       value="Processed"
                       readonly>

            </div>

        </div>

        <a href="{{ route('admin.documents.show', $document) }}"
           class="kb-btn kb-btn-secondary">

            View Original Document

        </a>

    </div>

@endif


        {{-- Basic Information --}}
        <div class="kb-card kb-form-section">

            <div class="kb-card-header">
                <h3>Basic Information</h3>
                <p>Enter the main knowledge information.</p>
            </div>

            {{-- Title --}}
            <div class="kb-form-group">
                <label for="title">Title *</label>

                <input type="text"
                       id="title"
                       name="title"
                       value="{{ old(
                              'title',
                              $isDocumentMode
                              ? pathinfo($document->original_name, PATHINFO_FILENAME)
                              : ''
                              ) }}"
                       placeholder="Enter knowledge title"
                       maxlength="255"
                       required>
            </div>

            <div class="kb-form-grid">

                {{-- Category --}}
                <div class="kb-form-group">
                    <label for="category">Category *</label>

                    <select name="category"
                            id="category"
                            required>

                        <option value="">Select Category</option>

                        @foreach($categories as $category)
                            <option value="{{ $category }}"
                                @selected(old('category') === $category)>
                                {{ $category }}
                            </option>
                        @endforeach

                    </select>
                </div>

                {{-- Status --}}
                <div class="kb-form-group">
                    <label for="status">Status *</label>

                    <select name="status" id="status" required>

                        <option value="draft"
                            @selected(old('status', 'draft') === 'draft')>
                            Draft
                        </option>

                        <option value="published"
                            @selected(old('status') === 'published')>
                            Published
                        </option>

                    </select>

                    <small>
                        Only published knowledge will be available
                        to library users after public access is implemented.
                    </small>
                </div>

            </div>

            {{-- Content --}}
            <div class="kb-form-group">
                <label for="content">Content *</label>

                
<textarea name="content"
          id="content"
          rows="10"
          placeholder="Enter detailed knowledge content..."
          required>{{ old('content', $isDocumentMode ? $document->extracted_text : '') }}</textarea>

            </div>

            {{-- Keywords --}}
            <div class="kb-form-group">
                <label for="keywords">Keywords</label>

                <textarea name="keywords"
                          id="keywords"
                          rows="3"
                          maxlength="2000"
                          placeholder="library, opening hours, operating hours">{{ old('keywords') }}</textarea>

                <small>
                    Separate keywords using commas.
                </small>
            </div>

        </div>

        
{{-- Source Information --}}
<div class="kb-card kb-form-section">

    <div class="kb-card-header">
        <h3>Source Information</h3>
        <p>Specify where the knowledge comes from.</p>
    </div>

    {{-- Source Type --}}
    <div class="kb-form-group">

        <label>Source Type *</label>

        <div class="kb-source-options">

            @if($isDocumentMode)

                {{-- File Upload Source --}}
                <label class="kb-source-option is-selected">

                    <input type="radio"
                           name="source_type"
                           value="file"
                           checked
                           required>

                    <div>
                        <strong>File Upload</strong>

                        <p>
                            Knowledge extracted from
                            an uploaded document.
                        </p>
                    </div>

                </label>

            @else

                {{-- Manual Entry --}}
                <label class="kb-source-option">

                    <input type="radio"
                           name="source_type"
                           value="manual"
                           @checked(old('source_type', 'manual') === 'manual')
                           required>

                    <div>
                        <strong>Manual Entry</strong>
                        <p>Enter knowledge content manually.</p>
                    </div>

                </label>

                {{-- Website URL --}}
                <label class="kb-source-option">

                    <input type="radio"
                           name="source_type"
                           value="website"
                           @checked(old('source_type') === 'website')>

                    <div>
                        <strong>Website URL</strong>
                        <p>Add knowledge from an external website.</p>
                    </div>

                </label>

                {{-- File Upload --}}
                <label class="kb-source-option kb-source-disabled">

                    <input type="radio"
                           name="source_type"
                           value="file"
                           disabled>

                    <div>
                        <strong>File Upload</strong>

                        <p>
                            Create knowledge from PDF,
                            Word or TXT documents.
                        </p>

                        <a href="{{ route('admin.documents.index') }}">
                            Go to Document Management
                        </a>
                    </div>

                </label>

            @endif

        </div>

    </div>

    {{-- Source Name --}}
    <div class="kb-form-group">

        <label for="source_name">Source Name</label>

        <input type="text"
               name="source_name"
               id="source_name"
               value="{{ $isDocumentMode
                   ? $document->original_name
                   : old('source_name') }}"
               maxlength="255"
               placeholder="e.g. Southern University College Library"
               @readonly($isDocumentMode)>

        @if($isDocumentMode)

            <small>
                The source name is automatically obtained
                from the original document.
            </small>

        @endif

    </div>

    {{-- Source URL --}}
    @unless($isDocumentMode)

        <div class="kb-form-group"
             id="source-url-group"
             @if(old('source_type') !== 'website') hidden @endif>

            <label for="source_url">Source URL *</label>

            <input type="url"
                   name="source_url"
                   id="source_url"
                   value="{{ old('source_url') }}"
                   maxlength="2048"
                   placeholder="https://example.com"
                   @if(old('source_type') === 'website')
                       required
                   @else
                       disabled
                   @endif>

            <small>
                Enter the original website URL.
            </small>

        </div>

    @endunless

</div>



        {{-- Review Settings --}}
        <div class="kb-card kb-form-section">

            <div class="kb-card-header">
                <h3>Review Settings</h3>
                <p>Schedule future knowledge reviews.</p>
            </div>

            <div class="kb-form-group">
                <label for="next_review_date">
                    Next Review Date
                </label>

                <input type="date"
                       name="next_review_date"
                       id="next_review_date"
                       value="{{ old('next_review_date') }}">

                <small>
                    Set a date to review and update
                    this knowledge entry.
                </small>
            </div>

        </div>

        {{-- Form Actions --}}
        <div class="kb-form-actions">

            <a href="{{ $isDocumentMode
    ? route('admin.documents.show', $document)
    : route('admin.knowledge.index') }}"
   class="kb-btn kb-btn-secondary">

    Cancel

</a>

            <button type="submit"
                    class="kb-btn kb-btn-primary">
                Save Knowledge
            </button>

        </div>

    </form>

</div>



@endsection
