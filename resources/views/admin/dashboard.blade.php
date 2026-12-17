@extends('admin.layout')
@section('title', 'Dashboard')
@section('content')
<h1 class="section-title">Admin Dashboard</h1>
<p class="text-muted">Manage the ACIN website content. Changes appear on the public site immediately.</p>
<div class="row g-3 mt-2">
@foreach($counts as $label => $count)
<div class="col-md-4 col-lg-3">
<div class="card p-3 h-100"><h6>{{ $label }}</h6><div class="stat-big">{{ $count }}</div></div>
</div>
@endforeach
</div>
<h2 class="section-title mt-5">Recent contact inquiries</h2>
@if($recentInquiries->isEmpty())
<p class="text-muted">No inquiries yet. Messages from the contact form will appear here.</p>
@else
<div class="table-responsive">
<table class="table table-striped align-middle">
<thead><tr><th>Reference</th><th>Name</th><th>Subject</th><th>Status</th><th>Received</th><th></th></tr></thead>
<tbody>
@foreach($recentInquiries as $inquiry)
<tr>
<td>{{ $inquiry->reference_number }}</td>
<td>{{ $inquiry->name }}</td>
<td>{{ $inquiry->subject }}</td>
<td><span class="badge bg-secondary">{{ ucfirst($inquiry->status) }}</span></td>
<td>{{ $inquiry->created_at?->format('d M Y') }}</td>
<td><a href="{{ route('admin.inquiries.show', $inquiry) }}">View</a></td>
</tr>
@endforeach
</tbody>
</table>
</div>
@endif
@endsection
