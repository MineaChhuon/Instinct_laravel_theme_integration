@extends('layouts.frontend')

@section('content')
    <!-- Page Title -->
    <div class="page-title">
        <div class="heading">
            <nav class="breadcrumbs">
                <div class="container">
                    <ol>
                        <li><a href="{{ route('backends.users.index') }}">Go to lists</a></li>
                        <li class="current">Edit Form</li>
                    </ol>
                </div>
            </nav>
        </div>
        <div class="container">
            <h1>Edit Users</h1>

            <form action="{{ route('backends.users.update', $user->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="mb-3">
                    <label for="name" class="form-label required">Name</label>
                    <input type="text" class="form-control" id="name" name="name" value="{{ $user->name }}"
                        required>
                </div>
                <div class="mb-3">
                    <label for="email" class="form-label required">Email</label>
                    <input type="email" class="form-control" id="email" name="email" value="{{ $user->email }}"
                        required>
                </div>
                <div class="mb-3">
                    <label for="role" class="form-label required">Role</label>

                    <select class="form-control" name="role" required>
                        @foreach (config('setting') as $key => $value)
                            <option value="{{ $value }}" @selected(old('role', $user->role ?? null) == $value)>

                                {{ ucfirst(strtolower(str_replace('ROLE_', '', $key))) }}

                            </option>
                        @endforeach
                    </select>
                </div>
                <button type="submit" class="btn btn-primary"><i class="fa-solid fa-floppy-disk"></i> Update</button>
                <a href="{{ route('backends.users.index') }}" class="btn btn-secondary">
                    <i class="fa-solid fa-x"></i> Cancel
                </a>
            </form>
        </div>
    </div><!-- End Page Title -->
@endsection
