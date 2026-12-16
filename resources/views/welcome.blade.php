@extends('layouts.app')

@section('title', 'University Library Knowledge Assistant')

@section('content')

{{-- Ask --}}
<section class="card ask-card">
    <span class="eyebrow">University Library</span>
    <h1>What can we help you find today?</h1>
    <p>Ask about opening hours, borrowing, your library account or e-resources.</p>

    <form class="ask-form" method="GET" action="{{ route('chatbot.index') }}">
        <input type="text" name="q" maxlength="500" placeholder="Ask a library question…" aria-label="Ask a library question" required>
        <button type="submit" class="btn">Ask</button>
    </form>

    <div class="ask-chips">
        <a class="chip" href="{{ route('chatbot.index', ['q' => 'What are the library opening hours?']) }}">Opening hours</a>
        <a class="chip" href="{{ route('chatbot.index', ['q' => 'How many books can I borrow?']) }}">Borrowing books</a>
        <a class="chip" href="{{ route('chatbot.index', ['q' => 'What are E-Resources?']) }}">What are e-resources?</a>
    </div>
</section>

{{-- E-Resources --}}
<section class="card">
    <div class="card-head">
        <h2>E-Resources</h2>
        <a href="{{ route('resources.index') }}" class="see-all">See All
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="m9 6 6 6-6 6"/></svg>
        </a>
    </div>

    <div class="covers">
        @forelse($featured as $resource)
            <a href="{{ route('resources.show', $resource) }}" class="res-item">
                @include('partials.resource-cover', ['resource' => $resource])
                <div class="res-meta">
                    <b>{{ $resource->name }}</b>
                    <span>{{ $resource->access_type }}</span>
                </div>
            </a>
        @empty
            <div class="empty" style="grid-column:1/-1">
                <h3>No resources yet</h3>
                <p>Run the e-resource seeder to add some.</p>
            </div>
        @endforelse
    </div>
</section>

{{-- Questions --}}
@if($questions->isNotEmpty())
<section class="card">
    <div class="card-head">
        <h2>Popular questions</h2>
        <a href="{{ route('faqs.index') }}" class="see-all">See All
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="m9 6 6 6-6 6"/></svg>
        </a>
    </div>

    <div class="q-list">
        @foreach($questions as $faq)
            <a class="q-row" href="{{ route('chatbot.index', ['q' => $faq->question]) }}">
                <span>
                    {{ $faq->question }}
                    <small>{{ $faq->category }}</small>
                </span>
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m9 6 6 6-6 6"/></svg>
            </a>
        @endforeach
    </div>
</section>
@endif

@endsection

@section('panel')
    <div class="panel-badge">
        <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
    </div>

    <h3>Library Assistant</h3>
    <p class="sub">Answers from the library FAQ</p>

    <div class="stats">
        <div class="stat"><b>{{ $faqCount }}</b><span>FAQs</span></div>
        <div class="stat"><b>{{ $resourceCount }}</b><span>Resources</span></div>
        <div class="stat"><b>{{ $categoryCount }}</b><span>Categories</span></div>
    </div>

    <p class="panel-text">
        Type your question the way you would say it. The assistant looks for the
        best matching answer in the library knowledge base. If it cannot find
        one, library staff are happy to help.
    </p>

    <a href="{{ route('chatbot.index') }}" class="btn">Start chatting</a>
    <a href="{{ route('faqs.index') }}" class="btn btn-outline">Browse FAQs</a>
@endsection
