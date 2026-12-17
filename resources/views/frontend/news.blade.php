@extends('layouts.frontend')
@section('title', 'News & Events')
@section('hero_title', 'News & Events')
@section('hero_text', 'Hearings, trainings, workshops and programme updates from ACIN.')
@section('content')
<section class="py-5"><div class="container">
@if($news->isEmpty() && $events->isEmpty())
<p class="section-intro">ACIN regularly facilitates public hearings, social audits, trainings and workshops with local governments and communities across Nepal. Programme updates will be posted here.</p>
<div class="row g-4">
@foreach([['fa-bullhorn','Public Hearings','Facilitation of public hearings with municipalities and metropolitan cities, including exit polls and citizen report cards.'],['fa-chalkboard-teacher','Trainings & Workshops','Orientation and training for elected representatives, officials and community organizations.'],['fa-clipboard-check','Social Audits','Social audit facilitation and mass-meeting sharing of findings with communities.']] as [$icon, $title, $text])
<div class="col-lg-4 col-md-6"><div class="card h-100 p-4 info-card">
<div class="card-icon"><i class="fas {{ $icon }}"></i></div>
<h3>{{ $title }}</h3><p>{{ $text }}</p>
</div></div>
@endforeach
</div>
@else
<div class="row g-4">
@foreach($news as $item)
<div class="col-lg-4 col-md-6"><div class="card h-100 p-4 info-card">
@if($item->image)<img src="{{ str_starts_with($item->image, 'images/') ? asset($item->image) : asset('storage/'.$item->image) }}" alt="{{ $item->title }}" class="img-fluid rounded mb-3">@endif
<h3>{{ $item->title }}</h3>
@if($item->published_at)<p class="text-muted mb-1">{{ $item->published_at->format('d M Y') }}</p>@endif
<p>{{ $item->excerpt ?: \Illuminate\Support\Str::limit($item->content, 180) }}</p>
</div></div>
@endforeach
@foreach($events as $event)
<div class="col-lg-4 col-md-6"><div class="card h-100 p-4 info-card">
<div class="card-icon"><i class="fas fa-calendar-alt"></i></div>
<h3>{{ $event->title }}</h3>
@if($event->event_date)<p class="text-muted mb-1">{{ $event->event_date->format('d M Y') }}@if($event->location) — {{ $event->location }}@endif</p>@endif
<p>{{ $event->description }}</p>
</div></div>
@endforeach
</div>
@endif
</div></section>
@endsection
