<?php

namespace App\Http\Controllers;

use App\Models\Staff;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class StaffController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Public Directory
    |--------------------------------------------------------------------------
    */

    public function directory()
    {
        $staff = Staff::all();

        return view('staff.index', compact('staff'));
    }

    /*
    |--------------------------------------------------------------------------
    | Admin Staff List
    |--------------------------------------------------------------------------
    */

    public function index()
    {
        $staff = Staff::latest()->get();

        return view('admin.staff.index', compact('staff'));
    }

    /*
    |--------------------------------------------------------------------------
    | Create Staff Form
    |--------------------------------------------------------------------------
    */

    public function create()
    {
        return view('admin.staff.create');
    }

    /*
    |--------------------------------------------------------------------------
    | Store Staff
    |--------------------------------------------------------------------------
    */

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required',
            'position' => 'required',
            'email' => 'required|email',
            'phone' => 'required',
            'photo' => 'required|image|max:2048',
        ]);

        if ($request->hasFile('photo')) {
            $validated['photo'] = $request
                ->file('photo')
                ->store('staff', 'public');
        }

        Staff::create($validated);

        return redirect()
            ->route('admin.staff.index')
            ->with('success', 'Staff member added successfully.');
    }

    /*
    |--------------------------------------------------------------------------
    | Edit Staff
    |--------------------------------------------------------------------------
    */

    public function edit(Staff $staff)
    {
        return view('admin.staff.edit', compact('staff'));
    }

    /*
    |--------------------------------------------------------------------------
    | Update Staff
    |--------------------------------------------------------------------------
    */

    public function update(Request $request, Staff $staff)
    {
        $validated = $request->validate([
            'name' => 'required',
            'position' => 'required',
            'email' => 'required|email',
            'phone' => 'required',
            'photo' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('photo')) {

            if ($staff->photo) {
                Storage::disk('public')->delete($staff->photo);
            }

            $validated['photo'] = $request
                ->file('photo')
                ->store('staff', 'public');
        }

        $staff->update($validated);

        return redirect()
            ->route('admin.staff.index')
            ->with('success', 'Staff member updated successfully.');
    }

    /*
    |--------------------------------------------------------------------------
    | Delete Staff
    |--------------------------------------------------------------------------
    */

    public function destroy(Staff $staff)
    {
        if ($staff->photo) {
            Storage::disk('public')->delete($staff->photo);
        }

        $staff->delete();

        return redirect()
            ->route('admin.staff.index')
            ->with('success', 'Staff member deleted successfully.');
    }
}
