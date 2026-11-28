@extends('layouts.app')

@section('title', 'Riverbend Paddle Co.')
@section('meta_description', 'Riverbend Paddle Co. rents kayaks and canoes on the French Broad River — solo, tandem, shuttles, and sunset paddles near Asheville, NC.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Riverbend<br>Paddle Co.</h1>
        <p>French Broad kayaks and canoes with shuttle logistics, calm-water briefings, and sunset floats for Asheville weekenders.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Reserve a paddle</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">View services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Paddle services</h2>
        <p class="lede">Purpose-built French Broad experiences for solo miles, family canoes, shuttles, and golden-hour floats near Asheville.</p>
        <div class="grid-3">
            @foreach([
                ['solo-kayak-rental','Solo Kayak','Quiet French Broad miles on a stable hull.','https://images.unsplash.com/photo-1544551763-6461baad7495?auto=format&fit=crop&w=1200&q=80'],
                ['canoe-rental','Canoe Rental','Open boats for families and gear-friendly days.','https://images.unsplash.com/photo-1501785888041-af3ef285b470?auto=format&fit=crop&w=1200&q=80'],
                ['river-shuttle','River Shuttle','Put-in to take-out without the two-car shuffle.','https://images.unsplash.com/photo-1469854523086-cc02fe5d8800?auto=format&fit=crop&w=1200&q=80'],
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
        <h2>Why Riverbend</h2>
        <p class="lede">Mountain-river outfitters who match craft to skill, watch USGS levels, and keep shuttle vans on time.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Shuttle-included routes</h3>
                <p>Put-in and take-out are staged so you paddle the river — not circle for parking.</p>
            </div>
            <div class="panel">
                <h3>Craft for every crew</h3>
                <p>Solo kayaks, tandems, and canoes sized for couples, kids-capable groups, and quiet solo miles.</p>
            </div>
            <div class="panel">
                <h3>ERP-run outfitter ops</h3>
                <p>Boats, shuttles, invoices, and AI assist live in one stack through leaf-season peaks.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Riverbend ERP used to schedule shuttles, track kayaks, and close rental invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>36</strong> Boats ready</div>
                    <div class="metric"><strong>$28k</strong> Week pipeline</div>
                    <div class="metric"><strong>7</strong> Shuttles today</div>
                </div>
                <div class="bars">
                    <span style="height:45%"></span><span style="height:70%"></span><span style="height:55%"></span>
                    <span style="height:85%"></span><span style="height:60%"></span><span style="height:92%"></span>
                    <span style="height:68%"></span>
                </div>
            </div>
            <div>
                <h3 style="font-family:var(--font-display);margin-top:0;font-weight:800">Live modules</h3>
                <ul style="line-height:1.9;padding-left:1.1rem;color:rgba(255,255,255,.86)">
                    <li>Rentals & shuttle scheduling</li>
                    <li>Boat / gear inventory</li>
                    <li>Invoices & payments</li>
                    <li>AI content + troubleshooting</li>
                </ul>
                <a class="btn btn-primary" style="margin-top:1rem" href="/admin">Open admin ERP</a>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>From the riverbank</h2>
        <p class="lede">Guides for Asheville paddlers on river levels, packing lists, and choosing kayak vs canoe.</p>
        <div class="grid-3">
            @forelse($posts as $post)
                <a class="panel" href="{{ route('blog.show', $post->slug) }}">
                    <h3>{{ $post->title }}</h3>
                    <p>{{ $post->excerpt }}</p>
                </a>
            @empty
                <div class="panel"><p>Blog posts will appear after seeding.</p></div>
            @endforelse
        </div>
    </div>
</section>
@endsection