@extends('layouts.app')

@section('title', 'Publications')

@section('content')
<section class="page-hero">
    <div class="container">
        <h1>Publications</h1>
        <p>Research output of the Centre: journal articles, conference papers, technical reports and policy briefs.</p>
    </div>
</section>

<section class="section">
    <div class="container narrow">
        @if($publications->isEmpty())
            <div class="empty-state">
                <h3>Publications coming soon</h3>
                <p>The Centre's research publications will be listed here.</p>
            </div>
        @else
            @foreach($publications as $year => $items)
            <div class="pub-year">
                <h2>{{ $year ?: 'Undated' }}</h2>
                @foreach($items as $pub)
                <div class="pub-item">
                    <span class="pub-type">{{ str_replace('_', ' ', ucfirst($pub->type)) }}</span>
                    <h3>{{ $pub->title }}</h3>
                    <p class="pub-meta">
                        {{ $pub->authors }}
                        @if($pub->journal) · <em>{{ $pub->journal }}</em>@endif
                    </p>
                    @if($pub->abstract)<p class="pub-abstract">{{ Str::limit($pub->abstract, 250) }}</p>@endif
                    <div class="pub-links">
                        @if($pub->link)<a href="{{ $pub->link }}" target="_blank" rel="noopener">View online ↗</a>@endif
                        @if($pub->file)<a href="{{ Storage::url($pub->file) }}" target="_blank" rel="noopener">Download PDF ↓</a>@endif
                    </div>
                </div>
                @endforeach
            </div>
            @endforeach
        @endif
    </div>
</section>
@endsection
