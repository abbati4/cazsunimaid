@extends('layouts.app')

@section('title', 'Contact Us')

@section('content')
<section class="page-hero">
    <div class="container">
        <h1>Contact Us</h1>
        <p>Reach the Centre for enquiries, partnerships, admissions and media.</p>
    </div>
</section>

<section class="section">
    <div class="container contact-grid">
        <div>
            <h2>Get in touch</h2>
            <ul class="contact-detail-list">
                <li>
                    <strong>Address</strong>
                    <span>{{ \App\Models\Setting::get('address', 'Centre for Arid Zone Studies, University of Maiduguri, P.M.B. 1069, Maiduguri, Borno State, Nigeria') }}</span>
                </li>
                <li>
                    <strong>Email</strong>
                    <a href="mailto:{{ \App\Models\Setting::get('contact_email', 'cazs@unimaid.edu.ng') }}">{{ \App\Models\Setting::get('contact_email', 'cazs@unimaid.edu.ng') }}</a>
                </li>
                <li>
                    <strong>Phone</strong>
                    <span>{{ \App\Models\Setting::get('contact_phone', '+234 (0) 800 000 0000') }}</span>
                </li>
                <li>
                    <strong>Office hours</strong>
                    <span>{{ \App\Models\Setting::get('office_hours', 'Monday – Friday, 8:00am – 4:00pm') }}</span>
                </li>
            </ul>
        </div>
        <div class="contact-form-wrap">
            <h2>Send a message</h2>
            @if(session('success'))
                <div class="alert-success">{{ session('success') }}</div>
            @endif
            @if($errors->any())
                <div class="alert-error">
                    <ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
                </div>
            @endif
            <form method="POST" action="{{ route('contact.submit') }}" class="contact-form">
                @csrf
                <div class="form-row">
                    <label>Your name *
                        <input type="text" name="name" value="{{ old('name') }}" required>
                    </label>
                    <label>Your email *
                        <input type="email" name="email" value="{{ old('email') }}" required>
                    </label>
                </div>
                <label>Subject
                    <input type="text" name="subject" value="{{ old('subject') }}">
                </label>
                <label>Message *
                    <textarea name="message" rows="6" required>{{ old('message') }}</textarea>
                </label>
                <button type="submit" class="btn btn-primary">Send Message</button>
            </form>
        </div>
    </div>
</section>
@endsection
