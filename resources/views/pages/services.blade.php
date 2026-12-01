@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Atomvale offers STEM admissions, laboratory degree programs, field research intake, student support desks, campus housing and registrar workflows, and continuing science education pathways across Boulder, Longmont, Lafayette, Broomfield & Front Range.</p>
        <div class="grid-3">
            @foreach([
                ['stem-admissions','STEM Admissions','https://images.unsplash.com/photo-1532094349784-9f70fa81e398?auto=format&fit=crop&w=1600&q=80'],
                ['laboratory-programs','Laboratory Degree Programs','https://images.unsplash.com/photo-1507417901619-d7a065a39624?auto=format&fit=crop&w=1600&q=80'],
                ['field-research','Field Research Intake','https://images.unsplash.com/photo-1507417901619-d7a065a39624?auto=format&fit=crop&w=1600&q=80'],
                ['student-support','Student Support Desk','https://images.unsplash.com/photo-1532186647961-855e7280c79f?auto=format&fit=crop&w=1600&q=80'],
                ['campus-housing-registrar','Campus Housing & Registrar','https://images.unsplash.com/photo-1576086213048-3a9e9bd8d881?auto=format&fit=crop&w=1600&q=80'],
                ['continuing-science','Continuing Science Education','https://images.unsplash.com/photo-1582719471381-6f2b77c16732?auto=format&fit=crop&w=1600&q=80'],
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
