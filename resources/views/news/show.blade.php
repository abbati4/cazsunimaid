@extends('layouts.app')

@section('title', $post->title)

@section('content')
<section class="page-hero">
    <div class="container">
        <div class="news-meta">
            @if($post->category)<span class="news-cat">{{ $post->category }}</span>@endif
            <time>{{ $post->published_at?->format('F j, Y') }}</time>
        </div>
        <h1>{{ $post->title }}</h1>
    </div>
</section>

<section class="section">
    <div class="container narrow">
        @if($post->image)
        <img src="{{ Storage::url($post->image) }}" alt="{{ $post->title }}" class="detail-image">
        @endif
        @if($post->excerpt)<p class="lead">{{ $post->excerpt }}</p>@endif
        <div class="prose">{!! $post->body !!}</div>

        <a href="{{ route('news') }}" class="btn btn-text">← Back to all news</a>

        @if($recent->isNotEmpty())
        <div class="related">
            <h3>More news</h3>
            <ul>
                @foreach($recent as $r)
                <li><a href="{{ route('news.show', $r) }}">{{ $r->title }}</a> <time>({{ $r->published_at->format('M Y') }})</time></li>
                @endforeach
            </ul>
        </div>
        @endif
    </div>
</section>
@endsection
