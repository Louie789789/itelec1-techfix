@extends('layouts.app')

@section('title', 'Contact Us')

@section('content')
<style>
    .contact-form {
        max-width: 640px;
        margin: 1rem 0 2rem;
        padding: 1.5rem;
        border: 1px solid rgba(255, 255, 255, 0.12);
        border-radius: 10px;
        background: rgba(255, 255, 255, 0.03);
    }
    .contact-form .field { margin-bottom: 1rem; }
    .contact-form label {
        display: block;
        margin-bottom: .35rem;
        font-weight: 600;
    }
    .contact-form input,
    .contact-form textarea {
        display: block;
        width: 100%;
        box-sizing: border-box;
        padding: .65rem .8rem;
        font-size: 1rem;
        color: inherit;
        background: rgba(255, 255, 255, 0.06);
        border: 1px solid rgba(255, 255, 255, 0.2);
        border-radius: 6px;
    }
    .contact-form input:focus,
    .contact-form textarea:focus {
        outline: none;
        border-color: #10b981;
    }
    .contact-form .has-error input,
    .contact-form .has-error textarea { border-color: #ff6b6b; }
    .contact-form .error {
        margin-top: .3rem;
        color: #ff6b6b;
        font-size: .9rem;
    }
    .contact-form button {
        padding: .7rem 1.6rem;
        font-size: 1rem;
        font-weight: 600;
        color: #fff;
        background: #10b981;
        border: 0;
        border-radius: 6px;
        cursor: pointer;
    }
    .contact-form button:hover { background: #0e9f6e; }
    .contact-success {
        max-width: 640px;
        margin: 1rem 0;
        padding: .8rem 1rem;
        color: #fff;
        background: #1f6f43;
        border-radius: 6px;
    }
</style>

{{-- If your page had the three info cards here, paste them back in this spot --}}

<h1>Contact Us</h1>
<p>Questions about repairs, diagnostics, or tech gear? Send us a message below.</p>

@if (session('success'))
    <div class="contact-success">{{ session('success') }}</div>
@endif

<form method="POST" action="{{ route('contact.store') }}" class="contact-form" novalidate>
    @csrf

    <div class="field @error('name') has-error @enderror">
        <label for="name">Name</label>
        <input type="text" id="name" name="name" value="{{ old('name') }}">
        @error('name') <div class="error">{{ $message }}</div> @enderror
    </div>

    <div class="field @error('email') has-error @enderror">
        <label for="email">Email</label>
        <input type="email" id="email" name="email" value="{{ old('email') }}">
        @error('email') <div class="error">{{ $message }}</div> @enderror
    </div>

    <div class="field @error('subject') has-error @enderror">
        <label for="subject">Subject</label>
        <input type="text" id="subject" name="subject" value="{{ old('subject') }}">
        @error('subject') <div class="error">{{ $message }}</div> @enderror
    </div>

    <div class="field @error('message') has-error @enderror">
        <label for="message">Message</label>
        <textarea id="message" name="message" rows="6">{{ old('message') }}</textarea>
        @error('message') <div class="error">{{ $message }}</div> @enderror
    </div>

    <button type="submit">Send Message</button>
</form>
@endsection