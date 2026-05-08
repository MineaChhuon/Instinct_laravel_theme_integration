<?php

namespace App\Http\Controllers\Backends;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Doctor;

class DashboardController extends Controller
{
    public function index() {
        $doctorCount = Doctor::count();
        return view('backends.dashboard', compact('doctorCount'));
    }
}
