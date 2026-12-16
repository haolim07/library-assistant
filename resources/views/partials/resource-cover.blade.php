{{-- Book-cover style tile for an e-resource. Usage: @include('partials.resource-cover', ['resource' => $r, 'large' => false]) --}}
<div class="cover cat-{{ \Illuminate\Support\Str::slug($resource->category) }} {{ !empty($large) ? 'lg' : '' }}">
    <span class="cover-cat">{{ $resource->category }}</span>
    <span class="cover-name">{{ $resource->name }}</span>
</div>
