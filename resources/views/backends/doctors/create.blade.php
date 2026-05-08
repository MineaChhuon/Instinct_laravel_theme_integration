@extends('layouts.frontend')

@section('title', 'Admin Site / Doctors / Create Form')

@section('content')

    <!-- Page Title -->
    <div class="page-title">
        <div class="heading">
            <nav class="breadcrumbs">
        <div class="container">
          <ol>
            <li><a href="{{ route('backends.doctors.index') }}">Go to lists</a></li>
            <li class="current">Create Form</li>
          </ol>
        </div>
      </nav>
    </div>
        <div class="container">
            <h1>Add Doctor</h1>

            <form action="{{ route('backends.doctors.store') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label for="profile" class="form-label">Change Profile</label>
                    <input type="file" class="form-control" id="profile" name="profile">
                </div>
                <div class="mb-3">
                    <label for="name" class="form-label">Name</label>
                    <input type="text" class="form-control" id="name" name="name" required>
                </div>
                <div class="mb-3">
                    <label for="department" class="form-label">Department</label>
                    <input type="text" class="form-control" id="department" name="department" required>
                </div>
                <div class="mb-3">
                    <label for="specialist" class="form-label">Specialist</label>
                    <input type="text" class="form-control" id="specialist" name="specialist" required>
                </div>
                <div class="mb-3">
                    <label for="short_bio" class="form-label">Short Bio</label>
                    <input type="text" class="form-control" id="short_bio" name="short_bio" required>
                </div>
                <div class="mb-3">
                    <label for="years_of_experience" class="form-label">Years of Experience</label>
                    <input type="number" class="form-control" id="years_of_experience" name="years_of_experience" required>
                </div>
                <div class="mb-3">
                    <label for="phone" class="form-label">Phone</label>
                    <input type="text" class="form-control" id="phone" name="phone">
                </div>
                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" class="form-control" id="email" name="email">
                </div>
                <div class="mb-3">
                    <label for="linked_in" class="form-label">LinkedIn</label>
                    <input type="text" class="form-control" id="linked_in" name="linked_in">
                </div>
                <button type="submit" class="btn btn-primary">Save</button>
                <button type="button" class="btn btn-secondary"><a href="{{ route('backends.doctors.index') }}" class="text-white">Cancel</a></button>
            </form>
        </div>
    </div><!-- End Page Title -->
@endsection
