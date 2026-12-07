@extends('layouts.app')

@section('content')
    <h2>Contact Us</h2>
    <p class="contact-intro">Questions about cellphone repairs, diagnostics, or tech gear? Send a message below.</p>

    @if(session('success'))
        <div class="alert-success">{{ session('success') }}</div>
    @endif

    @if($errors->any())
        <div class="alert-error">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form class="contact-form" action="{{ route('contact.store') }}" method="POST">
        @csrf

        <div class="form-grid">
            <div class="field">
                <label for="name">Name</label>
                <input id="name" type="text" name="name" required>
            </div>

            <div class="field">
                <label for="email">Email</label>
                <input id="email" type="email" name="email" required>
            </div>
        </div>

        <div class="field">
            <label for="subject">Subject</label>
            <input id="subject" type="text" name="subject" required>
        </div>

        <div class="field">
            <label for="message">Message</label>
            <textarea id="message" name="message" required></textarea>
        </div>

        <button type="submit" class="submit-btn">Send Message</button>
    </form>
@endsection