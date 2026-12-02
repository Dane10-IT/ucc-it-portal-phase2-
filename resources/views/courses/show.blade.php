@extends('layouts.app')

@section('content')

<div class="container">
<h1>{{ $course->name }}</h1>

<p>
<strong>Code:</strong>
{{ $course->code }}
</p>
<p>
<strong>Credits:</strong>
{{ $course->credits }}
</p>

<p>
<strong>Prerequisites:</strong>
{{ $course->prerequisites ?? 'None' }}
</p>

<p>
<strong>Description:</strong>
{{ $course->description }}
</p>

<a href="{{ route('courses.index') }}"
class="btn btn-secondary">
Back to Courses
</a>

</div>

@endsection
