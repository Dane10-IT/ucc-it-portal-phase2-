@extends('layouts.app')

@section('content')
<style>
  .admin-wrap { max-width: 900px; margin: 30px auto; padding: 0 16px; font-family: Arial, sans-serif; }
  .admin-card { background: #fff; border-radius: 12px; padding: 24px; box-shadow: 0 4px 14px rgba(0,0,0,0.08); }
  .admin-card h1 { margin: 0 0 8px; font-size: 28px; color: #0b3d91; }
  .admin-card p { color: #555; margin: 0 0 20px; }
  .admin-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 14px; }
  .admin-link { display: block; background: #0b3d91; color: #fff !important; text-decoration: none; padding: 18px 12px; border-radius: 10px; text-align: center; font-weight: bold; }
  .admin-link:hover { background: #08306e; }
  .admin-link span { display: block; font-weight: normal; font-size: 13px; opacity: 0.85; margin-top: 6px; }
  @media (max-width: 600px) { .admin-grid { grid-template-columns: 1fr; } }
</style>

<div class="admin-wrap">
  <div class="admin-card">
    <h1>Admin Dashboard</h1>
    <p>Welcome to the admin area.</p>

    <div class="admin-grid">
      <a class="admin-link" href="{{ route('admin.courses.index') ?? url('/admin/courses') }}">Manage Courses<span>View, add & edit courses</span></a>
      <a class="admin-link" href="{{ url('/admin/staff') }}">Manage Staff<span>View, add & edit staff</span></a>
      <a class="admin-link" href="{{ url('/admin/messages') }}">View Messages<span>See messages from users</span></a>
    </div>
  </div>
</div>
@endsection