@extends('layouts.app')

@section('content')
<h2>Contact Us</h2>

@if(session('success'))
    <p>{{ session('success') }}</p>
@endif

<form method="POST" action="/contact">
    @csrf

    <label>Name:</label><br>
    <input type="text" name="name" value="{{ old('name') }}">
    <span>{{ $errors->first('name') }}</span>

    <br><br>

    <label>Email:</label><br>
    <input type="email" name="email" value="{{ old('email') }}">
    <span>{{ $errors->first('email') }}</span>

    <br><br>

    <label>Subject:</label><br>
    <input type="text" name="subject" value="{{ old('subject') }}">
    <span>{{ $errors->first('subject') }}</span>

    <br><br>

    <label>Message:</label><br>
    <textarea name="message" rows="5" cols="40">{{ old('message') }}</textarea>
    <span>{{ $errors->first('message') }}</span>

    <br><br>

    <button type="submit">Send Message</button>
</form>
@endsection