
@extends('layouts.admin')

@section('title', 'Upload Document')

@section('page-title', 'Upload Document')

@section('page-description', 'Upload and process a library document.')

@section('content')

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

    {{-- Page Heading --}}
    <div class="doc-heading">

        <div>
            <h2>Upload Document</h2>

            <p>
                Upload a document to extract its content
                for the library knowledge base.
            </p>
        </div>

    </div>

    {{-- Error Message --}}
    @if(session('error'))

        <div class="doc-alert doc-alert-error"
             role="alert">

            {{ session('error') }}

        </div>

    @endif

    {{-- Validation Errors --}}
    @if($errors->any())

        <div class="doc-alert doc-alert-error"
             role="alert">

            <strong>Unable to upload document.</strong>

            <ul>
                @foreach($errors->all() as $error)

                    <li>{{ $error }}</li>

                @endforeach
            </ul>

        </div>

    @endif

    {{-- Upload Card --}}
    <div class="doc-card doc-upload-card">

        <div class="doc-card-header">

            <h3>Document Information</h3>

            <p>Select a document to upload and process.</p>

        </div>

        {{-- Upload Form --}}
        <form action="{{ route('admin.documents.store') }}"
              method="POST"
              enctype="multipart/form-data"
              id="doc-upload-form"
              class="doc-upload-form">

            @csrf

            {{-- File Upload Area --}}
            <div class="doc-upload-area"
                 id="doc-upload-area">

                {{-- Upload Icon --}}
                <div class="doc-upload-icon">

                    <svg width="40"
                         height="40"
                         viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="1.5">

                        <path d="M12 16V4"/>
                        <path d="m7 9 5-5 5 5"/>
                        <path d="M4 16v4h16v-4"/>

                    </svg>

                </div>

                <h3>Drag & drop your document here</h3>

                <p>
                    Or browse files from your device.
                </p>

                {{-- File Input --}}
                <div class="doc-file-input-wrapper">

                    <input type="file"
                           name="document"
                           id="document"
                           class="doc-file-input"
                           accept=".pdf,.docx,.txt"
                           data-max-size="{{ $maxFileSize * 1024 * 1024 }}"
                           required>

                    <label for="document"
                           class="doc-btn doc-btn-primary doc-browse-btn">

                        Browse Files

                    </label>

                </div>

                <small class="doc-upload-limit">

                    Maximum file size:
                    {{ $maxFileSize }} MB

                </small>

            </div>

            {{-- Selected File Preview --}}
            <div class="doc-selected-file"
                 id="doc-selected-file"
                 hidden>

                <div class="doc-selected-file-icon">

                    <svg width="28"
                         height="28"
                         viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="1.5">

                        <path d="M14 2H6a2 2 0 0 0-2 2v16
                                 a2 2 0 0 0 2 2h12
                                 a2 2 0 0 0 2-2V8Z"/>

                        <path d="M14 2v6h6"/>

                    </svg>

                </div>

                <div class="doc-selected-file-info">

                    <strong id="doc-selected-file-name"></strong>

                    <small id="doc-selected-file-size"></small>

                </div>

                <button type="button"
                        id="doc-remove-file"
                        class="doc-remove-file"
                        title="Remove File"
                        aria-label="Remove File">

                    <svg width="20"
                         height="20"
                         viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="2">

                        <path d="m6 6 12 12"/>
                        <path d="M18 6 6 18"/>

                    </svg>

                </button>

            </div>

            {{-- Client-side Validation Error --}}
            <div class="doc-alert doc-alert-error"
                 id="doc-upload-error"
                 role="alert"
                 hidden>
            </div>

            {{-- Supported File Formats --}}
            <div class="doc-supported-section">

                <h4>Supported File Formats</h4>

                <div class="doc-supported-grid">

                    @foreach($supportedTypes as $type)

                        <div class="doc-format-card">

                            <div class="doc-format-icon doc-file-{{ $type }}">

                                <svg width="28"
                                     height="28"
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

                            <strong>{{ strtoupper($type) }}</strong>

                            <small>

                                @switch($type)

                                    @case('pdf')
                                        Portable Document
                                        @break

                                    @case('docx')
                                        Word Document
                                        @break

                                    @case('txt')
                                        Text Document
                                        @break

                                    @default
                                        Document

                                @endswitch

                            </small>

                        </div>

                    @endforeach

                </div>

            </div>

            {{-- Processing Information --}}
            <div class="doc-processing-info">

                <div class="doc-processing-info-icon">

                    <svg width="24"
                         height="24"
                         viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="2">

                        <circle cx="12" cy="12" r="10"/>
                        <path d="M12 11v5"/>
                        <path d="M12 8h.01"/>

                    </svg>

                </div>

                <div>

                    <h4>Automatic Document Processing</h4>

                    <p>
                        The system will automatically extract
                        and clean text from your document
                        after uploading.
                    </p>

                    <p>
                        Successfully processed documents can
                        be used to create knowledge entries.
                    </p>

                    <p>
                        Scanned PDFs without readable text
                        and password-protected documents
                        may not be supported.
                    </p>

                </div>

            </div>

            {{-- Form Actions --}}
            <div class="doc-form-actions">

                <a href="{{ route('admin.documents.index') }}"
                   class="doc-btn doc-btn-secondary">

                    Cancel

                </a>

                <button type="submit"
                        id="doc-upload-submit"
                        class="doc-btn doc-btn-primary">

                    <svg width="18"
                         height="18"
                         viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="2">

                        <path d="M12 16V4"/>
                        <path d="m7 9 5-5 5 5"/>
                        <path d="M4 16v4h16v-4"/>

                    </svg>

                    <span id="doc-upload-button-text">
                        Upload & Process
                    </span>

                </button>

            </div>

            {{-- Upload Processing Indicator --}}
            <div class="doc-upload-progress"
                 id="doc-upload-progress"
                 role="status"
                 aria-live="polite"
                 hidden>

                <span class="doc-loading-spinner"></span>

                <div>

                    <strong>
                        Uploading and processing document...
                    </strong>

                    <p>
                        Please wait. Do not close or refresh this page.
                    </p>

                </div>

            </div>

        </form>

    </div>

</div>

@endsection
