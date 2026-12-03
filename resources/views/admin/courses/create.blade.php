@extends('layouts.app')

@section('content')
<div class="container">
    <a href="{{ route('admin.courses.index') }}" class="btn btn-secondary mb-3">← Back to Courses</a>

    <h1>Add Course</h1>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.courses.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label>Code</label>
            <input type="text" name="code" class="form-control" value="{{ old('code') }}" required>
        </div>

        <div class="mb-3">
            <label>Name</label>
            <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
        </div>

        <div class="mb-3">
            <label>Credits</label>
            <input type="number" name="credits" class="form-control" value="{{ old('credits') }}" required>
        </div>

        <div class="mb-3">
            <label>Prerequisites</label>
            <input type="text" name="prerequisites" class="form-control" value="{{ old('prerequisites') }}">
        </div>

        <div class="mb-3">
            <label>Description</label>
            <textarea name="description" class="form-control" rows="4" required>{{ old('description') }}</textarea>
        </div>

        <button type="submit" class="btn btn-primary">Save Course</button>
    </form>
</div>
@endsection
