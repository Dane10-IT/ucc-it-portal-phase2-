@extends('layouts.app')

@section('content')

<div class="container">

    <h2>Contact the HOD</h2>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <form method="POST"
          action="{{ route('messages.store') }}">

        @csrf

        <label>Name:</label><br>

        <input
            type="text"
            name="name"
            value="{{ old('name') }}"
        >

        <span class="text-danger">
            @error('name')
                {{ $message }}
            @enderror
        </span>

        <br><br>

        <label>Email:</label><br>

        <input
            type="email"
            name="email"
            value="{{ old('email') }}"
        >

        <span class="text-danger">
            @error('email')
                {{ $message }}
            @enderror
        </span>

        <br><br>

        <label>Subject:</label><br>

        <input
            type="text"
            name="subject"
            value="{{ old('subject') }}"
        >

        <span class="text-danger">
            @error('subject')
                {{ $message }}
            @enderror
        </span>

        <br><br>

        <label>Message:</label><br>

        <textarea
            name="message"
            rows="5"
            cols="40">{{ old('message') }}</textarea>

        <span class="text-danger">
            @error('message')
                {{ $message }}
            @enderror
        </span>

        <br><br>

        <button type="submit">
            Send Message
        </button>

    </form>

</div>

@endsection