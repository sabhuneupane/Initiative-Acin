@extends('layouts.frontend')
@section('title', 'Projects')
@section('hero_title', 'Projects')
@section('hero_text', 'Selected major assignments accomplished by ACIN for local governments and agencies across Nepal.')
@section('content')
<section class="py-5"><div class="container">
<p class="section-intro">Since 2012, ACIN has accomplished varied assignments relating to social accountability, organizational development, and social and environmental assessment. Selected major assignments are listed below.</p>
<div class="table-responsive">
<table class="table table-striped align-middle project-table">
<thead><tr><th scope="col">Assignment</th><th scope="col">Client</th><th scope="col">Status</th></tr></thead>
<tbody>
@foreach($projects as $project)
<tr>
<td><strong>{{ $project->title }}</strong>
@if($project->description)<br><span class="text-muted">{{ $project->description }}</span>@endif
</td>
<td>{{ $project->client_organization }}</td>
<td>{{ ucfirst($project->status) }}</td>
</tr>
@endforeach
</tbody>
</table>
</div>
<p class="mt-3">For detailed project sheets or references for a specific assignment, please <a href="{{ route('contact') }}">contact us</a>.</p>
</div></section>
@endsection
