@extends('layouts.frontend')
@section('title', 'Services')
@section('hero_title', 'Our Services')
@section('hero_text', 'Research, planning, accountability and capacity development services for government and development partners.')
@section('content')
<section class="py-5"><div class="container">
<h2 class="section-title text-center">What we do</h2>
<p class="text-center section-intro">ACIN delivers consultancy across research, planning, accountability and capacity development for government, development partners and civil society.</p>
<div class="row g-4">
@foreach($services as $service)
<div class="col-lg-3 col-md-6"><div class="card h-100 p-4 info-card">
<div class="card-icon"><i class="fas {{ $service->icon ?: 'fa-briefcase' }}"></i></div>
<h3>{{ $service->name }}</h3><p>{{ $service->description }}</p>
</div></div>
@endforeach
</div>
<div class="text-center mt-5">
<p>Need a service that is not listed here?</p>
<a href="{{ route('contact') }}" class="btn btn-navy btn-lg">Discuss Your Project</a>
</div>
</div></section>
@endsection
