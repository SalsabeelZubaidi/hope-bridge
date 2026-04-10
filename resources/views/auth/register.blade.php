@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row align-items-center">
        <!-- Sidebar -->
        <div class="col-lg-5 d-none d-lg-flex flex-column justify-content-center text-white p-5 rounded-start-4" style="background-color: #0d3b66; min-height: 700px;">
            <div class="text-center mb-5">
                <span class="display-3">💧</span>
            </div>
            <h2 class="fw-bold mb-4">Create your account</h2>
            <p class="lead text-white-50 mb-0">Join thousands already helping families in need.</p>
        </div>

        <!-- Form -->
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm rounded-end-4" style="min-height: 700px;">
                <div class="card-body p-5">
                    <div class="d-flex justify-content-between mb-4 pb-2 border-bottom">
                        <a href="{{ route('login') }}" class="text-secondary text-decoration-none border-bottom border-transparent pb-2 px-3">Login</a>
                        <a href="{{ route('register') }}" class="text-dark fw-bold text-decoration-none border-bottom border-dark border-3 pb-2 px-3">Register</a>
                    </div>

                    <form method="POST" action="{{ route('register') }}">
                        @csrf
                        
                        <div class="mb-4">
                            <label class="form-label text-secondary small text-uppercase tracking-widest fw-bold">I am joining as</label>
                            <div class="d-flex gap-3">
                                <div class="flex-fill">
                                    <input type="radio" class="btn-check" name="role" id="roleRequester" value="requester" checked>
                                    <label class="btn btn-outline-primary w-100 py-3 rounded-3" for="roleRequester">
                                        <div class="fw-bold">Applicant</div>
                                        <small>Request help</small>
                                    </label>
                                </div>
                                <div class="flex-fill">
                                    <input type="radio" class="btn-check" name="role" id="roleDonor" value="donor">
                                    <label class="btn btn-outline-primary w-100 py-3 rounded-3" for="roleDonor">
                                        <div class="fw-bold">Donor</div>
                                        <small>Give support</small>
                                    </label>
                                </div>
                                <div class="flex-fill">
                                    <input type="radio" class="btn-check" name="role" id="roleOrg" value="organization">
                                    <label class="btn btn-outline-primary w-100 py-3 rounded-3" for="roleOrg">
                                        <div class="fw-bold">Organization</div>
                                        <small>Manage cases</small>
                                    </label>
                                </div>
                            </div>
                        </div>

                        <div class="mb-3 d-none" id="organizationFields">
                            <label for="org_name" class="form-label text-secondary small fw-bold">Organization Name</label>
                            <input id="org_name" type="text" class="form-control form-control-lg @error('org_name') is-invalid @enderror" name="org_name" value="{{ old('org_name') }}" placeholder="e.g. Global Charities">
                            @error('org_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-3" id="applicantFields">
                            <label for="req_org_id" class="form-label text-secondary small fw-bold">Affiliated Organization</label>
                            <select name="req_org_id" id="req_org_id" class="form-select form-select-lg @error('req_org_id') is-invalid @enderror" required>
                                <option value="">-- Select Organization --</option>
                                @foreach($organizations as $org)
                                    <option value="{{ $org->id }}" {{ old('req_org_id') == $org->id ? 'selected' : '' }}>{{ $org->name }}</option>
                                @endforeach
                            </select>
                            @error('req_org_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <script>
                            document.addEventListener('DOMContentLoaded', function() {
                                document.querySelectorAll('input[name="role"]').forEach(function(radio) {
                                    radio.addEventListener('change', function() {
                                        if (this.value === 'organization') {
                                            document.getElementById('organizationFields').classList.remove('d-none');
                                            document.getElementById('org_name').setAttribute('required', 'required');
                                        } else {
                                            document.getElementById('organizationFields').classList.add('d-none');
                                            document.getElementById('org_name').removeAttribute('required');
                                        }

                                        if (this.value === 'requester') {
                                            document.getElementById('applicantFields').classList.remove('d-none');
                                            document.getElementById('req_org_id').setAttribute('required', 'required');
                                        } else {
                                            document.getElementById('applicantFields').classList.add('d-none');
                                            document.getElementById('req_org_id').removeAttribute('required');
                                        }
                                    });
                                });
                            });
                        </script>

                        <div class="mb-3">
                            <label for="name" class="form-label text-secondary small fw-bold">Full Name</label>
                            <input id="name" type="text" class="form-control form-control-lg @error('name') is-invalid @enderror" name="name" value="{{ old('name') }}" required placeholder="e.g. Ahmad Al-Hassan">
                            @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-3">
                            <label for="email" class="form-label text-secondary small fw-bold">Email address</label>
                            <input id="email" type="email" class="form-control form-control-lg @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required placeholder="you@example.com">
                            @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="password" class="form-label text-secondary small fw-bold">Password</label>
                                <input id="password" type="password" class="form-control form-control-lg @error('password') is-invalid @enderror" name="password" required>
                                @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6 mb-4">
                                <label for="password_confirmation" class="form-label text-secondary small fw-bold">Confirm Password</label>
                                <input id="password_confirmation" type="password" class="form-control form-control-lg" name="password_confirmation" required>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary btn-lg w-100 fw-bold">Create Account</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
