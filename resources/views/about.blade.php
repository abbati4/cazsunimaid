@extends('layouts.app')

@section('title', 'About the Centre')

@section('content')
<section class="page-hero">
    <div class="container">
        <h1>About the Centre</h1>
        <p>Our mandate, vision and the people behind the Centre for Arid Zone Studies.</p>
    </div>
</section>

<section class="section">
    <div class="container narrow">
        <span class="section-kicker">Our Story</span>
        <h2>History & mandate</h2>
        <div class="prose">{!! \App\Models\Setting::get('about_history', '<p>The Centre for Arid Zone Studies (CAZS) was established at the University of Maiduguri as a TETFund Centre of Excellence, in recognition of the University\'s long-standing leadership in research on the arid and semi-arid environments of north-eastern Nigeria and the Lake Chad Basin.</p><p>Maiduguri\'s location in the Sahel — one of the most climate-vulnerable regions in the world — makes the Centre uniquely placed to study desertification, drought, water scarcity and the livelihood systems of dryland communities, and to develop solutions that work in practice.</p><p>The Centre\'s mandate covers research, postgraduate training, policy engagement and community outreach across the arid zone states of Nigeria and the wider West African Sahel.</p>') !!}</div>
    </div>
</section>

<section class="section section-tinted">
    <div class="container narrow">
        <div class="mv-grid">
            <div class="mv-card">
                <h3>Our Vision</h3>
                <div class="prose">{!! \App\Models\Setting::get('vision', '<p>To be Africa\'s leading centre of excellence in arid zone research, training and innovation — driving sustainable development and environmental resilience in the drylands.</p>') !!}</div>
            </div>
            <div class="mv-card">
                <h3>Our Mission</h3>
                <div class="prose">{!! \App\Models\Setting::get('mission', '<p>To generate and apply knowledge that addresses the environmental, agricultural and socio-economic challenges of the arid and semi-arid zones, through interdisciplinary research, capacity building and strategic partnerships.</p>') !!}</div>
            </div>
        </div>
        <div class="objectives">
            <h3>Our Objectives</h3>
            <ul class="objective-list">
                <li>Conduct cutting-edge interdisciplinary research on desertification, dryland agriculture, water resources, climate change and livelihoods.</li>
                <li>Train postgraduate students and build the capacity of researchers, extension workers and community institutions.</li>
                <li>Develop and disseminate technologies and practices adapted to arid zone conditions.</li>
                <li>Foster collaboration with universities, research institutes, government agencies, NGOs and international partners.</li>
                <li>Inform policy at local, national and regional levels with evidence from research.</li>
                <li>Support communities in adopting climate-resilient and sustainable livelihood practices.</li>
            </ul>
        </div>
    </div>
</section>

<section class="section" id="director">
    <div class="container">
        <span class="section-kicker">Leadership</span>
        <h2>Message from the Director</h2>
        <div class="director-feature">
            <div class="director-photo-lg">
                @if($director && $director->photo)
                    <img src="{{ Storage::url($director->photo) }}" alt="{{ $director->name }}">
                @else
                    <span class="photo-placeholder">{{ $director ? collect(explode(' ', preg_replace('/^(Professor|Prof\.?|Dr\.?)\s+/i', '', $director->name)))->map(fn($w) => strtoupper(substr($w, 0, 1)))->take(2)->join('') : 'SA' }}</span>
                @endif
            </div>
            <div>
                <div class="prose">{!! \App\Models\Setting::get('director_message', '<p>Welcome to the Centre for Arid Zone Studies. The drylands of Nigeria and the Lake Chad Basin face some of the most pressing environmental and development challenges of our time — advancing desertification, shrinking water resources and the growing impacts of climate change on millions of livelihoods.</p><p>At CAZS, we believe these challenges can be met with rigorous science, strong partnerships and deep engagement with the communities who live in these landscapes. Our researchers work alongside government agencies, NGOs, international organizations and local institutions to turn knowledge into action.</p><p>I invite you to explore our work, and to join us — as a student, a researcher, a partner or a friend of the Centre — in building a resilient future for the arid zones.</p>') !!}</div>
                <div class="director-sign">
                    <strong>{{ $director->name ?? 'Professor S.B. Adamu' }}</strong>
                    <span>Director, Centre for Arid Zone Studies</span>
                </div>
            </div>
        </div>
    </div>
</section>

@if($team->where('is_director', false)->isNotEmpty())
<section class="section section-tinted">
    <div class="container">
        <span class="section-kicker">People</span>
        <h2>Our team</h2>
        <div class="team-grid">
            @foreach($team->where('is_director', false) as $member)
            <div class="team-card">
                <div class="team-photo">
                    @if($member->photo)
                        <img src="{{ Storage::url($member->photo) }}" alt="{{ $member->name }}">
                    @else
                        <span class="photo-placeholder">{{ collect(explode(' ', $member->name))->map(fn($w) => strtoupper(substr($w, 0, 1)))->take(2)->join('') }}</span>
                    @endif
                </div>
                <strong>{{ $member->name }}</strong>
                <span class="team-position">{{ $member->position }}</span>
                @if($member->email)<a href="mailto:{{ $member->email }}">{{ $member->email }}</a>@endif
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif
@endsection
