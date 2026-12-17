@extends('layouts.frontend')
@section('title', 'Our Team')
@section('hero_title', 'Our Team')
@section('hero_text', 'Professional experts and associates associated with ACIN since its inception.')
@section('content')
<section class="py-5"><div class="container">
<p class="section-intro">ACIN is equipped with professional experts and professional associates who have been associated with the firm since its inception, with long experience in their respective fields.</p>
<div class="row g-4">
@foreach($team as $member)
<div class="col-lg-4 col-md-6"><div class="card h-100 p-4 info-card text-center">
@if($member->photo)
<img src="{{ str_starts_with($member->photo, 'images/') ? asset($member->photo) : asset('storage/'.$member->photo) }}" alt="{{ $member->name }}" class="team-avatar" style="object-fit:cover;">
@else
@php
$parts = array_filter(explode(' ', str_replace('.', '', $member->name)), fn ($p) => !in_array($p, ['Dr','Mr','Ms','Mrs']));
$initials = collect($parts)->take(2)->map(fn ($p) => mb_substr($p, 0, 1))->implode('');
@endphp
<div class="team-avatar" aria-hidden="true">{{ strtoupper($initials) }}</div>
@endif
<h3>{{ $member->name }}</h3>
@if($member->position)<p class="fw-semibold">{{ $member->position }}</p>@endif
<p>{{ $member->bio }}</p>
</div></div>
@endforeach
</div>
</div></section>
@endsection
