@extends('layouts.app')

@section('title', 'About Riverbend Paddle Co.')
@section('meta_description', 'Riverbend Paddle Co. rents kayaks and canoes on the French Broad River — solo, tandem, shuttles, and sunset paddles near Asheville, NC.')

@section('content')
<section class="section">
    <div class="wrap grid-2">
        <div>
            <h2>Built for the French Broad</h2>
            <p class="lede">Riverbend started with six plastic kayaks and a borrowed van. Today we run a Filament ERP outfitter so boat inventory, shuttle seats, and invoices stay aligned through fall color weekends.</p>
            <p>We rent, brief, and shuttle paddlers who want scenic miles without owning gear — couples, families, and corporate groups included.</p>
            <a class="btn btn-dark" href="{{ route('contact') }}" style="margin-top:1rem">Reserve a paddle</a>
        </div>
        <div>
            <img src="https://images.unsplash.com/photo-1472745942893-4b9f73092574?auto=format&fit=crop&w=1400&q=80" alt="Riverbend Paddle Co." style="width:100%;height:100%;min-height:320px;object-fit:cover;">
        </div>
    </div>
</section>
<section class="section" style="padding-top:0">
    <div class="wrap grid-3">
        <div class="panel"><h3>Service area</h3><p>Asheville, Weaverville, Woodfin, and French Broad put-ins across Western NC.</p></div>
        <div class="panel"><h3>Fleet model</h3><p>Solo and tandem kayaks, canoes, PFDs, and scheduled shuttle vans.</p></div>
        <div class="panel"><h3>Ops stack</h3><p>Filament ERP for customers, rentals, inventory, invoices, appointments, and AI assist.</p></div>
    </div>
</section>
@endsection