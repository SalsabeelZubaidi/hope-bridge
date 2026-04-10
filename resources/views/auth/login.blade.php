@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row align-items-center">
        <div class="col-lg-6 d-none d-lg-flex flex-column justify-content-center text-white p-5 rounded-start-4" style="background-color: #0d3b66; min-height: 600px;">
            <div class="text-center mb-5">
                <span class="display-1">💧</span>
            </div>
            <h2 class="fw-bold mb-4">Join a community that makes a difference</h2>
            <p class="lead text-white-50 mb-0">Every account brings us closer to a family in need. Whether you donate, apply, or verify — you matter here.</p>
        </div>
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm rounded-end-4" style="min-height: 600px;">
                <div class="card-body p-5 d-flex flex-column justify-content-center">
                    <div class="d-flex justify-content-between mb-4 pb-2 border-bottom">
                        <a href="{{ route('login') }}" class="text-dark fw-bold text-decoration-none border-bottom border-dark border-3 pb-2 px-3">Login</a>
                        <a href="{{ route('register') }}" class="text-secondary text-decoration-none border-bottom border-transparent pb-2 px-3">Register</a>
                    </div>

                    <h3 class="fw-bold mb-4">Welcome back</h3>
                    
                    <form method="POST" action="{{ route('login') }}">
                        @csrf
                        <div class="mb-3">
                            <label for="email" class="form-label text-secondary small text-uppercase tracking-widest fw-bold">Email address</label>
                            <input id="email" type="email" class="form-control form-control-lg @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autofocus placeholder="you@example.com">
                            @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-4">
                            <label for="password" class="form-label text-secondary small text-uppercase tracking-widest fw-bold">Password</label>
                            <input id="password" type="password" class="form-control form-control-lg @error('password') is-invalid @enderror" name="password" required>
                            @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                                <label class="form-check-label text-secondary" for="remember">Remember me</label>
                            </div>
                            @if (Route::has('password.request'))
                                <a class="text-primary text-decoration-none" href="{{ route('password.request') }}">Forgot password?</a>
                            @endif
                        </div>

                        <button type="submit" class="btn btn-primary btn-lg w-100 fw-bold">Login</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
