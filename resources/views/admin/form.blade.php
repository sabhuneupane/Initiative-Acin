@extends('admin.layout')
@section('title', ($item->exists ? 'Edit ' : 'Add ').$config['label'])
@section('content')
<h1 class="section-title">{{ $item->exists ? 'Edit' : 'Add' }} — {{ $config['label'] }}</h1>
<form method="POST" enctype="multipart/form-data"
      action="{{ $item->exists ? route('admin.'.$resource.'.update', $item) : route('admin.'.$resource.'.store') }}"
      class="card p-4 mt-3">
@csrf
@if($item->exists) @method('PUT') @endif
@foreach($config['fields'] as $field => $definition)
@php $label = $definition['label'] ?? ucfirst(str_replace('_', ' ', $field)); @endphp
<div class="mb-3">
@if($definition['type'] === 'boolean')
<div class="form-check form-switch">
<input class="form-check-input" type="checkbox" id="{{ $field }}" name="{{ $field }}" value="1"
       @checked(old($field, $item->{$field} ?? ($field === 'published')))>
<label class="form-check-label" for="{{ $field }}">{{ $label }}</label>
</div>
@else
<label class="form-label" for="{{ $field }}">{{ $label }}@if($definition['required'] ?? false) * @endif</label>
@if($definition['type'] === 'textarea')
<textarea class="form-control" id="{{ $field }}" name="{{ $field }}" rows="4">{{ old($field, $item->{$field}) }}</textarea>
@elseif($definition['type'] === 'select')
<select class="form-select" id="{{ $field }}" name="{{ $field }}">
<option value="">— Select —</option>
@foreach(($definition['choices'] ?? $options[$field] ?? []) as $value => $text)
<option value="{{ $value }}" @selected((string) old($field, $item->{$field}) === (string) $value)>{{ $text }}</option>
@endforeach
</select>
@elseif(in_array($definition['type'], ['file', 'image']))
@if($item->{$field})
<p class="mb-1"><small>Current: <a href="{{ str_starts_with($item->{$field}, 'http') || str_starts_with($item->{$field}, 'images/') ? asset($item->{$field}) : asset('storage/'.$item->{$field}) }}" target="_blank" rel="noopener">{{ $item->{$field} }}</a></small></p>
@endif
<input class="form-control" type="file" id="{{ $field }}" name="{{ $field }}" @if($definition['type'] === 'image') accept="image/*" @else accept="application/pdf" @endif>
@else
<input class="form-control" id="{{ $field }}" name="{{ $field }}"
       type="{{ $definition['type'] === 'number' ? 'number' : ($definition['type'] === 'date' ? 'date' : 'text') }}"
       value="{{ old($field, $item->{$field} instanceof \DateTimeInterface ? $item->{$field}->format('Y-m-d') : $item->{$field}) }}">
@endif
@endif
@error($field)<div class="text-danger small">{{ $message }}</div>@enderror
</div>
@endforeach
<div class="d-flex gap-2">
<button type="submit" class="btn btn-navy">{{ $item->exists ? 'Save changes' : 'Create' }}</button>
<a href="{{ route('admin.'.$resource.'.index') }}" class="btn btn-outline-secondary">Cancel</a>
</div>
</form>
@endsection
