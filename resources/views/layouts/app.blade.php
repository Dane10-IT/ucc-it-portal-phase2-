<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>UCC IT Portal</title>
@vite(['resources/css/app.css','resources/js/app.js'])
@PwaHead
</head>
<body class="bg-gray-50 text-gray-900">

<nav class="bg-white shadow">
  <div class="max-w-7xl mx-auto px-4 py-3 flex flex-col md:flex-row md:items-center md:justify-between gap-3">
    <a href="/" class="font-bold text-lg">UCC IT Portal</a>

    <div class="flex flex-col md:flex-row gap-2 md:gap-6 text-sm">
      <a href="/">Home</a>
      <a href="/staff">Faculty/Staff</a>
      <a href="/courses">Courses</a>
      <a href="/admissions">Admissions</a>
      <a href="/social">Social Media</a>
      <a href="/contact">Contact HOD</a>

      @guest
        <a href="/login" class="font-semibold">Admin Login</a>
      @else
        <a href="/dashboard" class="font-semibold">Dashboard</a>
        <form method="POST" action="/logout" class="inline">
          @csrf
          <button type="submit" class="font-semibold">Log Out</button>
        </form>
      @endguest
    </div>
  </div>
</nav>

<main class="max-w-7xl mx-auto px-4 py-6">
  @yield('content')
</main>

<a href="mailto:hod@ucc.edu.jm" class="fab">✉</a>
@RegisterServiceWorkerScript
</body>
</html>
