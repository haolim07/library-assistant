
{{-- Document Table --}}
<div class="doc-table-wrapper">

    <table class="doc-table">

        <thead>
            <tr>
                <th>File Name</th>
                <th>Type</th>
                <th>Size</th>
                <th>Status</th>
                <th>Uploaded At</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody>

            @forelse($documents as $document)

                <tr>

                    {{-- File Name --}}
                    <td>
                        <div class="doc-file-info">

                            <div class="doc-file-icon doc-file-{{ $document->file_type }}">

                                <svg width="24"
                                     height="24"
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

                            <div class="doc-file-name">

                                <strong title="{{ $document->original_name }}">
                                    {{ \Illuminate\Support\Str::limit(
                                        $document->original_name, 45
                                    ) }}
                                </strong>

                                <small>
                                    {{ strtoupper($document->file_type) }} Document
                                </small>

                            </div>

                        </div>
                    </td>

                    {{-- File Type --}}
                    <td>
                        <span class="doc-type-badge doc-type-{{ $document->file_type }}">
                            {{ strtoupper($document->file_type) }}
                        </span>
                    </td>

                    {{-- File Size --}}
                    <td>
                        @if($document->file_size >= 1048576)

                            {{ number_format(
                                $document->file_size / 1048576, 2
                            ) }} MB

                        @elseif($document->file_size >= 1024)

                            {{ number_format(
                                $document->file_size / 1024, 2
                            ) }} KB

                        @else

                            {{ $document->file_size }} B

                        @endif
                    </td>

                    {{-- Processing Status --}}
                    <td>

                        <span class="doc-status-badge doc-status-{{ $document->processing_status }}">

                            @switch($document->processing_status)

                                @case('pending')
                                    Pending
                                    @break

                                @case('processing')
                                    Processing
                                    @break

                                @case('completed')
                                    Processed
                                    @break

                                @case('failed')
                                    Failed
                                    @break

                                @default
                                    Unknown

                            @endswitch

                        </span>

                    </td>

                    {{-- Uploaded Date --}}
                    <td>
                        <div class="doc-upload-date">

                            <span>
                                {{ $document->created_at?->format('d M Y') ?? '-' }}
                            </span>

                            <small>
                                {{ $document->created_at?->format('h:i A') ?? '' }}
                            </small>

                        </div>
                    </td>

                    {{-- Actions --}}
                    <td>

                        <div class="doc-table-actions">

                            {{-- View Button --}}
                            <a href="{{ route('admin.documents.show', $document) }}"
                               class="doc-action-btn doc-action-view"
                               title="View Document"
                               aria-label="View Document">

                                <svg width="18"
                                     height="18"
                                     viewBox="0 0 24 24"
                                     fill="none"
                                     stroke="currentColor"
                                     stroke-width="2">

                                    <path d="M2 12s3.5-7 10-7
                                             10 7 10 7-3.5 7-10 7
                                             -10-7-10-7Z"/>

                                    <circle cx="12" cy="12" r="3"/>

                                </svg>

                            </a>

                            {{-- Download Button --}}
                            <a href="{{ route('admin.documents.download', $document) }}"
                               class="doc-action-btn doc-action-download"
                               title="Download Document"
                               aria-label="Download Document">

                                <svg width="18"
                                     height="18"
                                     viewBox="0 0 24 24"
                                     fill="none"
                                     stroke="currentColor"
                                     stroke-width="2">

                                    <path d="M12 3v12"/>
                                    <path d="m7 10 5 5 5-5"/>
                                    <path d="M4 17v4h16v-4"/>

                                </svg>

                            </a>

                            {{-- Delete Button --}}
                            <form action="{{ route('admin.documents.destroy', $document) }}"
                                  method="POST"
                                  onsubmit="return confirm('Are you sure you want to delete this document?');">

                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                        class="doc-action-btn doc-action-delete"
                                        title="Delete Document"
                                        aria-label="Delete Document"
                                        @disabled($document->processing_status === 'processing')>

                                    <svg width="18"
                                         height="18"
                                         viewBox="0 0 24 24"
                                         fill="none"
                                         stroke="currentColor"
                                         stroke-width="2">

                                        <path d="M3 6h18"/>
                                        <path d="M8 6V3h8v3"/>
                                        <path d="M5 6l1 15h12l1-15"/>
                                        <path d="M10 10v7M14 10v7"/>

                                    </svg>

                                </button>

                            </form>

                        </div>

                    </td>

                </tr>

            @empty

                {{-- Empty State --}}
                <tr>

                    <td colspan="6">

                        <div class="doc-empty-state">

                            <div class="doc-empty-icon">

                                <svg width="48"
                                     height="48"
                                     viewBox="0 0 24 24"
                                     fill="none"
                                     stroke="currentColor"
                                     stroke-width="1.5">

                                    <path d="M3 7V5a2 2 0 0 1 2-2h5
                                             l2 3h7a2 2 0 0 1 2 2v2"/>

                                    <path d="M3 7h16l3 4-3 10H3Z"/>

                                </svg>

                            </div>

                            <h3>No documents found</h3>

                            @if(
                                request()->filled('search') ||
                                request()->filled('file_type') ||
                                request()->filled('status') ||
                                request()->filled('date_from') ||
                                request()->filled('date_to')
                            )

                                <p>
                                    No documents match your search or filters.
                                </p>

                                <a href="{{ route('admin.documents.index') }}"
                                   class="doc-btn doc-btn-secondary"
                                   data-doc-reset>

                                    Clear Filters

                                </a>

                            @else

                                <p>
                                    Upload your first document to get started.
                                </p>

                                <a href="{{ route('admin.documents.create') }}"
                                   class="doc-btn doc-btn-primary">

                                    + Upload Document

                                </a>

                            @endif

                        </div>

                    </td>

                </tr>

            @endforelse

        </tbody>

    </table>

</div>

{{-- Pagination Footer --}}
<div class="doc-pagination-footer">

    <div class="doc-pagination-info">

        Showing
        {{ $documents->firstItem() ?? 0 }}
        to
        {{ $documents->lastItem() ?? 0 }}
        of
        {{ $documents->total() }}
        documents

    </div>

    <div class="doc-pagination-controls">

        {{ $documents->links('admin.documents.pagination') }}

    </div>

</div>

