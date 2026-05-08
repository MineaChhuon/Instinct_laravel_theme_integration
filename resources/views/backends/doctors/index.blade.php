@extends('layouts.frontend')

{{-- @section('title', 'Admin Site / Doctors') --}}

@section('content')

    <!-- Page Title -->
    <div class="page-title">
      <div class="heading">
        <div class="container">
          <div class="row d-flex justify-content-center text-center">
            <div class="col-lg-8">
              <h1 class="heading-title">Doctors</h1>
            </div>
          </div>
        </div>
      </div>
      <nav class="breadcrumbs">
        <div class="container">
          <ol>
            <li><a href="index.html">Backends</a></li>
            <li class="current">Doctor</li>
          </ol>
        </div>
      </nav>
    </div><!-- End Page Title -->

    <!-- Doctors Section -->
    <section id="doctors" class="doctors section">

      <div class="container" data-aos="fade-up" data-aos-delay="100">

        <div class="row gy-4">
            <div class="col-md-3" data-aos="fade-up" data-aos-delay="100">
              @include('includes.backends_sidebar')
            </div>

            <div class="col-md-9" data-aos="fade-up" data-aos-delay="100">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h2>Doctor List</h2>

                    <a href="{{ route('backends.doctors.create') }}" class="btn btn-primary mb-3">Add Doctor</a>
                </div>

                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Department</th>
                            <th>Specialist</th>
                            <th>Short Bio</th>
                            <th>Years of Experience</th>
                            <th>Phone</th>
                            <th>Email</th>
                            {{-- <th>LinkedIn</th> --}}
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($doctors as $doctor)
                        <tr>
                            <td>{{ $doctor->name }}</td>
                            <td>{{ $doctor->department }}</td>
                            <td>{{ $doctor->specialist }}</td>
                            <td>{{ $doctor->short_bio }}</td>
                            <td>{{ $doctor->years_of_experience }}</td>
                            <td>{{ $doctor->phone }}</td>
                            <td>{{ $doctor->email }}</td>
                            {{-- <td>{{ $doctor->linked_in }}</td> --}}
                            <td>
                                <div class="d-flex justify-content-between align-items-center">
                                    <a href="{{ route('backends.doctors.edit', $doctor->id) }}"class="btn btn-sm btn-warning">Edit</a>

                                    <form action="{{ route('backends.doctors.destroy', $doctor->id) }}" method="POST" style="display:inline-block;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</button>
                                    </form>
                                </div>


                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

      </div>

    </section><!-- /Doctors Section -->
@endsection
