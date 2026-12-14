<section class="py-5" style="background:#F5F7FA;">
<div class="container">
<h2 class="text-center" style="color:#173B70;font-weight:700;">Our Services</h2>
<p class="text-center" style="color:#626F7D;max-width:760px;margin:0 auto 40px;">Comprehensive research, consultancy and development solutions to support informed decision-making and sustainable development.</p>
<div class="row g-4">
@php
$services = [
 ['Research and Studies','Evidence-based research and analytical studies for informed decision-making.','fa-search'],
 ['Monitoring & Evaluation','Comprehensive M&E systems for project effectiveness and accountability.','fa-check-square'],
 ['Development Planning','Strategic planning and development frameworks for sustainable growth.','fa-file-alt'],
 ['Project Development','End-to-end project design, implementation and management support.','fa-briefcase'],
 ['Training & Capacity Building','Capacity development and institutional strengthening.','fa-users'],
 ['Data Management & Analysis','Data systems, analysis and evidence-based insights.','fa-chart-bar'],
 ['Governance & Accountability','Governance systems and accountability frameworks.','fa-shield-alt'],
 ['Technical Consultancy','Specialized technical advisory for complex development challenges.','fa-cog'],
];
@endphp
@foreach($services as $s)
<div class="col-lg-3 col-md-6">
<div class="card h-100 p-4 service-card" style="border:1px solid #e5e7eb;border-radius:18px;min-height:395px;">
<div class="d-flex align-items-center justify-content-center mb-3" style="width:80px;height:80px;background:#F5F7FA;border-radius:12px;">
<i class="fas {{ $s[2] }}" style="color:#173B70;font-size:32px;"></i>
</div>
<h3 style="color:#173B70;font-weight:700;font-size:24px;">{{ $s[0] }}</h3>
<p style="color:#626F7D;font-size:18px;">{{ $s[1] }}</p>
<a href="{{ route('services') }}" style="color:#173B70;font-weight:600;text-decoration:none;">Learn More <i class="fas fa-arrow-right ms-1"></i></a>
</div>
</div>
@endforeach
</div>
</div>
</section>