@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')

<div class="stat-grid">
    <div class="stat-card">
        <div class="label">Services</div>
        <div class="value">{{ $stats['services'] }}</div>
    </div>
    <div class="stat-card">
        <div class="label">Projects</div>
        <div class="value">{{ $stats['projects'] }}</div>
    </div>
    <div class="stat-card">
        <div class="label">Packages</div>
        <div class="value">{{ $stats['packages'] }}</div>
    </div>
    <div class="stat-card">
        <div class="label">FAQs</div>
        <div class="value">{{ $stats['faqs'] }}</div>
    </div>
    <div class="stat-card">
        <div class="label">Testimonials</div>
        <div class="value">{{ $stats['testimonials'] }}</div>
    </div>
    <div class="stat-card">
        <div class="label">Total Leads</div>
        <div class="value burgundy">{{ $stats['leads'] }}</div>
    </div>
    <div class="stat-card">
        <div class="label">New Leads</div>
        <div class="value green">{{ $stats['new_leads'] }}</div>
    </div>
    <div class="stat-card">
        <div class="label">Cache</div>
        <div class="value" style="font-size:1.1rem">{{ strtoupper($stats['cache_status']) }}</div>
    </div>
</div>

<div class="panel">
    <div class="panel-header">
        <div>
            <h2 class="panel-title">Quick Actions</h2>
            <p class="panel-subtitle">Common tasks at a glance.</p>
        </div>
    </div>
    <div style="display:flex;gap:0.75rem;flex-wrap:wrap">
        <a href="{{ route('admin.services.create') }}" class="btn-admin btn-primary-admin">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
            Add Service
        </a>
        <a href="{{ route('admin.projects.create') }}" class="btn-admin btn-primary-admin">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
            Add Project
        </a>
        <a href="{{ route('admin.leads.index') }}" class="btn-admin btn-burgundy-admin">
            View Leads
        </a>
        <form method="POST" action="{{ route('admin.cache.clear') }}" class="inline-form">
            @csrf
            <button type="submit" class="btn-admin btn-ghost-admin">Clear Cache</button>
        </form>
        <a href="{{ route('home') }}" target="_blank" class="btn-admin btn-ghost-admin">View Live Site</a>
    </div>
</div>

<div class="panel">
    <div class="panel-header">
        <div>
            <h2 class="panel-title">Welcome to Gyanman Interiors CMS</h2>
            <p class="panel-subtitle">Everything on the public site is controlled from here — services, projects, packages, FAQs, testimonials, theme colors, WhatsApp settings, navigation, and footer.</p>
        </div>
    </div>
    <p class="text-muted" style="font-size:0.9rem">
        Logged in as <strong>{{ auth()->user()->name }}</strong> ({{ auth()->user()->role }}).
        Last login: {{ auth()->user()->last_login_at ? auth()->user()->last_login_at->diffForHumans() : 'first time' }}.
    </p>
</div>

@endsection
