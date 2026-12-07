@extends('layouts.app')

@section('title', 'Contact Us - TechFix')

@section('content')
    <h2>Contact Us</h2>

    @if ($errors->any())
        <div class="alert-error">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('contact.store') }}">
        @csrf

        <div>
            <label for="name">Name</label>
            <input id="name" type="text" name="name" value="{{ old('name') }}">
        </div>

        <div>
            <label for="email">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}">
        </div>

        <div>
            <label for="subject">Subject</label>
            <input id="subject" type="text" name="subject" value="{{ old('subject') }}">
        </div>

        <div>
            <label for="message">Message</label>
            <textarea id="message" name="message" rows="4">{{ old('message') }}</textarea>
        </div>

        <button type="submit">Send Message</button>
    </form>
@endsection