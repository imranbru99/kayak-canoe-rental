@extends('layouts.app')
@section('title', 'Services — Riverbend Paddle Co.')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Solo kayaks, tandem kayaks, canoes, river shuttles, sunset paddles, and group outings on the French Broad.</p>
        <div class="grid-3">
            @foreach([
                ['solo-kayak-rental','Solo Kayak Rental','https://images.unsplash.com/photo-1544551763-6461baad7495?auto=format&fit=crop&w=1600&q=80'],
                ['tandem-kayak-rental','Tandem Kayak Rental','https://images.unsplash.com/photo-1472745942893-4b9f73092574?auto=format&fit=crop&w=1600&q=80'],
                ['canoe-rental','Canoe Rental','https://images.unsplash.com/photo-1501785888041-af3ef285b470?auto=format&fit=crop&w=1600&q=80'],
                ['river-shuttle','River Shuttle Service','https://images.unsplash.com/photo-1469854523086-cc02fe5d8800?auto=format&fit=crop&w=1600&q=80'],
                ['sunset-paddle','Sunset Paddle','https://images.unsplash.com/photo-1506905925346-21bda4d32df4?auto=format&fit=crop&w=1600&q=80'],
                ['group-outings','Group Outings','https://images.unsplash.com/photo-1523987355523-c7b5b0dd90a7?auto=format&fit=crop&w=1600&q=80'],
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