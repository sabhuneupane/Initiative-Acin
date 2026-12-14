@extends('layouts.app')
@section('title','Admin Dashboard')
@section('content')
<div class="container py-4">
<h1 class="section-title">Admin Dashboard</h1>
<div class="row g-3 mt-3">
<div class="col-md-3"><div class="card p-3"><h6>Total Projects</h6><div class="stat-number">0</div></div></div>
<div class="col-md-3"><div class="card p-3"><h6>Ongoing</h6><div class="stat-number">0</div></div></div>
<div class="col-md-3"><div class="card p-3"><h6>Completed</h6><div class="stat-number">0</div></div></div>
<div class="col-md-3"><div class="card p-3"><h6>Inquiries</h6><div class="stat-number">0</div></div></div>
</div>
</div>
@endsection
