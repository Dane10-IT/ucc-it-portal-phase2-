@extends('layouts.app')

@section('content')

<h1>Faculty / Staff Directory</h1>

<div class="staff-container">

    @foreach($staff as $member)

        <div class="staff-card">

            <img
                src="{{ asset('uploads/'.$member->photo) }}"
                alt="{{ $member->name }}"
                width="200"
            >

            <h3>{{ $member->name }}</h3>

            <p>
                <strong>Position:</strong>
                {{ $member->position }}
            </p>

            <p>
                <strong>Phone:</strong>
                {{ $member->phone }}
            </p>

            <p>
                <strong>Email:</strong>
                {{ $member->email }}
            </p>

            <a href="tel:{{ $member->phone }}">
                📞 Call
            </a>

            <br><br>

            <a href="mailto:{{ $member->email }}">
                ✉ Email
            </a>

            <br><br>

            <a href="{{ route('admin.staff.edit', $member->id) }}">
                Edit
            </a>

            <br><br>

            <form action="{{ route('admin.staff.destroy', $member->id) }}"
                  method="POST">

                @csrf
                @method('DELETE')

                <button type="submit">
                    Delete
                </button>

            </form>

        </div>

        <hr>

    @endforeach

</div>

@endsection