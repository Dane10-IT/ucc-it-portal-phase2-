@extends('layouts.app')

@section('content')
<div class="container">

    <h1>Courses</h1>
    <p>Total courses: {{ $courses->count() }}</p>
    @foreach($courses as $course)
        <div class="card mb-3 p-3">
            <h3>{{ $course->code }}</h3>
            <h4>{{ $course->name }}</h4>
            <p>Credits: {{ $course->credits }}</p>
            <p>{{ $course->description }}</p>

            <div>
                <a href="/courses/{{ $course->id }}" class="btn btn-primary">View Details</a>
            </div>
        </div>
    @endforeach

</div>
@endsection