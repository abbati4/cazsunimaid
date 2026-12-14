@extends('layouts.app')

@section('title', 'Home')

@section('content')
<section class="hero">
    <div class="container hero-inner">
        <div class="hero-text">
            <span class="hero-kicker">TETFund Centre of Excellence</span>
            <h1>Centre for Arid Zone Studies</h1>
            <p class="hero-sub">{{ \App\Models\Setting::get('tagline', 'Pioneering research, innovation and partnerships for sustainable livelihoods and environmental resilience across the arid and semi-arid zones of Nigeria and the Lake Chad Basin.') }}</p>
            <div class="hero-actions">
                <a href="{{ route('projects') }}" class="btn btn-primary">Explore Our Projects</a>
                <a href="{{ route('partners') }}" class="btn btn-outline">Partner With Us</a>
            </div>
        </div>
    </div>
</section>

<section class="stats-strip">
    <div class="container stats-grid">
        <div class="stat"><strong>{{ $stats['projects'] }}</strong><span>Research Projects</span></div>
        <div class="stat"><strong>{{ $stats['partners'] }}</strong><span>Partners & Collaborators</span></div>
        <div class="stat"><strong>{{ $stats['publications'] }}</strong><span>Publications</span></div>
        <div class="stat"><strong>{{ $stats['team'] }}</strong><span>Researchers & Staff</span></div>
    </div>
</section>

<section class="section">
    <div class="container split">
        <div>
            <span class="section-kicker">Who We Are</span>
            <h2>A centre of excellence for the drylands</h2>
            <div class="prose">{!! \App\Models\Setting::get('home_about', '<p>The Centre for Arid Zone Studies (CAZS) is a TETFund Centre of Excellence at the University of Maiduguri, dedicated to addressing the unique environmental, agricultural and socio-economic challenges of the arid and semi-arid zones. Situated in the heart of the Sahel, the Centre leads interdisciplinary research on desertification, dryland agriculture, water resources, climate change adaptation and sustainable livelihoods.</p><p>Working with government agencies, international organizations, NGOs and communities, CAZS translates research into practical solutions that improve the lives of millions across the Lake Chad Basin and beyond.</p>') !!}</div>
            <a href="{{ route('about') }}" class="btn btn-text">Learn more about the Centre →</a>
        </div>
        <div class="director-card">
            <div class="director-photo">
                @php $dir = \App\Models\TeamMember::where('is_director', true)->first(); @endphp
                @if($dir && $dir->photo)
                    <img src="{{ Storage::url($dir->photo) }}" alt="{{ $dir->name }}">
                @else
                    <span class="photo-placeholder">{{ $dir ? collect(explode(' ', preg_replace('/^(Professor|Prof\.?|Dr\.?)\s+/i', '', $dir->name)))->map(fn($w) => strtoupper(substr($w, 0, 1)))->take(2)->join('') : 'SA' }}</span>
                @endif
            </div>
            <div class="director-info">
                <strong>{{ $dir->name ?? 'Professor S.B. Adamu' }}</strong>
                <span>Director, Centre for Arid Zone Studies</span>
                <a href="{{ route('about') }}#director">Read the Director's message →</a>
            </div>
        </div>
    </div>
</section>

<section class="section section-tinted">
    <div class="container">
        <span class="section-kicker">Research Themes</span>
        <h2>Our focus areas</h2>
        <div class="theme-grid">
            @php
            $themes = [
                ['Desertification Control', 'Combating land degradation and advancing Great Green Wall initiatives through reforestation, sand dune stabilization and sustainable land management.', '🌳'],
                ['Dryland Agriculture', 'Developing drought-tolerant crops, efficient irrigation and farming systems adapted to low-rainfall environments.', '🌾'],
                ['Water Resources', 'Assessing and managing groundwater and surface water in the Lake Chad Basin for communities and agriculture.', '💧'],
                ['Climate Change Adaptation', 'Building resilience of dryland communities through early warning systems, climate-smart practices and policy research.', '🌍'],
                ['Renewable Energy', 'Harnessing solar and wind energy solutions for off-grid arid zone communities and institutions.', '☀️'],
                ['Livelihoods & Pastoralism', 'Supporting pastoralist and agro-pastoralist livelihoods, conflict mitigation and economic diversification.', '🐪'],
            ];
            @endphp
            @foreach($themes as [$title, $desc, $icon])
            <div class="theme-card">
                <span class="theme-icon">{{ $icon }}</span>
                <h3>{{ $title }}</h3>
                <p>{{ $desc }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>

@if($featuredProjects->isNotEmpty())
<section class="section">
    <div class="container">
        <div class="section-head">
            <div>
                <span class="section-kicker">Impact</span>
                <h2>Featured projects</h2>
            </div>
            <a href="{{ route('projects') }}" class="btn btn-text">View all projects →</a>
        </div>
        <div class="card-grid">
            @foreach($featuredProjects as $project)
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
    </div>
</section>
@endif

@if($partners->isNotEmpty())
<section class="section section-tinted">
    <div class="container">
        <div class="section-head">
            <div>
                <span class="section-kicker">Collaboration</span>
                <h2>Our partners</h2>
            </div>
            <a href="{{ route('partners') }}" class="btn btn-text">All partnerships →</a>
        </div>
        <div class="partner-strip">
            @foreach($partners as $partner)
            <div class="partner-chip" title="{{ $partner->name }}">
                @if($partner->logo)
                    <img src="{{ Storage::url($partner->logo) }}" alt="{{ $partner->name }}">
                @else
                    <span>{{ collect(explode(' ', $partner->name))->map(fn($w) => strtoupper(substr($w, 0, 1)))->take(2)->join('') }}</span>
                @endif
                <small>{{ $partner->name }}</small>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif

@if($posts->isNotEmpty())
<section class="section">
    <div class="container">
        <div class="section-head">
            <div>
                <span class="section-kicker">Updates</span>
                <h2>Latest news</h2>
            </div>
            <a href="{{ route('news') }}" class="btn btn-text">All news →</a>
        </div>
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
    </div>
</section>
@endif

<section class="cta-band">
    <div class="container cta-inner">
        <div>
            <h2>Partner with the Centre</h2>
            <p>We welcome collaboration with universities, research institutes, government agencies, NGOs and development partners working in the arid zones.</p>
        </div>
        <a href="{{ route('contact') }}" class="btn btn-light">Get in Touch</a>
    </div>
</section>
@endsection
