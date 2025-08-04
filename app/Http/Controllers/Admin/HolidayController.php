<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Holiday;

class HolidayController extends Controller
{
    public function index()
    {
        $holidays = Holiday::orderBy('date')->get();
        return view('admin.holidays.index', compact('holidays'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'date' => 'required|date|unique:holidays,date',
        ]);

        Holiday::create($request->only('name', 'date'));

        return redirect()->back()->with('success', 'Holiday added successfully.');
    }

    public function destroy($id)
    {
        Holiday::findOrFail($id)->delete();
        return redirect()->back()->with('success', 'Holiday deleted successfully.');
    }
}