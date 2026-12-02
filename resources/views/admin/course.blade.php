@extends('layouts.app')

@section('content')
<div class="container">

    <h1 class="mb-2">Our Courses</h1>
    <p class="text-muted mb-4">Browse all courses offered by the department.</p>

    {{-- Search --}}
    <form method="GET" action="{{ route('courses.index') }}" class="row g-2 mb-4">
        <div class="col-md-10">
            <input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="Search by course name or code...">
        </div>
        <div class="col-md-2">
            <button type="submit" class="btn btn-primary w-100">Search</button>
        </div>
    </form>

    @if($courses->isEmpty())
        <div class="alert alert-info">No courses found.</div>
    @else
        <div class="row">
            @foreach($courses as $course)
            <div class="col-md-4 mb-4">
                <div class="card h-100">
                    <div class="card-body">
                        <span class="badge bg-primary mb-2">{{ $course->code }}</span>
                        <h5 class="card-title">{{ $course->name }}</h5>
                        <p class="card-text">{{ $course->description }}</p>
                        <p class="mb-1"><strong>Credits:</strong> {{ $course->credits }}</p>
                        <p class="mb-3">
                            <strong>Prerequisite:</strong>
                            {{ $course->prerequisites ?? 'None' }}
                        </p>
                        <a href="{{ route('courses.show', $course->id) }}" class="btn btn-outline-primary w-100">View Course</a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        <div class="mt-3">
            {{ $courses->links() }}
        </div>
    @endif

</div>
@endsection