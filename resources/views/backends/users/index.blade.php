@extends('layouts.frontend')

@vite(['resources/js/app.js'])

@section('content')
    <!-- Page Title -->
    <div class="page-title">
        <div class="heading">
            <div class="container">
                <div class="row d-flex justify-content-center text-center">
                    <div class="col-lg-8">
                        <h1 class="heading-title">Users</h1>
                    </div>
                </div>
            </div>
        </div>
        <nav class="breadcrumbs">
            <div class="container">
                <ol>
                    <li><a href="index.html">Backends</a></li>
                    <li class="current">Users</li>
                </ol>
            </div>
        </nav>
    </div><!-- End Page Title -->

    <!-- Users Section -->
    <section id="users" class="users section">

        <div class="container" data-aos="fade-up" data-aos-delay="100">

            <div class="row gy-4">
                <div class="col-md-3" data-aos="fade-up" data-aos-delay="100">
                    @include('includes.backends_sidebar')
                </div>

                <div class="col-md-9" data-aos="fade-up" data-aos-delay="100">
                    <h2>User List</h2>
                    <div class="d-flex justify-content-between align-items-center mb-3">

                        <form method="GET" action="{{ route('backends.users.index') }}" class="mb-3 w-75">
                            <div class="row g-2">

                                <!-- Search by name -->
                                <div class="col-md-4">
                                    <input type="text" name="search" value="{{ request('search') }}"
                                        class="form-control" placeholder="Search name...">
                                </div>

                                <!-- Filter by role -->
                                <div class="col-md-3">
                                    <select name="role" class="form-control">
                                        <option value="">All Roles</option>
                                        @foreach ($roles as $role)
                                            <option value="{{ $role }}"
                                                {{ request('role') == $role ? 'selected' : '' }}>
                                                {{ $role }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <!-- Submit -->
                                <div class="col-md-2 d-flex gap-2">
                                    @php
                                        $hasFilter = request('search') || request('role');
                                    @endphp
                                    <button class="btn btn-outline-primary"><i class="fa-solid fa-magnifying-glass"></i>
                                    </button>

                                    @if ($hasFilter)
                                        <a href="{{ route('backends.users.index') }}" class="btn btn-outline-secondary">
                                            <i class="fa-solid fa-x"></i>
                                        </a>
                                    @endif
                                </div>

                            </div>
                        </form>

                        <a href="{{ route('backends.users.create') }}" class="btn btn-primary mb-3">
                            <i class="fa-solid fa-plus"></i> Add</a>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-bordered" style="min-width: 800px;">
                            <thead>
                                <tr class="align-middle">
                                    <th>No.</th>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Role</th>
                                    <th>Created At</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            @php
                                $roles = [
                                    'admin' => 'bg-danger',
                                    'staff' => 'bg-warning text-dark',
                                    'user' => 'bg-secondary',
                                ];
                            @endphp
                            <tbody data-success="{{ session('success') }}" data-error="{{ session('error') }}">
                                @foreach ($users as $user)
                                    <tr class="align-middle">
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $user->name }}</td>
                                        <td>{{ $user->email }}</td>
                                        <td class="text-center align-middle">
                                            <span class="badge {{ $roles[$user->role] ?? 'bg-secondary' }}">
                                                {{ ucfirst($user->role) }}
                                            </span>
                                        </td>
                                        <td>{{ $user->created_at->format('d-M-Y') }}</td>
                                        <td>
                                            <div class="d-flex justify-content-center align-items-center gap-2">

                                                <a href="{{ route('backends.users.edit', $user->id) }}"
                                                    class="btn btn-outline-warning btn-sm mb-3 py-2">
                                                    <i class="fa-solid fa-pen-to-square"></i>
                                                </a>

                                                @can('delete')
                                                    <form action="{{ route('backends.users.destroy', $user->id) }}"
                                                        method="POST" class="d-inline">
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
                    <div class="d-flex justify-content-between align-items-center">
                        <h5></h5>
                        <span class="text-muted small">Total: {{ $users->count() }}</span>
                    </div>

                </div>
            </div>

        </div>

    </section><!-- /Users Section -->
@endsection
