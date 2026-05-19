@extends('layouts.frontend')

@vite(['resources/js/app.js'])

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
                    <h2>Doctor List</h2>
                    <div class="d-flex justify-content-between align-items-center mb-3">

                        <form method="GET" action="{{ route('backends.doctors.index') }}" class="mb-3">
                            <div class="row g-2">

                                <!-- Search by name -->
                                <div class="col-md-4">
                                    <input type="text" name="search" value="{{ request('search') }}"
                                        class="form-control" placeholder="Search name...">
                                </div>

                                <!-- Filter by department -->
                                <div class="col-md-3">
                                    <select name="department" class="form-control">
                                        <option value="">All Departments</option>
                                        @foreach ($departments as $dept)
                                            <option value="{{ $dept }}"
                                                {{ request('department') == $dept ? 'selected' : '' }}>
                                                {{ $dept }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <!-- Filter by experience -->
                                <div class="col-md-3">
                                    <select name="experience" class="form-control">
                                        <option value="">All Experience</option>
                                        @foreach ($experiences as $exp)
                                            <option value="{{ $exp }}"
                                                {{ request('experience') == $exp ? 'selected' : '' }}>
                                                {{ $exp }}+ Years
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <!-- Submit -->
                                <div class="col-md-2 d-flex gap-2">
                                    @php
                                        $hasFilter =
                                            request('search') || request('department') || request('experience');
                                    @endphp
                                    <button class="btn btn-outline-primary"><i class="fa-solid fa-magnifying-glass"></i>
                                    </button>

                                    @if ($hasFilter)
                                        <a href="{{ route('backends.doctors.index') }}" class="btn btn-outline-secondary">
                                            <i class="fa-solid fa-x"></i>
                                        </a>
                                    @endif
                                </div>

                            </div>
                        </form>

                        <a href="{{ route('backends.doctors.create') }}" class="btn btn-primary mb-3">
                            <i class="fa-solid fa-plus"></i> Add</a>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-bordered" style="min-width: 1200px;">
                            <thead>
                                <tr class="align-middle">
                                    <th>Profile</th>
                                    <th>Name</th>
                                    <th>Department</th>
                                    <th>Specialist</th>
                                    <th>Short Bio</th>
                                    <th>Years of Experience</th>
                                    <th>Phone</th>
                                    <th>Email</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody data-success="{{ session('success') }}" data-error="{{ session('error') }}">
                                @foreach ($doctors as $doctor)
                                    <tr class="align-middle">
                                        <td style="width: 120px;">
                                            <img src="{{ $doctor->profile }}" alt="{{ $doctor->name }}"
                                                class="img-fluid rounded"
                                                style="width: 100%; height: 80px; object-fit: cover; cursor: pointer;"
                                                data-bs-toggle="modal" data-bs-target="#modalDoctor{{ $doctor->id }}">
                                            <!-- Modal -->
                                            <div class="modal fade" id="modalDoctor{{ $doctor->id }}" tabindex="-1"
                                                aria-labelledby="exampleModalLabel" aria-hidden="true">
                                                <div class="modal-dialog">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h1 class="modal-title fs-5"
                                                                id="modalDoctorLabel{{ $doctor->id }}">Profile of:
                                                                {{ $doctor->name }}</h1>
                                                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                                aria-label="Close"></button>
                                                        </div>
                                                        <div class="modal-body">
                                                            <img src="{{ $doctor->profile }}" alt="{{ $doctor->name }}"
                                                                class="img-fluid">
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                        <td>{{ $doctor->name }}</td>
                                        <td>{{ $doctor->department }}</td>
                                        <td>{{ $doctor->specialist }}</td>
                                        <td>{{ $doctor->short_bio }}</td>
                                        <td>{{ $doctor->years_of_experience }}</td>
                                        <td>{{ $doctor->phone }}</td>
                                        <td>{{ $doctor->email }}</td>
                                        <td>
                                            <div class="d-flex justify-content-between align-items-center gap-2">
                                                <a
                                                    href="{{ route('backends.doctors.edit', $doctor->id) }}"class="btn btn-outline-warning btn-sm mb-3 py-2"><i
                                                        class="fa-solid fa-pen-to-square"></i></a>

                                                @can('delete')
                                                    <form action="{{ route('backends.doctors.destroy', $doctor->id) }}"
                                                        method="POST" style="display:inline-block;">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="button"
                                                            class="btn btn-outline-danger btn-sm py-2 delete-btn">
                                                            <i class="fa-solid fa-trash"></i>
                                                        </button>
                                                    </form>
                                                @endcan
                                            </div>


                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                </div>
            </div>

        </div>

    </section><!-- /Doctors Section -->
@endsection
