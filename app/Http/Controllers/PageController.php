<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Doctor;

class PageController extends Controller
{
    public function home() {
        return view('pages.home');
    }

    public function about() {
        return view('pages.about');
    }

    public function departments() {
        return view('pages.departments');
    }

    public function services() {
        return view('pages.services');
    }

    public function contact() {
        return view('pages.contact');
    }

    public function doctors() {
        $doctors = Doctor::get();
        return view('pages.doctors', [
            'doctors' => $doctors
        ]);
    }
}
