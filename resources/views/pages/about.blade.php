@extends('layouts.app')

@section('title', 'About TechFix')

@section('content')
<style>
    .about-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(290px, 1fr));
        gap: 18px;
        margin-top: 12px;
        margin-bottom: 24px;
    }

    .about-list {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .about-list li {
        position: relative;
        padding-left: 22px;
        color: var(--text-secondary);
        font-size: 0.92rem;
        margin-bottom: 10px;
    }

    .about-list li::before {
        content: "\2713";
        position: absolute;
        left: 0;
        color: var(--accent-primary);
        font-weight: 800;
    }

    .team-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
        gap: 16px;
        margin-top: 12px;
    }

    .team-card {
        background: var(--bg-surface);
        border: 1px solid var(--border-subtle);
        border-top: 3px solid var(--accent-secondary);
        border-radius: 12px;
        padding: 18px;
    }

    .team-card strong {
        display: block;
        color: var(--text-primary);
        font-size: 1rem;
        margin-bottom: 4px;
    }

    .team-card span {
        font-size: 0.84rem;
        color: var(--accent-primary);
        font-weight: 600;
    }
</style>

<h2>About TechFix</h2>
<p>Modernizing local device diagnostics, component upgrades, and repair ticket tracking.</p>

<div class="about-grid">
    <div class="card">
        <h3>Who We Are</h3>
        <p style="margin-bottom: 0;">TechFix is a local computer, laptop, and cellphone service center. We specialize in hardware diagnostics, component upgrades, operating system reformatting, virus removal, and board-level repairs.</p>
    </div>

    <div class="card">
        <h3>Our Workflow &amp; Team</h3>
        <p style="margin-bottom: 0;">A front-desk intake clerk receives customer units and logs every detail, while our technicians diagnose hardware faults, source replacement parts, and update each ticket until pickup.</p>
    </div>

    <div class="card">
        <h3>Why We Built This System</h3>
        <p style="margin-bottom: 0;">Handwritten job slips and manual logbooks easily get misplaced and leave customers guessing. TechFix centralizes every ticket in one database for accurate billing and real-time online status tracking.</p>
    </div>

    <div class="card">
        <h3>What This Platform Offers</h3>
        <ul class="about-list">
            <li>Searchable catalog of repair services, upgrades &amp; gear</li>
            <li>Online repair request and device intake form</li>
            <li>Real-time status tracking for every repair ticket</li>
            <li>Direct contact form for inquiries and estimates</li>
        </ul>
    </div>
</div>

<h2>The Project Team</h2>
<div class="team-grid">
    <div class="team-card">
        <strong>Rich Loue Y. Arapoc</strong>
        <span>Project Lead &amp; GitHub Maintainer</span>
    </div>
    <div class="team-card">
        <strong>Eric Tejas Inoc</strong>
        <span>Database &amp; Backend Developer</span>
    </div>
    <div class="team-card">
        <strong>Clark Kent Amores</strong>
        <span>Frontend UI &amp; Documentation</span>
    </div>
</div>
@endsection
