@extends('layouts.frontend')
@section('title', 'Publications')
@section('hero_title', 'Publications')
@section('hero_text', 'Plans, audits, profiles and research reports prepared for our clients.')
@section('content')
<section class="py-5"><div class="container">
<p class="section-intro">ACIN's reports and plans are prepared for our clients — municipalities, government agencies and development partners. Copies of specific reports can be requested from our office, subject to client consent.</p>
<div class="row g-4">
@foreach($publications as $publication)
<div class="col-lg-6"><div class="card h-100 p-4 info-card">
<h3>{{ $publication->title }}</h3>
@if($publication->category)<p class="mb-1"><span class="badge bg-secondary">{{ $publication->category->name }}</span></p>@endif
<p>{{ $publication->description }}</p>
@if($publication->pdf_path)
<a href="{{ asset('storage/'.$publication->pdf_path) }}" target="_blank" rel="noopener"><i class="fas fa-file-pdf me-1"></i>Download PDF</a>
@endif
</div></div>
@endforeach
</div>
<div class="text-center mt-5">
<p>Looking for a particular report or plan?</p>
<a href="{{ route('contact') }}" class="btn btn-navy btn-lg">Request a Publication</a>
</div>
</div></section>
@endsection
