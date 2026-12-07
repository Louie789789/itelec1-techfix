@extends('layouts.app')

@section('title', 'Home')

@section('content')
<h1>Welcome to TechFix Computer Repair Shop</h1>
<p>Your local center for laptop and desktop repair. Bring us your unit, and we will diagnose it, fix it and keep you updated until pickup.</p>

<h2>What we repair</h2>
<ul>
    <li>Hardware diagnostics for laptops and desktops</li>
    <li>Component upgrades (RAM, SSD, power supply)</li>
    <li>Operating system reformatting</li>
    <li>Virus and malware removal</li>
    <li>Motherboard repairs</li>
</ul>

<h2>How it works</h2>
<ol>
    <li><strong>Drop off your unit.</strong> Our front desk logs your device, accessories and the problem.</li>
    <li><strong>We diagnose it.</strong> A technician checks the unit and records the findings.</li>
    <li><strong>We repair it.</strong> Parts are sourced if needed, and the status is updated as work progresses.</li>
    <li><strong>You pick it up.</strong> We tell you when it is ready.</li>
</ol>

<h2>Why TechFix</h2>
<p>No more lost job slips. Every repair gets a ticket number, and you can check its status any time on our website.</p>

<p>
    <a href="{{ route('request.create') }}">Request a repair</a> |
    <a href="{{ route('catalog.index') }}">Browse our services</a> |
    <a href="{{ route('contact.create') }}">Contact us</a>
</p>
@endsection