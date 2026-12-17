@extends('layouts.frontend')
@section('title', 'Home')
@section('content')
<section class="py-4">
<div class="container">
<div class="row align-items-center g-4">
<div class="col-lg-6">
<span class="badge rounded-pill mb-3 hero-badge">STUDY, RESEARCH &amp; DEVELOPMENT CONSULTANCY</span>
<h1 class="hero-title">Building Evidence.<br><span>Strengthening Accountability.</span><br>Creating Impact.</h1>
<p class="hero-lead">Accountability Initiative Pvt. Ltd. provides professional research, consultancy and development solutions that support informed decision-making and sustainable development.</p>
<div class="d-flex gap-3 mt-4 flex-wrap">
<a href="{{ route('services') }}" class="btn btn-navy btn-lg">Explore Our Services <i class="fas fa-arrow-right ms-2"></i></a>
<a href="{{ route('contact') }}" class="btn btn-outline-navy btn-lg">Discuss Your Project</a>
</div>
</div>
<div class="col-lg-6">
<img src="{{ asset('images/homepage.jpg') }}" class="img-fluid hero-img" alt="ACIN consultancy work in Nepal">
<div class="card border mt-3 p-4 shadow-sm">
<div class="row text-center">
@forelse($stats as $stat)
<div class="col-4"><div class="stat-big">{{ $stat->value }}</div><div class="stat-label">{{ $stat->label }}</div></div>
@empty
<div class="col-4"><div class="stat-big">50+</div><div class="stat-label">Projects</div></div>
<div class="col-4"><div class="stat-big">15+</div><div class="stat-label">Sectors</div></div>
<div class="col-4"><div class="stat-big">100+</div><div class="stat-label">Publications</div></div>
@endforelse
</div>
</div>
</div>
</div>
</div>
</section>
<section class="py-5 section-grey">
<div class="container">
<h2 class="text-center section-title">Our Services</h2>
<p class="text-center section-intro">Comprehensive research, consultancy and development solutions to support informed decision-making and sustainable development.</p>
<div class="row g-4">
@foreach($services as $service)
<div class="col-lg-3 col-md-6"><div class="card h-100 p-4 info-card">
<div class="card-icon"><i class="fas {{ $service->icon ?: 'fa-briefcase' }}"></i></div>
<h3>{{ $service->name }}</h3><p>{{ $service->description }}</p>
</div></div>
@endforeach
</div>
<div class="text-center mt-4"><a href="{{ route('services') }}" class="btn btn-navy">See all services</a></div>
</div>
</section>
<section class="py-5">
<div class="container">
<div class="row g-4 align-items-center">
<div class="col-lg-6">
<h2 class="section-title">About ACIN</h2>
<p>Accountability Initiative Private Limited (ACIN), established in 2012, is a multi-disciplinary consulting firm. Since its inception, the firm has provided consulting services in social accountability, quality research, participatory planning of local governments, and organizational development of governmental and non-state agencies.</p>
<p>Our work builds links among citizens, development partners and government agencies to strengthen development outcomes across Nepal.</p>
<a href="{{ route('about') }}" class="btn btn-outline-navy">More about us</a>
</div>
<div class="col-lg-6">
<div class="card p-4 h-100">
<h3 class="section-title">Where we work</h3>
<ul class="check-list">
<li>Local governments — municipalities and rural municipalities across Nepal</li>
<li>Federal and provincial government agencies</li>
<li>Development partners, NGOs and private sector organizations</li>
<li>Communities, through public hearings, social audits and participatory planning</li>
</ul>
<a href="{{ route('projects') }}">See our assignments <i class="fas fa-arrow-right ms-1"></i></a>
</div>
</div>
</div>
</div>
</section>
<section class="py-5 section-grey">
<div class="container text-center">
<h2 class="section-title">Planning a study, plan or audit?</h2>
<p class="section-intro">Tell us about your assignment and our team will respond with the next steps.</p>
<a href="{{ route('contact') }}" class="btn btn-navy btn-lg">Get in Touch</a>
</div>
</section>
@endsection
