@extends('layouts.app')

@section('title', 'E-Resources | University Library Knowledge Assistant')

@php
    // Only allow http / https links
    $safeUrl = function ($resource) {
        return ($resource->url
            && filter_var($resource->url, FILTER_VALIDATE_URL)
            && in_array(parse_url($resource->url, PHP_URL_SCHEME), ['http', 'https'], true))
            ? $resource->url : '';
    };
    $first = $resources->first();
@endphp

@section('content')

<section class="card">

    <div class="card-head" style="align-items:flex-start">
        <div>
            <h1>E-Resources</h1>
            <p class="card-sub">Databases, journals, e-books and more, all in one place.</p>
        </div>
    </div>

    <div class="chips" role="navigation" aria-label="Categories">
        <a href="{{ route('resources.index', ['search' => $search]) }}"
           class="chip {{ !$category ? 'active' : '' }}">All</a>

        @foreach($categories as $item)
            <a href="{{ route('resources.index', ['category' => $item, 'search' => $search]) }}"
               class="chip {{ $category === $item ? 'active' : '' }}">{{ $item }}</a>
        @endforeach
    </div>

    @if($search !== '')
        <p class="result-count" style="margin-top:16px">
            {{ $resources->count() }} {{ \Illuminate\Support\Str::plural('result', $resources->count()) }}
            for “{{ $search }}” ·
            <a href="{{ route('resources.index', array_filter(['category' => $category])) }}" style="color:var(--accent)">Clear search</a>
        </p>
    @endif

    <div class="covers" id="resourceGrid" style="margin-top:22px">
        @forelse($resources as $resource)
            <a href="{{ route('resources.show', $resource) }}"
               class="res-item {{ $loop->first ? 'is-active' : '' }}"
               data-name="{{ $resource->name }}"
               data-category="{{ $resource->category }}"
               data-slug="cat-{{ \Illuminate\Support\Str::slug($resource->category) }}"
               data-desc="{{ $resource->description }}"
               data-access="{{ $resource->access_type }}"
               data-url="{{ $safeUrl($resource) }}"
               data-show="{{ route('resources.show', $resource) }}">
                @include('partials.resource-cover', ['resource' => $resource])
                <div class="res-meta">
                    <b>{{ $resource->name }}</b>
                    <span>{{ $resource->access_type }}</span>
                </div>
            </a>
        @empty
            <div class="empty" style="grid-column:1/-1">
                <h3>No resources found</h3>
                <p>Try another keyword or category.</p>
            </div>
        @endforelse
    </div>

</section>

@endsection

@if($first)
@section('panel')
    <div id="pvCover" class="cover lg cat-{{ \Illuminate\Support\Str::slug($first->category) }}">
        <span class="cover-cat" id="pvCat">{{ $first->category }}</span>
        <span class="cover-name" id="pvName">{{ $first->name }}</span>
    </div>

    <h3 id="pvTitle" style="margin-top:22px">{{ $first->name }}</h3>
    <p class="sub" id="pvSub">{{ $first->category }}</p>

    <div class="stats two">
        <div class="stat"><b id="pvAccess">{{ $first->access_type }}</b><span>Access</span></div>
        <div class="stat"><b id="pvLink">{{ $safeUrl($first) ? 'Online' : 'Not yet' }}</b><span>Direct link</span></div>
    </div>

    <p class="panel-text" id="pvDesc">{{ $first->description }}</p>

    <a href="{{ route('resources.show', $first) }}" class="btn" id="pvDetails">View details</a>
    <a href="{{ $safeUrl($first) }}" target="_blank" rel="noopener noreferrer" class="btn btn-outline" id="pvVisit" @if(!$safeUrl($first)) hidden @endif>Visit resource ↗</a>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const items = document.querySelectorAll('#resourceGrid .res-item');
    if (!items.length || !document.getElementById('pvCover')) return;

    const $ = function (id) { return document.getElementById(id); };

    function preview(item) {
        items.forEach(function (i) { i.classList.remove('is-active'); });
        item.classList.add('is-active');

        const d = item.dataset;
        $('pvCover').className = 'cover lg ' + d.slug;
        $('pvCat').textContent = d.category;
        $('pvName').textContent = d.name;
        $('pvTitle').textContent = d.name;
        $('pvSub').textContent = d.category;
        $('pvAccess').textContent = d.access;
        $('pvLink').textContent = d.url ? 'Online' : 'Not yet';
        $('pvDesc').textContent = d.desc;
        $('pvDetails').href = d.show;

        const visit = $('pvVisit');
        if (d.url) { visit.href = d.url; visit.hidden = false; }
        else { visit.hidden = true; }
    }

    items.forEach(function (item) {
        item.addEventListener('mouseenter', function () { preview(item); });
        item.addEventListener('focus', function () { preview(item); });
    });
});
</script>
@endpush
@endif
