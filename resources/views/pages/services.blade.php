@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Onlinehighcrest offers Online Enrollment Skills Diagnostic, Live Session Math Coaching, Async Literacy Review Block, Central Ave Study Studio, Remote Learner Cohort, and Counselor Progress Review across Phoenix, Scottsdale, Tempe, Mesa and Greater Maricopa.</p>
        <div class="grid-3">
            @foreach([
                ['online-enrollment-skills-diagnostic','Online Enrollment Skills Diagnostic','https://images.unsplash.com/photo-1451187583697-71c0209495ee?auto=format&fit=crop&w=1600&q=80'],
                ['live-session-math-coaching','Live Session Math Coaching','https://images.unsplash.com/photo-1523240795612-9a054b0db644?auto=format&fit=crop&w=1600&q=80'],
                ['async-literacy-review-block','Async Literacy Review Block','https://images.unsplash.com/photo-1509062522246-3755977927d7?auto=format&fit=crop&w=1600&q=80'],
                ['central-ave-study-studio','Central Ave Study Studio','https://images.unsplash.com/photo-1582719478250-29e1fe6b5f33?auto=format&fit=crop&w=1600&q=80'],
                ['remote-learner-cohort','Remote Learner Cohort','https://images.unsplash.com/photo-1532619576448-2c9c4443d03c?auto=format&fit=crop&w=1600&q=80'],
                ['counselor-progress-review','Counselor Progress Review','https://images.unsplash.com/photo-1629909613654-28e377c37b09?auto=format&fit=crop&w=1600&q=80'],
            ] as [$slug,$title,$img])
                <a class="service-tile" href="{{ route('services.show', $slug) }}">
                    <img src="{{ $img }}" alt="{{ $title }}">
                    <div class="pad"><h3>{{ $title }}</h3></div>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endsection
