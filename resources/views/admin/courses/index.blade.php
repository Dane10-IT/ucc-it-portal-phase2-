@extends('layouts.app')

@section('content')
<div>
  <h1>Manage Courses</h1>

  <a href="{{ url('/admin/courses/create') }}">+ Add Course</a>
  <br><br>

  @if($courses->count() == 0)
    <p>No courses found yet.</p>
  @else
    <table border="1" cellpadding="10" cellspacing="0" style="border-collapse: collapse; width: 100%;">
      <tr>
        <th style="text-align: left;">Title</th>
        <th style="text-align: left;">Code</th>
        <th style="text-align: left;">Actions</th>
      </tr>
      @foreach($courses as $course)
        <tr>
          <td>{{ $course->title ?? $course->name ?? 'Untitled' }}</td>
          <td>{{ $course->code ?? '-' }}</td>
          <td>
            <a href="{{ url('/admin/courses/' . $course->id . '/edit') }}">Edit</a>
            |
            <form action="{{ url('/admin/courses/' . $course->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Delete this course?');">
              @csrf
              @method('DELETE')
              <button type="submit">Delete</button>
            </form>
          </td>
        </tr>
      @endforeach
    </table>
  @endif

  <br>
  <a href="{{ url('/admin/dashboard') }}">← Back to Dashboard</a>
</div>
@endsection