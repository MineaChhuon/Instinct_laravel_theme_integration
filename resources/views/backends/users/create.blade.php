@extends('layouts.frontend')

@section('content')
    <!-- Page Title -->
    <div class="page-title">
        <div class="heading">
            <nav class="breadcrumbs">
                <div class="container">
                    <ol>
                        <li><a href="{{ route('backends.users.index') }}">Go to lists</a></li>
                        <li class="current">Create Form</li>
                    </ol>
                </div>
            </nav>
        </div>
        <div class="container">
            <h1>Add User</h1>

            <form action="{{ route('backends.users.store') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label for="name" class="form-label required">Name</label>
                    <input type="text" class="form-control" id="name" name="name" required>
                </div>
                <div class="mb-3">
                    <label for="email" class="form-label required">Email</label>
                    <input type="email" class="form-control" id="email" name="email" required>
                </div>
                <div class="mb-3">
                    <label for="password" class="form-label required">Password</label>

                    <div class="input-group">
                        <input type="password" class="form-control" id="password" name="password" required>

                        <span class="input-group-text" id="togglePassword" style="cursor: pointer;">
                            <i class="fa-solid fa-eye"></i>
                        </span>
                    </div>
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
                <button type="submit" class="btn btn-primary"><i class="fa-solid fa-floppy-disk"></i> Save</button>
                <a href="{{ route('backends.users.index') }}" class="btn btn-secondary">
                    <i class="fa-solid fa-x"></i> Cancel
                </a>
            </form>
        </div>
    </div><!-- End Page Title -->

    <script>
        const togglePassword = document.getElementById('togglePassword');
        const password = document.getElementById('password');

        togglePassword.addEventListener('click', function() {
            const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
            password.setAttribute('type', type);

            this.innerHTML = type === 'password' ?
                '<i class="fa-solid fa-eye"></i>' :
                '<i class="fa-solid fa-eye-slash"></i>';
        });
    </script>
@endsection
