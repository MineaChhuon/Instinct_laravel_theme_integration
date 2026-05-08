@extends('layouts.frontend')

@section('title', 'Admin Site / Doctors / Edit Form')

@section('content')

    <!-- Page Title -->
    <div class="page-title">
        <div class="heading">
            <nav class="breadcrumbs">
        <div class="container">
          <ol>
            <li><a href="{{ route('backends.doctors.index') }}">Go to lists</a></li>
            <li class="current">Edit Form</li>
          </ol>
        </div>
      </nav>
        </div>
            <div class="container">
            <h1>Edit Doctor</h1>

                <form action="{{ route('backends.doctors.update', $doctor->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                        <label for="profile" class="form-label">Profile</label>
                        <input type="file" class="form-control" id="profile" name="profile" value="{{ $doctor->profile }}" required>
                    </div>
                    <div class="mb-3">
                        <label for="name" class="form-label">Name</label>
                        <input type="text" class="form-control" id="name" name="name" value="{{ $doctor->name }}" required>
                    </div>
                    <div class="mb-3">
                        <label for="department" class="form-label">Department</label>
                        <input type="text" class="form-control" id="department" name="department" value="{{ $doctor->department }}" required>
                    </div>
                    <div class="mb-3">
                        <label for="specialist" class="form-label">Specialist</label>
                        <input type="text" class="form-control" id="specialist" name="specialist" value="{{ $doctor->specialist }}" required>
                    </div>
                    <div class="mb-3">
                        <label for="short_bio" class="form-label">Short Bio</label>
                        <input type="text" class="form-control" id="short_bio" name="short_bio" value="{{ $doctor->short_bio }}" required>
                    </div>
                    <div class="mb-3">
                        <label for="years_of_experience" class="form-label">Years of Experience</label>
                        <input type="number" class="form-control" id="years_of_experience" name="years_of_experience" value="{{ $doctor->years_of_experience }}" required>
                    </div>
                    <div class="mb-3">
                        <label for="phone" class="form-label">Phone</label>
                        <input type="text" class="form-control" id="phone" name="phone" value="{{ $doctor->phone }}">
                    </div>
                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control" id="email" name="email" value="{{ $doctor->email }}">
                    </div>
                    <div class="mb-3">
                        <label for="linked_in" class="form-label">LinkedIn</label>
                        <input type="text" class="form-control" id="linked_in" name="linked_in" value="{{ $doctor->linked_in }}">
                    </div>
                    <button type="submit" class="btn btn-primary">Update</button>
                    <button type="button" class="btn btn-secondary"><a href="{{ route('backends.doctors.index') }}" class="text-white">Cancel</a></button>
                </form>
            </div>
    </div><!-- End Page Title -->
@endsection

