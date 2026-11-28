@extends('layouts.app')

@section('title', 'Covepath Insurance Academy')
@section('meta_description', 'Ohio pre-licensing cohorts, practice exams, and CE renewals on one stack — candidates get clear study plans, staff get clean ERP enrollments.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Covepath<br>Insurance Academy</h1>
        <p>Ohio pre-licensing cohorts, practice exams, and CE renewals on one stack — candidates get clear study plans, staff get clean ERP enrollments.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Enroll in a cohort</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">View licensing programs</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Covepath delivers life & health pre-licensing, P&C pre-licensing, exam bootcamps, CE renewals, agency onboarding workshops, and virtual study labs across Central Ohio.</p>
        <div class="grid-3">
            @foreach([
                ['life-health-pre-licensing','Life & Health Pre-Licensing','State-hour coursework with practice quizzes.','https://images.unsplash.com/photo-1450101499163-c8848c66ca85?auto=format&fit=crop&w=1600&q=80'],
                ['exam-bootcamp','Exam Bootcamp','Timed drills before test day.','https://images.unsplash.com/photo-1434030216411-0b793f4b4173?auto=format&fit=crop&w=1600&q=80'],
                ['continuing-education','Continuing Education','Credit pathways that renew on time.','https://images.unsplash.com/photo-1523240795612-9a054b0db644?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why candidates choose Covepath</h2>
        <p class="lede">Licensing school that maps study hours to exam windows — not a binder of outdated slides.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Exam-day drills</h3>
                <p>Timed practice sets mirror the state exam pace so surprises shrink before test day.</p>
            </div>
            <div class="panel">
                <h3>Cohort clarity</h3>
                <p>Seat counts, materials, and invoices stay on one enrollment job.</p>
            </div>
            <div class="panel">
                <h3>CE that renews</h3>
                <p>Continuing education pathways track credits before licenses lapse.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Covepath ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>42</strong> Open enrollments</div>
                    <div class="metric"><strong>$96k</strong> Pipeline</div>
                    <div class="metric"><strong>310</strong> Study kits</div>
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
