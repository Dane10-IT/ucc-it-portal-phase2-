@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Edit Course</h2>

    <form action="{{ route('admin.courses.update', $course->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Course Code</label>
            <input type="text" name="code" class="form-control" value="{{ $course->code }}" required>
        </div>

        <div class="mb-3">
            <label>Course Title</label>
            <input type="text" name="title" class="form-control" value="{{ $course->title }}" required>
        </div>

        <div class="mb-3">
            <label>Description</label>
            <textarea name="description" class="form-control">{{ $course->description }}</textarea>
        </div>

        <div class="mb-3">
            <label>Credits</label>
            <input type="number" name="credits" class="form-control" value="{{ $course->credits }}">
        </div>

        <div class="mb-3">
            <label>Semester</label>
            <input type="text" name="semester" class="form-control" value="{{ $course->semester }}">
        </div>

        <button type="submit" class="btn btn-primary">Update Course</button>
        <a href="{{ route('admin.courses.index') }}" class="btn btn-secondary">Cancel</a>
    </form>
</div>
@endsection