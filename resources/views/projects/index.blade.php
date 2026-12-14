@extends('layouts.app')

@section('title', 'Projects')

@section('content')
<section class="page-hero">
    <div class="container">
        <h1>Research Projects</h1>
        <p>Current and completed research programmes of the Centre, spanning desertification control, dryland agriculture, water resources, climate adaptation and livelihoods.</p>
    </div>
</section>

<section class="section">
    <div class="container">
        @if($projects->isEmpty())
            <div class="empty-state">
                <h3>Projects coming soon</h3>
                <p>Details of the Centre's research projects will be published here.</p>
            </div>
        @else
        <div class="card-grid">
            @foreach($projects as $project)
            <a href="{{ route('projects.show', $project) }}" class="project-card">
                <div class="project-image">
                    @if($project->featured_image)
                        <img src="{{ Storage::url($project->featured_image) }}" alt="{{ $project->title }}">
                    @else
                        <div class="image-placeholder"><span>CAZS</span></div>
                    @endif
                    <span class="project-status status-{{ $project->status }}">{{ ucfirst($project->status) }}</span>
                </div>
                <div class="project-body">
                    @if($project->theme)<span class="project-theme">{{ $project->theme }}</span>@endif
                    <h3>{{ $project->title }}</h3>
                    <p>{{ Str::limit($project->summary, 120) }}</p>
                </div>
            </a>
            @endforeach
        </div>
        <div class="pagination-wrap">{{ $projects->links() }}</div>
        @endif
    </div>
</section>
@endsection
