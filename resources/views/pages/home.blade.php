@extends('layouts.app')

@section('title', 'Casavera Montessori')
@section('meta_description', 'Boulder Montessori with quiet observations, prepared environments, and semester tuition on one ERP - guides and the office stop duplicating pupil notes.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Casavera<br>Montessori</h1>
        <p>Boulder Montessori with quiet observations, prepared environments, and semester tuition on one ERP - guides and the office stop duplicating pupil notes.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Schedule a classroom observation</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">View Montessori programs</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Casavera offers classroom observations, Montessori enrollment, primary and elementary planes, parent education nights, and summer sessions across Boulder County.</p>
        <div class="grid-3">
            @foreach([
                ['classroom-observation','Classroom Observation','Quiet morning visits with guides.','https://images.unsplash.com/photo-1588072432836-e10032774350?auto=format&fit=crop&w=1600&q=80'],
                ['montessori-enrollment','Montessori Enrollment','Plane placement and semester fees.','https://images.unsplash.com/photo-1503454537195-1c649d5752e5?auto=format&fit=crop&w=1600&q=80'],
                ['primary-classroom','Primary Classroom','Prepared environments ages 3-6.','https://images.unsplash.com/photo-1577896854776-1c14d1b15f0b?auto=format&fit=crop&w=1600&q=80'],
            ] as [$slug,$title,$blurb,$img])
                <a class="service-tile" href="{{ route('services.show', $slug) }}">
                    <img src="{{ $img }}" alt="{{ $title }}">
                    <div class="pad">
                        <h3>{{ $title }}</h3>
                        <p>{{ $blurb }}</p>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Why Boulder County families choose Casavera</h2>
        <p class="lede">A Montessori campus that connects observations, work cycles, and billing on one learner record.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Observation before enrollment</h3>
                <p>Families see real work cycles before committing to a plane.</p>
            </div>
            <div class="panel">
                <h3>Guides with presentation logs</h3>
                <p>Material mastery notes stay on the pupil profile for conferences.</p>
            </div>
            <div class="panel">
                <h3>Semester fees parents audit</h3>
                <p>Tuition, materials, and summer sessions itemize on ERP statements.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Casavera ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>156</strong> Enrolled pupils</div>
                    <div class="metric"><strong>$312k</strong> Tuition pipeline</div>
                    <div class="metric"><strong>11</strong> Primary seats open</div>
                </div>
                <div class="bars">
                    <span style="height:45%"></span><span style="height:70%"></span><span style="height:55%"></span>
                    <span style="height:85%"></span><span style="height:60%"></span><span style="height:92%"></span>
                    <span style="height:68%"></span>
                </div>
            </div>
            <div>
                <h3 style="font-family:var(--font-display);margin-top:0">Live modules</h3>
                <ul style="line-height:1.9;padding-left:1.1rem;color:rgba(255,255,255,.86)">
                    <li>Customers & jobs</li>
                    <li>Inventory / products</li>
                    <li>Invoices & payments</li>
                    <li>Appointments</li>
                    <li>AI Studio & chatbot logs</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>From the journal</h2>
        <p class="lede">Practical notes for customers and crews.</p>
        <div class="grid-3">
            @foreach($posts as $post)
                <a class="panel" href="{{ route('blog.show', $post->slug) }}">
                    <h3>{{ $post->title }}</h3>
                    <p>{{ $post->excerpt }}</p>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endsection
