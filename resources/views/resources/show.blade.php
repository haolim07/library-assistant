@extends('layouts.app')

@section('title', $resource->name . ' | University Library Knowledge Assistant')

@php
    $safeUrl = ($resource->url
        && filter_var($resource->url, FILTER_VALIDATE_URL)
        && in_array(parse_url($resource->url, PHP_URL_SCHEME), ['http', 'https'], true))
        ? $resource->url : '';
@endphp

@section('content')

<section class="card">

    <a href="{{ route('resources.index') }}" class="back-link">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="m15 6-6 6 6 6"/></svg>
        Back to E-Resources
    </a>

    <div class="detail-top" style="margin-top:18px">
        <span class="res-cat">{{ $resource->category }}</span>
        <span class="badge {{ $resource->access_type === 'Open Access' ? 'open' : '' }}">{{ $resource->access_type }}</span>
    </div>

    <h1 class="detail-title">{{ $resource->name }}</h1>

    <section class="detail-section">
        <h2>About This Resource</h2>
        <p>{{ $resource->description ?: 'Information is not available yet.' }}</p>
    </section>

    <section class="detail-section">
        <h2>Available Content</h2>
        <p class="resource-detail-text">
         {{ $resource->available_content ?: 'Information is not available yet.' }}
        </p>
    </section>

    <section class="detail-section">
        <h2>How to Access</h2>
        <p class="resource-detail-text">
         {{ $resource->how_to_access ?: 'Access instructions are not available yet.' }}
        </p>
    </section>

    <section class="detail-section">
        <h2>How to Search</h2>
        <p class="resource-detail-text">
         {{ $resource->how_to_search ?: 'Search instructions are not available yet.' }}
        </p>
    </section>

    <section class="detail-section">
        <h2>Access Requirements</h2>
        <p class="resource-detail-text">
         {{ $resource->access_requirements ?: 'Access requirements are not available yet.' }}
        </p>
    </section>

    <div class="detail-actions">
        <a href="{{ route('resources.index') }}" class="btn btn-outline">← Back to E-Resources</a>

        @if($safeUrl)
            <a href="{{ $safeUrl }}" target="_blank" rel="noopener noreferrer" class="btn">Visit Resource ↗</a>
        @endif
    </div>

</section>

@endsection

@section('panel')
    @include('partials.resource-cover', ['resource' => $resource, 'large' => true])

    <h3 style="margin-top:22px">{{ $resource->name }}</h3>
    <p class="sub">{{ $resource->category }}</p>

    <div class="stats two">
        <div class="stat"><b>{{ $resource->access_type }}</b><span>Access</span></div>
        <div class="stat"><b>{{ $safeUrl ? 'Online' : 'Not yet' }}</b><span>Direct link</span></div>
    </div>

    <p class="panel-text">{{ $resource->description }}</p>

    @if($safeUrl)
        <a href="{{ $safeUrl }}" target="_blank" rel="noopener noreferrer" class="btn">Visit resource ↗</a>
    @endif
    <a href="{{ route('chatbot.index') }}" class="btn btn-outline">Ask the assistant</a>
@endsection
