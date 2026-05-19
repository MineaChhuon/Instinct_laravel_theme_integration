<?php

namespace App\Http\Controllers\Backends;

use App\Http\Controllers\Controller;
use App\Models\Doctor;
use Illuminate\Http\Request;

class DoctorController extends Controller
{
    // public function index() {
    //     $doctors = Doctor::orderBy('created_at', 'desc')->get();
    //     return view('backends.doctors.index', compact('doctors'));
    // }
    public function index(Request $request)
    {
        $query = Doctor::query();

        // Search
        if ($request->search) {
            $query->where('name', 'LIKE', '%'.$request->search.'%');
        }

        // Department
        if ($request->department) {
            $query->where('department', $request->department);
        }

        // Experience
        if ($request->experience) {
            $query->where('years_of_experience', '>=', $request->experience);
        }

        $doctors = $query->latest()->get();

        // AJAX
        if ($request->ajax()) {
            return response()->json($doctors);
        }

        // Dynamic dropdown data
        $departments = Doctor::select('department')
            ->distinct()
            ->pluck('department');

        $experiences = Doctor::select('years_of_experience')
            ->distinct()
            ->orderBy('years_of_experience')
            ->pluck('years_of_experience');

        return view('backends.doctors.index', compact('doctors', 'departments', 'experiences'));
    }

    public function create()
    {
        return view('backends.doctors.create');
    }

    public function store(Request $request)
    {
        Doctor::create($request->all());

        return redirect()->route('backends.doctors.index')
        ->with('success', 'Doctor has been created successfully');;
    }

    public function edit($id)
    {
        $doctor = Doctor::findOrFail($id);

        return view('backends.doctors.edit', compact('doctor'));
    }

    public function update(Request $request, $id)
    {
        $doctor = Doctor::findOrFail($id);
        $doctor->update($request->all());

        return redirect()->route('backends.doctors.index')
        ->with('success', 'Doctor has been updated successfully');
    }

    public function destroy($id)
    {
        $doctor = Doctor::findOrFail($id);
        $doctor->delete();

        return redirect()->route('backends.doctors.index')
        ->with('success', 'Doctor has been deleted successfully');
    }
}
