@extends('layouts.frontend')
@section('title', 'Our Clients')
@section('hero_title', 'Our Clients')
@section('hero_text', 'Local governments and agencies that have worked with ACIN across Nepal.')
@section('content')
<section class="py-5"><div class="container">
<p class="section-intro">ACIN works with local governments, federal and provincial agencies, development partners and civil society organizations. Selected clients from our assignments include:</p>
<div class="row g-4">
@foreach($clients as $client)
<div class="col-md-6"><div class="card p-4 h-100 info-card">
@if($client->logo)<img src="{{ str_starts_with($client->logo, 'images/') ? asset($client->logo) : asset('storage/'.$client->logo) }}" alt="{{ $client->name }}" class="mb-3" style="max-height:60px;object-fit:contain;">@endif
<h3>{{ $client->name }}</h3>
@if($client->description)<p>{{ $client->description }}</p>@endif
</div></div>
@endforeach
</div>
<div class="text-center mt-5"><a href="{{ route('projects') }}" class="btn btn-navy">See assignments by client</a></div>
</div></section>
@endsection
