<nav class="navbar navbar-expand-lg bg-white sticky-top" style="min-height:110px;">
<div class="container">
<a class="navbar-brand d-flex align-items-center gap-2" href="{{ route('home') }}"><img src="{{ asset('images/logo.png') }}" alt="ACIN" height="50"><span style="color:#173B70;font-weight:600;">Accountability Initiative Pvt. Ltd.</span></a>
<button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav"><span class="navbar-toggler-icon"></span></button>
<div class="collapse navbar-collapse" id="nav">
<ul class="navbar-nav mx-auto">
@foreach(['Home','About','Services','Expertise','Projects','Publications','Team','News','Contact'] as $item)
<li class="nav-item"><a class="nav-link px-3" href="#">{{ $item }}</a></li>
@endforeach
</ul>
<div class="d-flex gap-2">
<a href="/login" class="btn" style="background:#173B70;color:#fff;border:1px solid #B9A66A;border-radius:8px;">Sign In</a>
<a href="{{ route('contact') }}" class="btn" style="background:#173B70;color:#fff;border-radius:8px;">Get in Touch</a>
</div>
</div>
</div>
</nav>
