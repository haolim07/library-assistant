
{{-- Knowledge Table --}}
<div class="kb-table-wrapper">

    <table class="kb-table">

        <thead>
            <tr>
                <th>Title</th>
                <th>Category</th>
                <th>Source Type</th>
                <th>Status</th>
                <th>Updated At</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody>

            @forelse($knowledgeEntries as $knowledge)

                <tr>

                    {{-- Title --}}
                    <td>
                        <div class="kb-entry-title">
                            {{ $knowledge->title }}
                        </div>

                        <div class="kb-entry-subtitle">
                            {{ Str::limit($knowledge->content ?? '', 70) }}
                        </div>
                    </td>

                    {{-- Category --}}
                    <td>
                        {{ $knowledge->category }}
                    </td>

                    {{-- Source Type --}}
                    <td>
                        <span class="kb-source-badge
                            kb-source-{{ $knowledge->source_type }}">

                            @switch($knowledge->source_type)

                                @case('manual')
                                    Manual
                                    @break

                                @case('website')
                                    Website
                                    @break

                                @case('file')
                                    File
                                    @break

                                @default
                                    Unknown

                            @endswitch

                        </span>
                    </td>

                    {{-- Status --}}
                    <td>
                        <span class="kb-status-badge
                            kb-status-{{ $knowledge->status }}">

                            {{ ucfirst($knowledge->status) }}

                        </span>
                    </td>

                    {{-- Updated Date --}}
                    <td>
                        {{ $knowledge->updated_at?->format('d M Y') ?? '-' }}
                    </td>

                    {{-- Actions --}}
                    <td>
                        <div class="kb-table-actions">

                            <a href="{{ route('admin.knowledge.show', $knowledge) }}"
                               class="kb-action kb-action-view">
                                View
                            </a>

                            <a href="{{ route('admin.knowledge.edit', $knowledge) }}"
                               class="kb-action kb-action-edit">
                                Edit
                            </a>

                            <form action="{{ route('admin.knowledge.destroy', $knowledge) }}"
                                  method="POST"
                                  onsubmit="return confirm('Are you sure you want to delete this knowledge entry?');">

                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                        class="kb-action kb-action-delete">
                                    Delete
                                </button>

                            </form>

                        </div>
                    </td>

                </tr>

            @empty

                <tr>
                    <td colspan="6">

                        <div class="kb-empty-state">

                            <svg width="48" height="48"
                                 viewBox="0 0 24 24"
                                 fill="none"
                                 stroke="currentColor"
                                 stroke-width="1.5">
                                <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/>
                                <path d="M6.5 2H20V22H6.5A2.5 2.5 0 0 1 4 19.5V4.5A2.5 2.5 0 0 1 6.5 2Z"/>
                            </svg>

                            <h3>No knowledge entries found</h3>

                            @if(request()->filled('search')
                                || request()->filled('category')
                                || request()->filled('status')
                                || request()->filled('source_type')
                                || request()->filled('date_from')
                                || request()->filled('date_to'))

                                <p>
                                    Try changing your search or filters.
                                </p>

                                <a href="{{ route('admin.knowledge.index') }}"
                                   class="kb-btn kb-btn-secondary"
                                   data-kb-reset>
                                    Clear Filters
                                </a>

                            @else

                                <p>
                                    Start by adding your first
                                    knowledge entry.
                                </p>

                                <a href="{{ route('admin.knowledge.create') }}"
                                   class="kb-btn kb-btn-primary">
                                    + Add Knowledge
                                </a>

                            @endif

                        </div>

                    </td>
                </tr>

            @endforelse

        </tbody>

    </table>

</div>

{{-- Pagination --}}
<div class="kb-pagination-footer">

    <div class="kb-pagination-info">
        Showing {{ $knowledgeEntries->firstItem() ?? 0 }}
        to {{ $knowledgeEntries->lastItem() ?? 0 }}
        of {{ $knowledgeEntries->total() }} entries
    </div>

    <div class="kb-pagination-controls">
        {{ $knowledgeEntries->links('admin.knowledge.pagination') }}
    </div>

</div>
