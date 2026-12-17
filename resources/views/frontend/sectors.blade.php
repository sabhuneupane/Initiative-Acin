@extends('layouts.frontend')
@section('title', 'Expertise')
@section('hero_title', 'Expertise')
@section('hero_text', "Thematic areas where ACIN's experts and associates work across Nepal.")
@section('content')
<section class="py-5"><div class="container">
<h2 class="section-title text-center">Areas of expertise</h2>
<p class="text-center section-intro">Our professional experts and associates bring long experience across these thematic areas, in Nepal's federal, provincial and local governments.</p>
<div class="row g-4">
@foreach($sectors as $sector)
<div class="col-lg-4 col-md-6"><div class="card h-100 p-4 info-card">
<div class="card-icon"><i class="fas {{ $sector->icon ?: 'fa-star' }}"></i></div>
<h3>{{ $sector->name }}</h3><p>{{ $sector->description }}</p>
</div></div>
@endforeach
</div>
</div></section>
@endsection
