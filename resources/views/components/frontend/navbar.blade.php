<nav class="navbar navbar-expand-lg bg-white sticky-top site-nav">
<div class="container">
<a class="navbar-brand d-flex align-items-center gap-2" href="{{ route('home') }}">
<img src="{{ asset('images/logo.png') }}" alt="ACIN" height="50">
<span class="brand-name">Accountability Initiative Pvt. Ltd.</span>
</a>
<button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav" aria-label="Toggle navigation"><span class="navbar-toggler-icon"></span></button>
<div class="collapse navbar-collapse" id="nav">
<ul class="navbar-nav mx-auto">
@foreach([['home','Home'],['about','About'],['services','Services'],['sectors','Expertise'],['projects','Projects'],['clients','Clients'],['publications','Publications'],['team','Team'],['news','News'],['gallery','Gallery']] as [$route, $label])
<li class="nav-item"><a class="nav-link px-3 {{ request()->routeIs($route) ? 'active fw-semibold' : '' }}" href="{{ route($route) }}">{{ $label }}</a></li>
@endforeach
</ul>
<a href="{{ route('contact') }}" class="btn btn-navy">Get in Touch</a>
</div>
</div>
</nav>
