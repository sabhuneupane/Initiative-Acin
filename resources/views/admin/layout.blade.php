<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>@yield('title', 'Admin') - ACIN Admin</title>
<link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
<link href="{{ asset('css/style.css') }}" rel="stylesheet">
<style>
.admin-sidebar{background:#173B70;min-height:100vh;}
.admin-sidebar a{color:#dbe4f0;text-decoration:none;display:block;padding:.55rem 1rem;border-radius:8px;}
.admin-sidebar a:hover,.admin-sidebar a.active{background:rgba(255,255,255,.12);color:#fff;}
.admin-sidebar h5{color:#B9A66A;padding:0 1rem;}
</style>
</head>
<body>
<div class="container-fluid">
<div class="row">
<nav class="col-md-3 col-lg-2 admin-sidebar py-4">
<a href="{{ route('admin.dashboard') }}" class="mb-3"><img src="{{ asset('images/logo.png') }}" alt="ACIN" height="44" class="bg-white rounded p-1"> <strong class="text-white">ACIN Admin</strong></a>
<h5 class="mt-4">Content</h5>
@foreach(config('admin_resources') as $key => $resource)
<a href="{{ route('admin.'.$key.'.index') }}" class="{{ request()->routeIs('admin.'.$key.'.*') ? 'active' : '' }}">{{ $resource['label'] }}</a>
@endforeach
<h5 class="mt-4">Site</h5>
<a href="{{ route('home') }}" target="_blank" rel="noopener">View website</a>
<a href="{{ route('profile.edit') }}">My profile</a>
<form method="POST" action="{{ route('logout') }}" class="px-3 mt-2">
@csrf
<button type="submit" class="btn btn-outline-light btn-sm w-100">Log out ({{ auth()->user()->name }})</button>
</form>
</nav>
<main class="col-md-9 col-lg-10 py-4 px-4">
@if(session('success'))
<div class="alert alert-success">{{ session('success') }}</div>
@endif
@if($errors->any())
<div class="alert alert-danger"><ul class="mb-0">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
@endif
@yield('content')
</main>
</div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
