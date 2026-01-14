@extends('layouts.guest')

@section('content')
<div class="row no-gutters">

    <!-- LEFT BRAND -->
    <div class="col-md-5 d-none d-md-flex login-left align-items-center">
        <div class="p-5 text-center w-100">
            <i class="fas fa-building fa-4x mb-4"></i>
            <h3 class="font-weight-bold">Manajemen Asrama</h3>
            <p class="mt-3">
                Sistem pengelolaan penghuni dan kamar asrama
                secara terpusat, aman, dan efisien.
            </p>
        </div>
    </div>

    <!-- RIGHT FORM -->
    <div class="col-md-7 bg-white">
        <div class="p-5">

            <h4 class="text-gray-900 mb-1">Login Admin</h4>
            <p class="text-muted mb-4">Masuk untuk mengelola data asrama</p>

            @if (session('status'))
                <div class="alert alert-success">
                    {{ session('status') }}
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <!-- Email -->
                <div class="form-group">
                    <label class="small font-weight-bold">Email</label>
                    <div class="input-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text bg-white">
                                <i class="fas fa-envelope text-gray-400"></i>
                            </span>
                        </div>
                        <input type="email"
                               name="email"
                               class="form-control"
                               placeholder="admin@email.com"
                               value="{{ old('email') }}"
                               required autofocus>
                    </div>
                    @error('email')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <!-- Password -->
                <div class="form-group mt-3">
                    <label class="small font-weight-bold">Password</label>
                    <div class="input-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text bg-white">
                                <i class="fas fa-lock text-gray-400"></i>
                            </span>
                        </div>
                        <input type="password"
                               name="password"
                               class="form-control"
                               placeholder="••••••••"
                               required>
                    </div>
                    @error('password')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <!-- Remember -->
                <div class="form-group mt-3">
                    <div class="custom-control custom-checkbox">
                        <input type="checkbox" class="custom-control-input" id="remember" name="remember">
                        <label class="custom-control-label small" for="remember">
                            Remember Me
                        </label>
                    </div>
                </div>

                <!-- Button -->
                <button type="submit" class="btn btn-primary btn-block mt-4">
                    <i class="fas fa-sign-in-alt mr-2"></i> Login
                </button>

            </form>

        </div>
    </div>

</div>
@endsection
