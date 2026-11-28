@extends('layouts.app')

@section('title', 'Glazehook Donuts')
@section('meta_description', 'Yeast rings, filled specialties, and office catering boxes for Chicago — fry schedules and tray counts that keep mornings on time.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Glazehook<br>Donuts</h1>
        <p>Yeast rings, filled specialties, and office catering boxes for Chicago — fry schedules and tray counts that keep mornings on time.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Order a catering box</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">See donut services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Glazehook provides retail donuts, catering boxes, wholesale trays, custom glaze runs, pop-up fry days, and office standing orders across Chicago.</p>
        <div class="grid-3">
            @foreach([
                ['retail-counter','Retail Counter','Daily glaze boards.','https://images.unsplash.com/photo-1558618666-fcd25c85cd64?auto=format&fit=crop&w=1600&q=80'],
                ['catering-boxes','Catering Boxes','Assorted dozens for offices.','https://images.unsplash.com/photo-1626094309830-abbb0c99bc17?auto=format&fit=crop&w=1600&q=80'],
                ['wholesale-trays','Wholesale Trays','Morning trays for cafes.','https://images.unsplash.com/photo-1614707267537-b85aaf00c2b1?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Chicago grabs Glazehook</h2>
        <p class="lede">Bakers who publish fry windows and allergen notes — so offices and cafes know what lands on the tray.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Morning fry windows</h3>
                <p>Yeast and cake runs posted so pickup times stay honest.</p>
            </div>
            <div class="panel">
                <h3>Catering clarity</h3>
                <p>Box counts, glaze mixes, and delivery slots live on one job.</p>
            </div>
            <div class="panel">
                <h3>ERP-run kitchen</h3>
                <p>Flour, glaze, and tray stock stay visible for production day.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Glazehook ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>36</strong> Active trays</div>
                    <div class="metric"><strong>$52k</strong> Pipeline</div>
                    <div class="metric"><strong>18</strong> Catering jobs</div>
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
