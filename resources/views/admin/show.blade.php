@extends('admin.layout')
@section('title', $config['label'])
@section('content')
<h1 class="section-title">{{ $item->{$config['title_field']} ?: $config['label'] }}</h1>
<div class="card p-4 mt-3">
<dl class="row mb-0">
@foreach($config['fields'] as $field => $definition)
<dt class="col-sm-3">{{ $definition['label'] ?? ucfirst(str_replace('_', ' ', $field)) }}</dt>
<dd class="col-sm-9">
@php $value = $item->{$field}; @endphp
@if(is_bool($value)) {{ $value ? 'Yes' : 'No' }}
@elseif($value instanceof \DateTimeInterface) {{ $value->format('d M Y') }}
@elseif(in_array($definition['type'], ['file', 'image']) && $value)
<a href="{{ str_starts_with($value, 'http') || str_starts_with($value, 'images/') ? asset($value) : asset('storage/'.$value) }}" target="_blank" rel="noopener">{{ $value }}</a>
@else {{ $value ?: '—' }}
@endif
</dd>
@endforeach
</dl>
</div>
<div class="d-flex gap-2 mt-3">
<a href="{{ route('admin.'.$resource.'.edit', $item) }}" class="btn btn-navy">Edit</a>
<a href="{{ route('admin.'.$resource.'.index') }}" class="btn btn-outline-secondary">Back to list</a>
</div>
@endsection
