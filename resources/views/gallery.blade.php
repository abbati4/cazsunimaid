@extends('layouts.app')

@section('title', 'Gallery')

@section('content')
<section class="page-hero">
    <div class="container">
        <h1>Gallery</h1>
        <p>Field work, events and life at the Centre.</p>
    </div>
</section>

<section class="section">
    <div class="container">
        @if($albums->isEmpty())
            <div class="empty-state">
                <h3>Gallery coming soon</h3>
                <p>Photos from the Centre's activities will be published here.</p>
            </div>
        @else
            @foreach($albums as $album => $items)
            <div class="album">
                <h2>{{ $album }}</h2>
                <div class="gallery-grid">
                    @foreach($items as $item)
                    <figure class="gallery-item">
                        <img src="{{ Storage::url($item->image) }}" alt="{{ $item->title ?? 'CAZS photo' }}" loading="lazy">
                        @if($item->caption || $item->title)
                        <figcaption>{{ $item->caption ?? $item->title }}</figcaption>
                        @endif
                    </figure>
                    @endforeach
                </div>
            </div>
            @endforeach
        @endif
    </div>
</section>
@endsection
