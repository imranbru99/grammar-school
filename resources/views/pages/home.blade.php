@extends('layouts.app')

@section('title', 'Ashcroft Grammar')
@section('meta_description', 'Hartford selective grammar with entrance assessments, Latin and modern languages, house teams, and registrar desks on one ERP — so pastoral notes, fee invoices, and club signups stop living in separate ledgers.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Ashcroft<br>Grammar</h1>
        <p>Hartford selective grammar with entrance assessments, Latin and modern languages, house teams, and registrar desks on one ERP — so pastoral notes, fee invoices, and club signups stop living in separate ledgers.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Book an entrance briefing</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">Explore grammar programs</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Ashcroft offers entrance briefings, classics and language blocks, entrance assessments, house pastoral desks, extracurricular clubs, and founders-day events across the Capitol Region.</p>
        <div class="grid-3">
            @foreach([
                ['entrance-briefing','Entrance Briefing','Tour with assessment checklist.','https://images.unsplash.com/photo-1523050854058-704cddac0c0e?auto=format&fit=crop&w=1600&q=80'],
                ['classics-languages','Classics & Languages','Latin and modern language blocks.','https://images.unsplash.com/photo-1509062522246-3755977927d7?auto=format&fit=crop&w=1600&q=80'],
                ['house-pastoral','House Pastoral Care','Tutor meetings and merit logs.','https://images.unsplash.com/photo-1427504497887-31862cef1f4a?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Capitol Region families choose Ashcroft</h2>
        <p class="lede">A grammar campus that treats entrance assessments, classics study, house pastoral care, and extracurricular clubs as one learner record — not five paper folders.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Entrance paths with clear milestones</h3>
                <p>Assessment briefings and waiting-list updates post on the family portal before offer letters.</p>
            </div>
            <div class="panel">
                <h3>Classics with accountable pacing</h3>
                <p>Language and humanities blocks log tutor notes guardians see before term reports.</p>
            </div>
            <div class="panel">
                <h3>Houses that share pastoral context</h3>
                <p>House tutors and registrars reference the same attendance and conduct timeline.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Ashcroft ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>612</strong> Enrolled learners</div>
                    <div class="metric"><strong>$890k</strong> Fee pipeline</div>
                    <div class="metric"><strong>22</strong> Assessment slots open</div>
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
