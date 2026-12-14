@extends('layouts.app')

@section('title', $project->title)

@section('content')
<section class="page-hero">
    <div class="container">
        @if($project->theme)<span class="project-theme">{{ $project->theme }}</span>@endif
        <h1>{{ $project->title }}</h1>
        <p><span class="project-status status-{{ $project->status }}">{{ ucfirst($project->status) }}</span>
        @if($project->start_date) · {{ $project->start_date->format('Y') }}@if($project->end_date) – {{ $project->end_date->format('Y') }}@endif @endif
        @if($project->funder) · Funded by {{ $project->funder }}@endif</p>
    </div>
</section>

<section class="section">
    <div class="container narrow">
        @if($project->featured_image)
        <img src="{{ Storage::url($project->featured_image) }}" alt="{{ $project->title }}" class="detail-image">
        @endif
        @if($project->summary)<p class="lead">{{ $project->summary }}</p>@endif
        <div class="prose">{!! $project->description !!}</div>

        @if($project->partners->isNotEmpty())
        <div class="detail-partners">
            <h3>Collaborating partners</h3>
            <div class="partner-strip">
                @foreach($project->partners as $partner)
                <div class="partner-chip">
                    @if($partner->logo)
                        <img src="{{ Storage::url($partner->logo) }}" alt="{{ $partner->name }}">
                    @else
                        <span>{{ collect(explode(' ', $partner->name))->map(fn($w) => strtoupper(substr($w, 0, 1)))->take(2)->join('') }}</span>
                    @endif
                    <small>{{ $partner->name }}@if($partner->pivot->role) — {{ $partner->pivot->role }}@endif</small>
                </div>
                @endforeach
            </div>
        </div>
        @endif

        @if($related->isNotEmpty())
        <div class="related">
            <h3>Related projects</h3>
            <ul>
                @foreach($related as $rel)
                <li><a href="{{ route('projects.show', $rel) }}">{{ $rel->title }}</a></li>
                @endforeach
            </ul>
        </div>
        @endif

        <a href="{{ route('projects') }}" class="btn btn-text">← Back to all projects</a>
    </div>
</section>
@endsection
