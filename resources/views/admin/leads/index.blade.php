@extends('layouts.admin')

@section('title', 'Consultation Leads')

@section('content')

<div class="panel">
    <div class="panel-header">
        <div>
            <h2 class="panel-title">Consultation Leads</h2>
            <p class="panel-subtitle">Leads captured from the contact form (if logging is enabled).</p>
        </div>
        <a href="{{ route('admin.leads.export') }}" class="btn-admin btn-primary-admin">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
            Export CSV
        </a>
    </div>

    <form method="GET" style="display:flex;gap:0.75rem;margin-bottom:1.25rem;flex-wrap:wrap">
        <select name="status" onchange="this.form.submit()" style="padding:0.5rem 0.8rem;border:1px solid var(--admin-border);border-radius:8px">
            <option value="">All statuses</option>
            @foreach(\App\Models\ConsultationLead::STATUSES as $status)
                <option value="{{ $status }}" {{ request('status') === $status ? 'selected' : '' }}>{{ ucfirst($status) }}</option>
            @endforeach
        </select>
    </form>

    <div class="table-wrap">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Name</th><th>Phone</th><th>City</th><th>Property</th><th>Budget</th><th>Timeline</th><th>Source</th><th>Status</th><th>Date</th><th style="text-align:right">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($leads as $lead)
                    <tr>
                        <td><strong>{{ $lead->full_name }}</strong></td>
                        <td><a href="tel:{{ $lead->phone }}">{{ $lead->phone }}</a></td>
                        <td>{{ $lead->city }}</td>
                        <td>{{ $lead->property_type }}</td>
                        <td>{{ $lead->budget_range }}</td>
                        <td>{{ $lead->timeline }}</td>
                        <td><span class="badge-admin badge-gray">{{ $lead->source_page }}</span></td>
                        <td>
                            <form method="POST" action="{{ route('admin.leads.update', $lead) }}" style="display:flex;gap:0.4rem">
                                @csrf @method('PUT')
                                <select name="status" onchange="this.form.submit()" style="padding:0.3rem 0.5rem;border:1px solid var(--admin-border);border-radius:6px;font-size:0.8rem">
                                    @foreach(\App\Models\ConsultationLead::STATUSES as $status)
                                        <option value="{{ $status }}" {{ $lead->status === $status ? 'selected' : '' }}>{{ ucfirst($status) }}</option>
                                    @endforeach
                                </select>
                            </form>
                        </td>
                        <td><small class="text-muted">{{ $lead->created_at->format('d M Y, H:i') }}</small></td>
                        <td style="text-align:right">
                            <form method="POST" action="{{ route('admin.leads.destroy', $lead) }}" class="inline-form" data-confirm="Delete this lead?">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn-admin btn-danger-admin btn-sm-admin">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="10" class="text-muted" style="text-align:center;padding:2rem">No leads yet. They appear here when visitors submit the contact form (if logging is enabled in WhatsApp settings).</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-2">
        {{ $leads->links() }}
    </div>
</div>

@endsection
