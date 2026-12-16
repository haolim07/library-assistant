
@extends('layouts.admin')

@section('title', 'Edit Knowledge')

@section('page-title', 'Edit Knowledge')

@section('page-description', 'Update existing library knowledge.')

@section('content')

@php
    $isDocumentMode = $knowledge->source_type === 'file';
    $document = $knowledge->document;
@endphp

<div class="kb-page">

    {{-- Page Heading --}}
    <div class="kb-heading">

        <div>
            <h2>Edit Knowledge</h2>
            <p>Update and maintain library knowledge.</p>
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

    {{-- Edit Knowledge Form --}}
    <form action="{{ route('admin.knowledge.update', $knowledge) }}"
          method="POST"
          class="kb-knowledge-form">

        @csrf
        @method('PUT')


{{-- Source Document Information --}}
@if($isDocumentMode)

    <input type="hidden"
           name="document_id"
           value="{{ $knowledge->document_id }}">

    <div class="kb-card kb-form-section">

        <div class="kb-card-header">

            <h3>Source Document</h3>

            <p>
                This knowledge entry is linked to
                an uploaded document.
            </p>

        </div>

        @if($document)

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
                           value="{{ $document->processing_status === 'completed'
                               ? 'Processed'
                               : ucfirst($document->processing_status) }}"
                           readonly>

                </div>

            </div>

            <a href="{{ route('admin.documents.show', $document) }}"
               class="kb-btn kb-btn-secondary">

                View Original Document

            </a>

        @else

            <div class="kb-alert kb-alert-error">

                The original source document could not be found.

            </div>

        @endif

    </div>

@endif


        {{-- Basic Information --}}
        <div class="kb-card kb-form-section">

            <div class="kb-card-header">

                <h3>Basic Information</h3>
                <p>Update the main knowledge information.</p>

            </div>

            {{-- Title --}}
            <div class="kb-form-group">

                <label for="title">Title *</label>

                <input type="text"
                       id="title"
                       name="title"
                       value="{{ old('title', $knowledge->title) }}"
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
                                @selected(old('category', $knowledge->category) === $category)>

                                {{ $category }}

                            </option>

                        @endforeach

                    </select>

                </div>

                {{-- Status --}}
                <div class="kb-form-group">

                    <label for="status">Status *</label>

                    <select name="status"
                            id="status"
                            required>

                        <option value="draft"
                            @selected(old('status', $knowledge->status) === 'draft')>

                            Draft

                        </option>

                        <option value="published"
                            @selected(old('status', $knowledge->status) === 'published')>

                            Published

                        </option>

                    </select>

                </div>

            </div>

            {{-- Content --}}
            <div class="kb-form-group">

                <label for="content">Content *</label>

                <textarea name="content"
                          id="content"
                          rows="10"
                          required>{{ old('content', $knowledge->content) }}</textarea>

            </div>

            {{-- Keywords --}}
            <div class="kb-form-group">

                <label for="keywords">Keywords</label>

                <textarea name="keywords"
                          id="keywords"
                          rows="3"
                          maxlength="2000">{{ old('keywords', $knowledge->keywords) }}</textarea>

                <small>
                    Separate keywords using commas.
                </small>

            </div>

        </div>

        
{{-- Source Information --}}
<div class="kb-card kb-form-section">

    <div class="kb-card-header">

        <h3>Source Information</h3>

        <p>Update the original knowledge source.</p>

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
                           @checked(old('source_type', $knowledge->source_type) === 'manual')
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
                           @checked(old('source_type', $knowledge->source_type) === 'website')>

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
                            File-based knowledge must be
                            created from Document Management.
                        </p>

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
               maxlength="255"
               value="{{ $isDocumentMode
                   ? ($document?->original_name ?? $knowledge->source_name)
                   : old('source_name', $knowledge->source_name) }}"
               @readonly($isDocumentMode)>

        @if($isDocumentMode)

            <small>
                The original document source cannot be changed.
            </small>

        @endif

    </div>

    {{-- Source URL --}}
    @unless($isDocumentMode)

        <div class="kb-form-group"
             id="source-url-group"
             @if(old('source_type', $knowledge->source_type) !== 'website') hidden @endif>

            <label for="source_url">Source URL *</label>

            <input type="url"
                   name="source_url"
                   id="source_url"
                   maxlength="2048"
                   value="{{ old('source_url', $knowledge->source_url) }}"
                   placeholder="https://example.com"
                   @if(old('source_type', $knowledge->source_type) === 'website')
                       required
                   @else
                       disabled
                   @endif>

        </div>

    @endunless

</div>



        {{-- Review Settings --}}
        <div class="kb-card kb-form-section">

            <div class="kb-card-header">

                <h3>Review Settings</h3>

                <p>Update the scheduled knowledge review date.</p>

            </div>

            <div class="kb-form-group">

                <label for="next_review_date">
                    Next Review Date
                </label>

                <input type="date"
                       name="next_review_date"
                       id="next_review_date"
                       value="{{ old(
                           'next_review_date',
                           $knowledge->next_review_date
                               ? \Illuminate\Support\Carbon::parse(
                                   $knowledge->next_review_date
                               )->format('Y-m-d')
                               : ''
                       ) }}">

                <small>
                    Set a date to review and update this knowledge entry.
                </small>

            </div>

        </div>

        {{-- Form Actions --}}
        <div class="kb-form-actions">

            <a href="{{ route('admin.knowledge.index') }}"
               class="kb-btn kb-btn-secondary">

                Cancel

            </a>

            <button type="submit"
                    class="kb-btn kb-btn-primary">

                Update Knowledge

            </button>

        </div>

    </form>

</div>


@endsection
