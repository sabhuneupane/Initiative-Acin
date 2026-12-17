@extends('admin.layout')
@section('title', $config['label'])
@section('content')
<div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
<h1 class="section-title mb-0">{{ $config['label'] }}</h1>
@unless($config['readonly'] ?? false)
<a href="{{ route('admin.'.$resource.'.create') }}" class="btn btn-navy"><i class="fas fa-plus me-1"></i>Add new</a>
@endunless
</div>
<form method="GET" class="row g-2 mt-3">
<div class="col-auto"><input type="search" name="q" value="{{ $search }}" class="form-control" placeholder="Search..."></div>
<div class="col-auto"><button class="btn btn-outline-navy" type="submit">Search</button></div>
</form>
@if($items->isEmpty())
<p class="text-muted mt-4">No entries yet.</p>
@else
<div class="table-responsive mt-3">
<table class="table table-striped align-middle">
<thead><tr><th>{{ ucfirst(str_replace('_', ' ', $config['title_field'])) }}</th><th>Updated</th><th class="text-end">Actions</th></tr></thead>
<tbody>
@foreach($items as $item)
<tr>
<td>{{ $item->{$config['title_field']} ?: ('#'.$item->id) }}
@if(isset($item->published)) <span class="badge {{ $item->published ? 'bg-success' : 'bg-secondary' }}">{{ $item->published ? 'Published' : 'Draft' }}</span> @endif
@if(isset($item->status) && $resource === 'inquiries') <span class="badge bg-secondary">{{ ucfirst($item->status) }}</span> @endif
</td>
<td>{{ $item->updated_at?->format('d M Y') }}</td>
<td class="text-end">
<a href="{{ route('admin.'.$resource.'.show', $item) }}" class="btn btn-sm btn-outline-secondary">View</a>
<a href="{{ route('admin.'.$resource.'.edit', $item) }}" class="btn btn-sm btn-outline-navy">Edit</a>
<form method="POST" action="{{ route('admin.'.$resource.'.destroy', $item) }}" class="d-inline" onsubmit="return confirm('Delete this entry?')">
@csrf @method('DELETE')
<button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
</form>
</td>
</tr>
@endforeach
</tbody>
</table>
</div>
{{ $items->links('pagination::bootstrap-5') }}
@endif
@endsection
