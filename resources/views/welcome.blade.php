@extends('layouts.app')
@section('title','WAYFINDER — Career Guidance & Opportunities')
@section('content')
<section class="hero"><div class="container py-5"><div class="row align-items-center min-vh-50"><div class="col-lg-8">
    <span class="eyebrow">YOUR CAREER. YOUR NEXT STEP.</span><h1 class="display-3 fw-bold mt-3">Find the right opportunity.<br><span class="text-accent">Shape your future.</span></h1>
    <p class="lead text-light-emphasis mt-3">Explore government jobs, PSU careers, private openings, internships and learning pathways — all in one place.</p>
    <form action="{{ route('opportunities.index') }}" class="search-panel mt-4"><input name="q" class="form-control form-control-lg" placeholder="Search role, organisation or location"><button class="btn btn-wf btn-lg">Explore opportunities</button></form>
    <div class="hero-tags mt-4"><span>Government & PSU</span><span>Private Jobs</span><span>Internships</span><span>Career Roadmaps</span></div>
</div></div></div></section>
<section class="container py-5"><div class="d-flex justify-content-between align-items-end mb-4"><div><span class="eyebrow">FRESH OPPORTUNITIES</span><h2 class="fw-bold mt-2">Explore what’s next</h2></div><a href="{{ route('opportunities.index') }}" class="link-wf">View all opportunities →</a></div>
<div class="row g-4">@forelse($opportunities as $opportunity)<div class="col-md-6 col-lg-4"><article class="op-card h-100"><span class="category">{{ ucfirst($opportunity->category) }}</span><h5 class="mt-3 fw-bold">{{ $opportunity->title }}</h5><p class="text-secondary mb-1">{{ $opportunity->organization }}</p><p class="small text-secondary">{{ $opportunity->location ?: 'Location not specified' }}</p><a class="link-wf" href="{{ route('opportunities.show',$opportunity) }}">View details →</a></article></div>@empty<div class="col-12"><div class="empty-state">New opportunities will appear here after they are reviewed and published.</div></div>@endforelse</div></section>
<section class="wf-band py-5"><div class="container text-center"><span class="eyebrow">MORE THAN JOB LISTINGS</span><h2 class="fw-bold mt-2">A clearer path to your career</h2><p class="text-light-emphasis mx-auto" style="max-width:650px">Build your profile, understand opportunity requirements, track applications and follow practical career roadmaps.</p><a class="btn btn-wf mt-2" href="{{ route('register') }}">Create your free profile</a></div></section>
@endsection
