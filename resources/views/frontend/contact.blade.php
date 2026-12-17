@extends('layouts.frontend')
@section('title', 'Contact Us')
@section('hero_title', 'Contact Us')
@section('hero_text', 'Tell us about your assignment — our team will respond with the next steps.')
@section('content')
<section class="py-5"><div class="container">
<div class="row g-4">
<div class="col-lg-5">
<div class="card p-4 h-100 info-card">
<h3>Office</h3>
<p>Kathmandu Metropolitan City - 11, Babarmahal, Kathmandu, Nepal</p>
<p><i class="fas fa-phone me-2"></i><a href="tel:+97714248769">01-4248769</a></p>
<p><i class="fas fa-envelope me-2"></i><a href="mailto:info@accountabilityinitiative.com.np">info@accountabilityinitiative.com.np</a><br>
<i class="fas fa-envelope me-2"></i><a href="mailto:initiative2068@gmail.com">initiative2068@gmail.com</a></p>
</div>
</div>
<div class="col-lg-7">
<div class="card p-4">
<h3 class="section-title">Send an inquiry</h3>
@if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
@if($errors->any())<div class="alert alert-danger"><ul class="mb-0">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
<form method="POST" action="{{ route('contact.store') }}">
@csrf
<div class="row g-3">
<div class="col-md-6"><label class="form-label" for="name">Your name *</label><input class="form-control" id="name" name="name" value="{{ old('name') }}" required></div>
<div class="col-md-6"><label class="form-label" for="organization">Organization</label><input class="form-control" id="organization" name="organization" value="{{ old('organization') }}"></div>
<div class="col-md-6"><label class="form-label" for="email">Email *</label><input class="form-control" type="email" id="email" name="email" value="{{ old('email') }}" required></div>
<div class="col-md-6"><label class="form-label" for="phone">Phone</label><input class="form-control" id="phone" name="phone" value="{{ old('phone') }}"></div>
<div class="col-md-6"><label class="form-label" for="service">Service</label>
<select class="form-select" id="service" name="service">
<option value="">— Select a service —</option>
@foreach($services as $service)<option value="{{ $service }}" @selected(old('service') === $service)>{{ $service }}</option>@endforeach
</select></div>
<div class="col-md-6"><label class="form-label" for="subject">Subject</label><input class="form-control" id="subject" name="subject" value="{{ old('subject') }}"></div>
<div class="col-12"><label class="form-label" for="message">Message *</label><textarea class="form-control" id="message" name="message" rows="5" required>{{ old('message') }}</textarea></div>
<div class="col-12"><button type="submit" class="btn btn-navy btn-lg">Send Inquiry</button></div>
</div>
</form>
</div>
</div>
</div>
</div></section>
@endsection
