
@extends('layouts.app')

@section('content')

<h1>Edit Staff Member</h1>

<form action="{{ route('admin.staff.update', $staff->id) }}"
method="POST"
enctype="multipart/form-data">

@csrf
@method('PUT')

<p>
<label>Name</label><br>
<input type="text"
name="name"
value="{{ $staff->name }}"
required>
</p>

<p>
<label>Position</label><br>
<input type="text"
name="position"
value="{{ $staff->position }}"
required>
</p>

<p>
<label>Email</label><br>
<input type="email"
name="email"
value="{{ $staff->email }}"
required>
</p>

<p>
<label>Phone</label><br>
<input type="text"
name="phone"
value="{{ $staff->phone }}"
required>
</p>

<p>
<label>New Photo (Optional)</label><br>
<input type="file" name="photo">
</p>

<button type="submit">
Update Staff Member
</button>

</form>

@endsection