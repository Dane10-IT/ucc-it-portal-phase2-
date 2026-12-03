<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    // USER SIDE - list all courses
    public function index()
    {
        $courses = Course::all();
        return view('courses.index', compact('courses'));
    }

    // USER SIDE - details page with route model binding
    public function show(Course $course)
    {
        return view('courses.show', compact('course'));
    }

    // ADMIN SIDE - list
    public function adminIndex()
    {
        $courses = Course::all();
        return view('admin.courses.index', compact('courses'));
    }

    // ADMIN SIDE - show add form - THIS WAS MISSING
    public function create()
    {
        return view('admin.courses.create');
    }

    // ADMIN SIDE - save new course - THIS WAS MISSING
    public function store(Request $request)
    {
        $validated = $request->validate([
            'code' => 'required|string|max:20|unique:courses,code',
            'name' => 'required|string|max:255',
            'credits' => 'required|integer|min:1',
            'prerequisites' => 'nullable|string|max:255',
            'description' => 'required|string',
        ]);

        Course::create($validated);

        return redirect()->route('admin.courses.index')->with('success', 'Course added successfully!');
    }

    // ADMIN SIDE - show edit form
    public function edit(Course $course)
    {
        return view('admin.courses.edit', compact('course'));
    }

    // ADMIN SIDE - update course
    public function update(Request $request, Course $course)
    {
        $validated = $request->validate([
            'code' => 'required|string|max:20|unique:courses,code,' . $course->id,
            'name' => 'required|string|max:255',
            'credits' => 'required|integer|min:1',
            'prerequisites' => 'nullable|string|max:255',
            'description' => 'required|string',
        ]);

        $course->update($validated);

        return redirect()->route('admin.courses.index')->with('success', 'Course updated successfully!');
    }

    // ADMIN SIDE - delete course
    public function destroy(Course $course)
    {
        $course->delete();

        return redirect()->route('admin.courses.index')->with('success', 'Course deleted successfully!');
    }
}