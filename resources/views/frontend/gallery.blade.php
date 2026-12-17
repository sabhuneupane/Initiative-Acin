@extends('layouts.frontend')
@section('title', 'Gallery')
@section('hero_title', 'Gallery')
@section('hero_text', 'Photos from ACIN programmes and field work.')
@section('content')
<section class="py-5"><div class="container">
@if($images->isEmpty())
<p class="section-intro">Field photos from our programmes will be added here.</p>
@else
<div class="row g-4">
@foreach($images as $image)
<div class="col-lg-4 col-md-6">
<figure class="gallery-item">
<img src="{{ str_starts_with($image->path, 'images/') ? asset($image->path) : asset('storage/'.$image->path) }}" alt="{{ $image->caption }}">
@if($image->caption)<figcaption>{{ $image->caption }}</figcaption>@endif
</figure>
</div>
@endforeach
</div>
@endif
</div></section>
@endsection
