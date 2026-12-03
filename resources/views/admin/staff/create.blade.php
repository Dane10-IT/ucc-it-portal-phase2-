@extends('layouts.app')

@section('content')

<div class="container">

    <h1>Add Staff Member</h1>

    <form action="{{ route('admin.staff.store') }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf

        <div>
            <label>Name</label>
            <input type="text"
                   name="name"
                   required>
        </div>

        <br>

        <div>
            <label>Position</label>
            <input type="text"
                   name="position"
                   required>
        </div>

        <br>

        <div>
            <label>Email</label>
            <input type="email"
                   name="email"
                   required>
        </div>

        <br>

        <div>
            <label>Phone</label>
            <input type="text"
                   name="phone"
                   required>
        </div>

        <br>

        <div>
            <label>Photo</label>
            <input type="file"
                   name="photo"
                   required>
            @error('photo')
                <p style="color: red;">{{ $message }}</p>
            @enderror
        </div>

        <br>

        <button type="submit">
            Add Staff Member
        </button>

    </form>

</div>

@endsection