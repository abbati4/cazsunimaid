@extends('layouts.app')

@section('title', 'Partnerships & Collaboration')

@section('content')
<section class="page-hero">
    <div class="container">
        <h1>Partnerships & Collaboration</h1>
        <p>The Centre works with NGOs, government agencies, international organizations, universities and the private sector to deliver impact across the arid zones.</p>
    </div>
</section>

@php
$typeLabels = [
    'ngo' => 'NGOs & Non-profit Organizations',
    'government' => 'Government Agencies',
    'international' => 'International Organizations',
    'academic' => 'Academic & Research Institutions',
    'private' => 'Private Sector',
];
@endphp

@forelse($partners as $type => $group)
<section class="section {{ $loop->even ? 'section-tinted' : '' }}">
    <div class="container">
        <h2>{{ $typeLabels[$type] ?? ucfirst($type) }}</h2>
        <div class="partner-grid">
            @foreach($group as $partner)
            <div class="partner-card">
                <div class="partner-logo">
                    @if($partner->logo)
                        <img src="{{ Storage::url($partner->logo) }}" alt="{{ $partner->name }}">
                    @else
                        <span class="photo-placeholder">{{ collect(explode(' ', $partner->name))->map(fn($w) => strtoupper(substr($w, 0, 1)))->take(2)->join('') }}</span>
                    @endif
                </div>
                <h3>{{ $partner->name }}</h3>
                @if($partner->country)<span class="partner-country">{{ $partner->country }}</span>@endif
                @if($partner->description)<div class="prose prose-sm">{!! Str::limit(strip_tags($partner->description), 200) !!}</div>@endif
                @if($partner->website)<a href="{{ $partner->website }}" target="_blank" rel="noopener" class="partner-link">Visit website ↗</a>@endif
            </div>
            @endforeach
        </div>
    </div>
</section>
@empty
<section class="section">
    <div class="container empty-state">
        <h3>Partnerships coming soon</h3>
        <p>Information about the Centre's partners and collaborations will be published here.</p>
    </div>
</section>
@endforelse

<section class="cta-band">
    <div class="container cta-inner">
        <div>
            <h2>Become a partner</h2>
            <p>We are open to new research collaborations, joint projects, student exchanges and community programmes.</p>
        </div>
        <a href="{{ route('contact') }}" class="btn btn-light">Start a Conversation</a>
    </div>
</section>
@endsection
