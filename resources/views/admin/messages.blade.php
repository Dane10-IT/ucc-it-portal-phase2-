@extends('layouts.app')

@section('content')

<div class="container">

    <a href="{{ route('admin.dashboard') }}"
       class="btn btn-secondary mb-3">
        ← Back to Admin Dashboard
    </a>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <h1>Messages</h1>

    @foreach($messages as $message)

        <div class="card mb-3 p-3">

            <h5>{{ $message->subject }}</h5>

            <p>
                <strong>Name:</strong>
                {{ $message->name }}
            </p>

            <p>
                <strong>Email:</strong>
                {{ $message->email }}
            </p>

            <p>
                {{ $message->message }}
            </p>

        </div>

    @endforeach

</div>

@endsection