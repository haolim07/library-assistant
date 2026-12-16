@extends('layouts.app')

@section('title', 'FAQ | University Library Knowledge Assistant')

@section('content')

@php
    $faqCategories = $faqs->pluck('category')->filter()->unique()->values();
@endphp

<section class="card">

    <div class="card-head" style="align-items:flex-start">
        <div>
            <h1>Frequently Asked Questions</h1>
            <p class="card-sub">Open a question to read the answer, or filter by topic.</p>
        </div>
    </div>

    @if($faqCategories->count() > 1)
        <div class="chips" id="faqFilters" role="group" aria-label="Filter by category">
            <button type="button" class="chip active" data-filter="">All</button>
            @foreach($faqCategories as $cat)
                <button type="button" class="chip" data-filter="{{ $cat }}">{{ $cat }}</button>
            @endforeach
        </div>
    @endif

    @if(!empty($search))
        <p class="result-count" style="margin-top:16px">
            {{ $faqs->count() }} {{ \Illuminate\Support\Str::plural('result', $faqs->count()) }}
            for “{{ $search }}” ·
            <a href="{{ route('faqs.index') }}" style="color:var(--accent)">Clear search</a>
        </p>
    @endif

    <div class="faq-list" style="margin-top:12px">
        @forelse ($faqs as $faq)
            <details class="faq-item" data-category="{{ $faq->category }}">
                <summary>
                    <span>
                        <span class="faq-cat">{{ $faq->category }}</span>
                        {{ $faq->question }}
                    </span>
                    <span class="faq-toggle" aria-hidden="true">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"><path d="M12 5v14M5 12h14"/></svg>
                    </span>
                </summary>
                <div class="faq-answer">{{ $faq->answer }}</div>
            </details>
        @empty
            <div class="empty">
                <h3>Nothing found</h3>
                <p>Try a different keyword, or <a href="{{ route('chatbot.index') }}">ask the assistant</a>.</p>
            </div>
        @endforelse
    </div>

</section>

@endsection

@section('panel')
    <div class="panel-badge">
        <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
    </div>

    <h3>Can't find your answer?</h3>
    <p class="sub">Ask the Library Assistant</p>

    <p class="panel-text">
        Type your question in your own words and the assistant will look for the
        best matching answer. For anything it cannot answer, please contact the
        library staff.
    </p>

    <a href="{{ route('chatbot.index') }}" class="btn">Ask the assistant</a>
    <a href="{{ route('resources.index') }}" class="btn btn-outline">Browse e-resources</a>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const filters = document.getElementById('faqFilters');
    if (!filters) return;

    const items = document.querySelectorAll('.faq-item');

    filters.addEventListener('click', function (event) {
        const btn = event.target.closest('[data-filter]');
        if (!btn) return;

        filters.querySelectorAll('.chip').forEach(function (c) { c.classList.remove('active'); });
        btn.classList.add('active');

        const value = btn.dataset.filter;
        items.forEach(function (item) {
            item.hidden = value !== '' && item.dataset.category !== value;
            if (item.hidden) item.open = false;
        });
    });
});
</script>
@endpush
