@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Casavera offers classroom observations, Montessori enrollment, primary and elementary planes, parent education nights, and summer sessions across Boulder County.</p>
        <div class="grid-3">
            @foreach([
                ['classroom-observation','Classroom Observation','https://images.unsplash.com/photo-1588072432836-e10032774350?auto=format&fit=crop&w=1600&q=80'],
                ['montessori-enrollment','Montessori Enrollment','https://images.unsplash.com/photo-1503454537195-1c649d5752e5?auto=format&fit=crop&w=1600&q=80'],
                ['primary-classroom','Primary Classroom','https://images.unsplash.com/photo-1577896854776-1c14d1b15f0b?auto=format&fit=crop&w=1600&q=80'],
                ['elementary-plane','Elementary Plane','https://images.unsplash.com/photo-1497633762265-9d179a990aa6?auto=format&fit=crop&w=1600&q=80'],
                ['parent-education','Parent Education Night','https://images.unsplash.com/photo-1544716278-ca5e3f4abd8c?auto=format&fit=crop&w=1600&q=80'],
                ['summer-session','Summer Montessori Session','https://images.unsplash.com/photo-1509062522246-3755977927d7?auto=format&fit=crop&w=1600&q=80'],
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
