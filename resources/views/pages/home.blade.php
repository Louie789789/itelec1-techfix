@extends('layouts.app')

@section('title', 'Home')

@section('content')
<style>
    .hero-box {
        background: linear-gradient(135deg, rgba(16, 185, 129, 0.12), rgba(56, 189, 248, 0.08));
        border: 1px solid rgba(16, 185, 129, 0.35);
        border-radius: 16px;
        padding: 32px;
        margin-bottom: 32px;
        position: relative;
        overflow: hidden;
    }

    .hero-box h1 {
        font-size: 2rem;
        font-weight: 800;
        margin-bottom: 12px;
        line-height: 1.2;
    }

    .hero-box p {
        font-size: 1.02rem;
        max-width: 680px;
        color: var(--text-secondary);
        margin-bottom: 22px;
    }

    .hero-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
    }

    .btn-secondary {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 11px 20px;
        border-radius: 9px;
        border: 1px solid var(--border-subtle);
        background: var(--bg-elevated);
        color: var(--text-primary);
        font-size: 0.94rem;
        font-weight: 600;
        text-decoration: none;
        transition: all 0.18s ease;
    }

    .btn-secondary:hover {
        border-color: var(--accent-secondary);
        color: var(--accent-secondary);
        transform: translateY(-1px);
    }

    .section-block {
        margin-bottom: 34px;
    }

    .repair-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(230px, 1fr));
        gap: 14px;
        margin-top: 8px;
    }

    .repair-item {
        background: var(--bg-surface);
        border: 1px solid var(--border-subtle);
        border-radius: 12px;
        padding: 16px 18px;
        display: flex;
        align-items: flex-start;
        gap: 12px;
        transition: border-color 0.2s ease, transform 0.2s ease;
    }

    .repair-item:hover {
        border-color: var(--accent-primary);
        transform: translateY(-2px);
    }

    .repair-dot {
        width: 10px;
        height: 10px;
        border-radius: 50%;
        background: var(--accent-primary);
        margin-top: 6px;
        flex-shrink: 0;
        box-shadow: 0 0 10px var(--accent-primary);
    }

    .steps-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 16px;
        margin-top: 8px;
    }

    .step-card {
        background: var(--bg-surface);
        border: 1px solid var(--border-subtle);
        border-radius: 12px;
        padding: 20px;
        position: relative;
    }

    .step-num {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 30px;
        height: 30px;
        border-radius: 8px;
        background: var(--accent-glow);
        border: 1px solid rgba(16, 185, 129, 0.45);
        color: var(--accent-primary);
        font-weight: 800;
        font-size: 0.88rem;
        margin-bottom: 12px;
    }

    .step-card h3 {
        font-size: 1.02rem;
        font-weight: 700;
        color: var(--text-primary);
        margin-bottom: 6px;
    }

    .step-card p {
        font-size: 0.88rem;
        margin-bottom: 0;
    }

    .why-banner {
        background: var(--bg-surface);
        border: 1px solid var(--border-subtle);
        border-left: 4px solid var(--accent-secondary);
        border-radius: 12px;
        padding: 22px 24px;
    }

    .why-banner h2 {
        border-bottom: none;
        padding-bottom: 0;
        margin-bottom: 8px;
        font-size: 1.25rem;
    }

    .why-banner p {
        margin-bottom: 0;
    }
</style>

<div class="hero-box">
    <h1>Welcome to Tech<span>Fix</span> Repair &amp; Device Hub</h1>
    <p>Your local center for cellphone, laptop, and desktop repairs. Bring us your unit, and we will diagnose it, fix it, and keep you updated until pickup.</p>
    <div class="hero-actions">
        <a href="{{ route('request.create') }}" class="btn-primary">Request a Repair</a>
        <a href="{{ route('catalog.index') }}" class="btn-secondary">Browse Services &amp; Gear</a>
        <a href="{{ route('contact.create') }}" class="btn-secondary">Contact Us</a>
    </div>
</div>

<div class="section-block">
    <h2>What We Repair</h2>
    <div class="repair-grid">
        <div class="repair-item">
            <span class="repair-dot"></span>
            <div>
                <strong style="color: var(--text-primary); display: block; margin-bottom: 2px;">Hardware Diagnostics</strong>
                <span style="font-size: 0.86rem; color: var(--text-secondary);">Full system checks for cellphones, laptops, and desktops.</span>
            </div>
        </div>
        <div class="repair-item">
            <span class="repair-dot"></span>
            <div>
                <strong style="color: var(--text-primary); display: block; margin-bottom: 2px;">Screen &amp; Battery Swaps</strong>
                <span style="font-size: 0.86rem; color: var(--text-secondary);">Cracked displays, degraded batteries, and charging port fixes.</span>
            </div>
        </div>
        <div class="repair-item">
            <span class="repair-dot"></span>
            <div>
                <strong style="color: var(--text-primary); display: block; margin-bottom: 2px;">Component Upgrades</strong>
                <span style="font-size: 0.86rem; color: var(--text-secondary);">RAM expansion, SSD storage swaps, and power supply replacements.</span>
            </div>
        </div>
        <div class="repair-item">
            <span class="repair-dot"></span>
            <div>
                <strong style="color: var(--text-primary); display: block; margin-bottom: 2px;">OS Reformat &amp; Malware Removal</strong>
                <span style="font-size: 0.86rem; color: var(--text-secondary);">Clean OS installation, virus cleanup, and performance tuning.</span>
            </div>
        </div>
        <div class="repair-item">
            <span class="repair-dot"></span>
            <div>
                <strong style="color: var(--text-primary); display: block; margin-bottom: 2px;">Motherboard Repairs</strong>
                <span style="font-size: 0.86rem; color: var(--text-secondary);">Board-level troubleshooting, power IC checks, and micro-soldering.</span>
            </div>
        </div>
    </div>
</div>

<div class="section-block">
    <h2>How It Works</h2>
    <div class="steps-grid">
        <div class="step-card">
            <span class="step-num">1</span>
            <h3>Drop Off Your Unit</h3>
            <p>Our front desk logs your device, accessories, and the reported issue.</p>
        </div>
        <div class="step-card">
            <span class="step-num">2</span>
            <h3>We Diagnose It</h3>
            <p>A technician checks the unit thoroughly and records the findings.</p>
        </div>
        <div class="step-card">
            <span class="step-num">3</span>
            <h3>We Repair It</h3>
            <p>Parts are sourced if needed, and the status is updated as work progresses.</p>
        </div>
        <div class="step-card">
            <span class="step-num">4</span>
            <h3>You Pick It Up</h3>
            <p>We notify you the moment your device is tested and ready for release.</p>
        </div>
    </div>
</div>

<div class="why-banner">
    <h2>Why TechFix?</h2>
    <p>No more lost job slips. Every repair gets a unique ticket number, and you can check its real-time status any time right here on our website.</p>
</div>
@endsection
