<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>@yield('title', 'ACIN') | Accountability Initiative Pvt. Ltd.</title>
<meta name="description" content="@yield('description', 'Accountability Initiative Pvt. Ltd. (ACIN) — study, research and development consultancy in Kathmandu, Nepal.')">
<link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
<link href="{{ asset('css/style.css') }}" rel="stylesheet">
</head>
<body>
@include('components.frontend.topbar')
@include('components.frontend.navbar')
@hasSection('hero_title')
<section class="page-hero">
<div class="container">
<h1>@yield('hero_title')</h1>
<p>@yield('hero_text')</p>
</div>
</section>
@endif
@yield('content')
@include('components.footer')
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="{{ asset('js/main.js') }}"></script>
</body>
</html>
