<?php

namespace App\Http\Controllers\Backends;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Doctor;

class DoctorController extends Controller
{
    public function index() {
        $doctors = Doctor::orderBy('created_at', 'desc')->get();
        return view('backends.doctors.index', compact('doctors'));
    }

    public function create() {
        return view('backends.doctors.create');
    }

    public function store(Request $request) {
        Doctor::create($request->all());
        return redirect()->route('backends.doctors.index');
    }

    public function edit($id) {
        $doctor = Doctor::findOrFail($id);
        return view('backends.doctors.edit', compact('doctor'));
    }

    public function update(Request $request, $id) {
        $doctor = Doctor::findOrFail($id);
        $doctor->update($request->all());
        return redirect()->route('backends.doctors.index');
    }

    public function destroy($id) {
        $doctor = Doctor::findOrFail($id);
        $doctor->delete();
        return redirect()->route('backends.doctors.index');
    }
}
