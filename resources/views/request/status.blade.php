@extends('layouts.app')

@section('title', 'Repair Status')

@section('content')
<style>
    .status-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 12px;
        margin-bottom: 20px;
    }

    .status-pill {
        display: inline-block;
        padding: 6px 14px;
        border-radius: 999px;
        font-size: 0.82rem;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.06em;
        color: var(--accent-primary);
        background: var(--accent-glow);
        border: 1px solid rgba(16, 185, 129, 0.45);
    }

    .ticket-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 18px;
        margin-bottom: 24px;
    }

    .detail-row {
        margin-bottom: 12px;
        font-size: 0.92rem;
    }

    .detail-label {
        display: block;
        font-size: 0.78rem;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        color: var(--text-muted);
        font-weight: 700;
        margin-bottom: 2px;
    }

    .detail-value {
        color: var(--text-primary);
        font-weight: 500;
    }

    .action-bar {
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
        align-items: center;
    }

    .btn-secondary {
        display: inline-flex;
        align-items: center;
        padding: 11px 20px;
        border-radius: 9px;
        border: 1px solid var(--border-subtle);
        background: var(--bg-elevated);
        color: var(--text-primary);
        font-size: 0.92rem;
        font-weight: 600;
        text-decoration: none;
        transition: all 0.18s ease;
    }

    .btn-secondary:hover {
        border-color: var(--accent-secondary);
        color: var(--accent-secondary);
    }
</style>

@if (session('success'))
    <div class="alert-success" role="alert">{{ session('success') }}</div>
@endif

@php
    $statusText = $ticket->status ?? $ticket->repair_status ?? 'Pending';
    $dateReceived = $ticket->received_date ?? $ticket->date_received ?? 'N/A';
    $customerName = $ticket->device->customer->full_name ?? $ticket->device->customer->name ?? 'N/A';
    $customerPhone = $ticket->device->customer->phone ?? $ticket->device->customer->contact_number ?? 'N/A';
    $deviceModel = $ticket->device->brand_model
        ?? trim(($ticket->device->brand ?? '') . ' ' . ($ticket->device->model ?? ''));
@endphp

<div class="status-header">
    <div>
        <h2>Ticket #{{ $ticket->ticket_number ?? $ticket->getKey() }}</h2>
        <p style="margin-bottom: 0;">Live diagnostics and repair progress summary.</p>
    </div>
    <span class="status-pill">{{ $statusText }}</span>
</div>

<div class="ticket-grid">
    <div class="card">
        <h3>Repair Details</h3>
        <div class="detail-row">
            <span class="detail-label">Current Status</span>
            <span class="detail-value">{{ $statusText }}</span>
        </div>
        <div class="detail-row">
            <span class="detail-label">Date Received</span>
            <span class="detail-value">{{ $dateReceived }}</span>
        </div>
        <div class="detail-row">
            <span class="detail-label">Reported Issue</span>
            <span class="detail-value">{{ $ticket->issue_description }}</span>
        </div>
        @if (!empty($ticket->diagnosis_notes))
            <div class="detail-row" style="margin-bottom: 0;">
                <span class="detail-label">Technician Notes</span>
                <span class="detail-value">{{ $ticket->diagnosis_notes }}</span>
            </div>
        @endif
    </div>

    <div class="card">
        <h3>Customer &amp; Device</h3>
        <div class="detail-row">
            <span class="detail-label">Customer Name</span>
            <span class="detail-value">{{ $customerName }}</span>
        </div>
        <div class="detail-row">
            <span class="detail-label">Contact Number</span>
            <span class="detail-value">{{ $customerPhone }}</span>
        </div>
        <div class="detail-row">
            <span class="detail-label">Device</span>
            <span class="detail-value">{{ $ticket->device->device_type }} &mdash; {{ $deviceModel }}</span>
        </div>
        <div class="detail-row" style="margin-bottom: 0;">
            <span class="detail-label">Serial Number</span>
            <span class="detail-value">{{ $ticket->device->serial_number ?? 'N/A' }}</span>
        </div>
    </div>
</div>

<div class="action-bar">
    <a href="{{ route('request.create') }}" class="btn-primary">Submit Another Request</a>
    <a href="{{ route('request.track') }}" class="btn-secondary">Track Another Ticket</a>
</div>
@endsection
