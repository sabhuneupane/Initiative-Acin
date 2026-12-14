<nav class="navbar navbar-expand-lg sticky-top">
<div class="container">
<a class="navbar-brand fw-bold d-flex align-items-center gap-2" href="{{ route('home') }}"><img src="{{ asset('images/logo.png') }}" alt="ACIN" height="40"><span>Accountability Initiative Pvt. Ltd.</span></a>
<button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav"><span class="navbar-toggler-icon"></span></button>
<div class="collapse navbar-collapse" id="nav">
<ul class="navbar-nav ms-auto">
<li class="nav-item"><a class="nav-link" href="{{ route('home') }}">Home</a></li>
<li class="nav-item"><a class="nav-link" href="{{ route('about') }}">About</a></li>
<li class="nav-item"><a class="nav-link" href="{{ route('services') }}">Services</a></li>
<li class="nav-item"><a class="nav-link" href="{{ route('sectors') }}">Sectors</a></li>
<li class="nav-item"><a class="nav-link" href="{{ route('projects') }}">Projects</a></li>
<li class="nav-item"><a class="nav-link" href="{{ route('clients') }}">Clients</a></li>
<li class="nav-item"><a class="nav-link" href="{{ route('team') }}">Team</a></li>
<li class="nav-item"><a class="nav-link" href="{{ route('publications') }}">Publications</a></li>
<li class="nav-item"><a class="nav-link" href="{{ route('news') }}">News</a></li>
<li class="nav-item"><a class="nav-link" href="{{ route('gallery') }}">Gallery</a></li>
<li class="nav-item"><a class="nav-link" href="{{ route('contact') }}">Contact</a></li>
</ul>
</div>
</div>
</nav>
