<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Staff;

class AdminStaffController extends Controller
{

    public function index()
    {
        $staff = Staff::all();
        return view('admin.staff.index', compact('staff'));
    }

    public function create()
    {
        return view('admin.staff.create');
    }

    public function store(Request $request)
    {
        Staff::create([
            'name' => $request->name,
            'rating' => $request->rating
        ]);

        return redirect()->route('admin.staff.index');
    }

    public function edit(Staff $staff)
    {
        return view('admin.staff.edit', compact('staff'));
    }

    public function update(Request $request, Staff $staff)
    {
        $staff->update([
            'name' => $request->name,
            'rating' => $request->rating
        ]);

        return redirect()->route('admin.staff.index');
    }

    public function destroy(Staff $staff)
    {
        $staff->delete();

        return back();
    }
}