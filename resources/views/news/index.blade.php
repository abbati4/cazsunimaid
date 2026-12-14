@extends('layouts.app')

@section('title', 'News & Events')

@section('content')
<section class="page-hero">
    <div class="container">
        <h1>News & Events</h1>
        <p>Updates, announcements and stories from the Centre.</p>
    </div>
</section>

<section class="section">
    <div class="container">
        @if($posts->isEmpty())
            <div class="empty-state">
                <h3>No news yet</h3>
                <p>News and announcements from the Centre will appear here.</p>
            </div>
        @else
        <div class="card-grid">
            @foreach($posts as $post)
            <a href="{{ route('news.show', $post) }}" class="news-card">
                <div class="news-image">
                    @if($post->image)
                        <img src="{{ Storage::url($post->image) }}" alt="{{ $post->title }}">
                    @else
                        <div class="image-placeholder"><span>CAZS</span></div>
                    @endif
                </div>
                <div class="news-body">
                    <div class="news-meta">
                        @if($post->category)<span class="news-cat">{{ $post->category }}</span>@endif
                        <time>{{ $post->published_at->format('M j, Y') }}</time>
                    </div>
                    <h3>{{ $post->title }}</h3>
                    <p>{{ Str::limit($post->excerpt, 110) }}</p>
                </div>
            </a>
            @endforeach
        </div>
        <div class="pagination-wrap">{{ $posts->links() }}</div>
        @endif
    </div>
</section>
@endsection
