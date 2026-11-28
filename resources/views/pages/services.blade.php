@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Glazehook provides retail donuts, catering boxes, wholesale trays, custom glaze runs, pop-up fry days, and office standing orders across Chicago.</p>
        <div class="grid-3">
            @foreach([
                ['retail-counter','Retail Counter','https://images.unsplash.com/photo-1558618666-fcd25c85cd64?auto=format&fit=crop&w=1600&q=80'],
                ['catering-boxes','Catering Boxes','https://images.unsplash.com/photo-1626094309830-abbb0c99bc17?auto=format&fit=crop&w=1600&q=80'],
                ['wholesale-trays','Wholesale Trays','https://images.unsplash.com/photo-1614707267537-b85aaf00c2b1?auto=format&fit=crop&w=1600&q=80'],
                ['custom-glaze','Custom Glaze Runs','https://images.unsplash.com/photo-1499636136210-6f4ee915583e?auto=format&fit=crop&w=1600&q=80'],
                ['pop-up-fry','Pop-Up Fry Days','https://images.unsplash.com/photo-1576618148400-f54bed99fcfd?auto=format&fit=crop&w=1600&q=80'],
                ['standing-order','Office Standing Orders','https://images.unsplash.com/photo-1606313564200-e75d5e30476c?auto=format&fit=crop&w=1600&q=80'],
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
