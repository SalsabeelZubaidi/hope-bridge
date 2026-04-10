@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row align-items-center mb-5">
        <div class="col-lg-6">
            <span class="badge bg-success bg-opacity-25 text-success mb-3 px-3 py-2 rounded-pill">Trusted Charity Platform</span>
            <h1 class="display-4 fw-bold mb-4" style="color: #0d3b66;">Bring Hope to Families in Need</h1>
            <p class="lead text-secondary mb-4">A trusted platform connecting compassionate donors with beneficiaries, ensuring your contributions of funds or clothing directly reach those who need them most.</p>
            <div class="d-flex gap-3">
                <a href="{{ route('cases.index') }}" class="btn btn-primary btn-lg px-4">Donate Now</a>
                <a href="{{ route('cases.index') }}" class="btn btn-outline-primary btn-lg px-4">View Cases</a>
            </div>
            
            <div class="row mt-5">
                <div class="col-md-4">
                    <h3 class="h4 font-weight-bold text-primary">1,250+</h3>
                    <p class="text-secondary small">Families Helped</p>
                </div>
                <div class="col-md-4">
                    <h3 class="h4 font-weight-bold text-success">$85,000</h3>
                    <p class="text-secondary small">Donations Collected</p>
                </div>
                <div class="col-md-4">
                    <h3 class="h4 font-weight-bold text-warning">620</h3>
                    <p class="text-secondary small">Clothing Delivered</p>
                </div>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="rounded-4 overflow-hidden shadow" style="height: 400px;">
                <img src="{{ asset('images/delivering_help.png') }}" alt="Delivering Help" class="w-100 h-100" style="object-fit: cover;">
            </div>
        </div>
    </div>

    <!-- How it works -->
    <div class="text-center py-5">
        <h6 class="text-secondary tracking-widest text-uppercase">How It Works</h6>
        <h2 class="fw-bold mb-5" style="color: #0d3b66;">Simple. Verified. Transparent.</h2>
        <div class="row g-4 text-start">
            <div class="col-md-3">
                <div class="badge bg-primary text-white rounded-circle p-3 mb-3 fs-5">1</div>
                <h5>Submit Request</h5>
                <p class="text-secondary small">Applicants describe their needs and upload documentation.</p>
            </div>
            <div class="col-md-3">
                <div class="badge bg-success text-white rounded-circle p-3 mb-3 fs-5">2</div>
                <h5>Field Verification</h5>
                <p class="text-secondary small">Agents visit families and verify case details on the ground.</p>
            </div>
            <div class="col-md-3">
                <div class="badge bg-warning text-white rounded-circle p-3 mb-3 fs-5">3</div>
                <h5>Admin Approval</h5>
                <p class="text-secondary small">Admins review reports and prioritize cases by urgency.</p>
            </div>
            <div class="col-md-3">
                <div class="badge bg-info text-white rounded-circle p-3 mb-3 fs-5">4</div>
                <h5>Donors Contribute</h5>
                <p class="text-secondary small">Donors give money or clothes directly to matched cases.</p>
            </div>
        </div>
    </div>

    <!-- Urgent Cases -->
    <div class="py-5">
        <div class="d-flex justify-content-between align-items-end mb-4">
            <div>
                <h6 class="text-secondary tracking-widest text-uppercase">Urgent Cases</h6>
                <h2 class="fw-bold mb-0" style="color: #0d3b66;">Families that need help now</h2>
            </div>
            <a href="{{ route('cases.index') }}" class="text-primary text-decoration-none">View all cases &rarr;</a>
        </div>
        
        <div class="row g-4">
            @forelse($urgentCases as $case)
            <div class="col-md-4">
                <div class="card h-100 p-0 overflow-hidden">
                    <div class="card-header bg-{{ $case->urgency === 'high' ? 'danger' : ($case->urgency === 'medium' ? 'warning' : 'success') }} bg-opacity-10 border-0 pt-3 pb-4 px-4">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="badge bg-white text-success border border-success"><i class="bi bi-check-circle"></i> Verified</span>
                            <span class="badge bg-{{ $case->urgency === 'high' ? 'danger' : ($case->urgency === 'medium' ? 'warning' : 'success') }} text-white text-capitalize">{{ $case->urgency }} Priority</span>
                        </div>
                        <div class="text-center py-4">
                            <span class="display-4 text-secondary">👤</span>
                        </div>
                    </div>
                    <div class="card-body px-4 pt-4">
                        <div class="d-flex gap-2 mb-3">
                            <span class="badge bg-light text-success border">{{ $case->category }}</span>
                        </div>
                        <h5 class="card-title fw-bold">{{ $case->title }}</h5>
                        <p class="card-text text-secondary small text-truncate">{{ $case->description }}</p>
                        
                        @if($case->monetary_goal > 0)
                        <div class="mt-4">
                            <div class="d-flex justify-content-between small text-secondary mb-1">
                                <span>Progress</span>
                                <span>{{ round(($case->monetary_collected / $case->monetary_goal) * 100) }}%</span>
                            </div>
                            <div class="progress" style="height: 6px;">
                                <div class="progress-bar bg-success" role="progressbar" style="width: {{ ($case->monetary_collected / $case->monetary_goal) * 100 }}%"></div>
                            </div>
                        </div>
                        @endif
                    </div>
                    <div class="card-footer bg-white border-0 px-4 pb-4 pt-0">
                        <div class="row g-2">
                            <div class="col-8">
                                <a href="{{ route('cases.show', $case) }}" class="btn btn-{{ $case->category == 'money' ? 'success' : 'primary' }} w-100">Donate {{ ucfirst($case->category) }}</a>
                            </div>
                            <div class="col-4">
                                <a href="{{ route('cases.show', $case) }}" class="btn btn-light w-100 text-secondary">Details</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12 text-center py-5">
                <p class="text-muted">No urgent cases at the moment. Thank you for your support!</p>
            </div>
            @endforelse
        </div>
    </div>
    <!-- Voices from our community -->
    <div class="py-5 text-center mt-4 border-top">
        <h6 class="text-secondary tracking-widest text-uppercase">Stories</h6>
        <h2 class="fw-bold mb-5" style="color: #0d3b66;">Voices from our community</h2>
        
        <div class="row g-4 text-start justify-content-center">
            @forelse($feedbacks as $feedback)
            <div class="col-md-4">
                <div class="card h-100 border-0 p-3" style="background-color: {{ $loop->iteration == 2 ? '#e8f5e9' : '#fff' }}; {{ $loop->iteration != 2 ? 'box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);' : '' }}">
                    <div class="card-body p-4 d-flex flex-column">
                        <div class="mb-3 text-{{ $loop->iteration == 2 ? 'success' : 'primary' }}">
                            <span class="fs-1 fw-bold" style="font-family: serif;">"</span>
                        </div>
                        <p class="card-text flex-grow-1 text-secondary mb-4" style="line-height: 1.8;">{{ $feedback->message }}</p>
                        
                        <div class="d-flex align-items-center mt-auto">
                            @php
                                $initials = collect(explode(' ', $feedback->user->name))->map(fn($n) => substr($n, 0, 1))->take(2)->implode('');
                            @endphp
                            <div class="rounded-circle d-flex align-items-center justify-content-center fw-bold me-3 text-{{ $loop->iteration == 2 ? 'success' : 'primary' }}" 
                                 style="width: 45px; height: 45px; background-color: {{ $loop->iteration == 2 ? '#c8e6c9' : '#e3f2fd' }};">
                                {{ strtoupper($initials) }}
                            </div>
                            <div>
                                <h6 class="mb-0 fw-bold">{{ $feedback->user->name }}</h6>
                                <small class="text-secondary">{{ $feedback->role_description ?? ucfirst($feedback->user->role) }}</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12 text-center text-muted py-4">
                <p>No feedback provided yet. Be the first to share your experience!</p>
            </div>
            @endforelse
        </div>

        @auth
        <div class="mt-5 text-center">
            <button type="button" class="btn btn-outline-primary px-4 py-2 rounded-pill" data-bs-toggle="modal" data-bs-target="#feedbackModal">
                Write a Review
            </button>
        </div>
        @endauth
    </div>
</div>

<!-- Feedback Modal -->
@auth
<div class="modal fade text-start" id="feedbackModal" tabindex="-1" aria-labelledby="feedbackModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header border-0 pb-0">
        <h5 class="modal-title fw-bold" id="feedbackModalLabel">Share your experience</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form action="{{ route('feedbacks.store') }}" method="POST">
          @csrf
          <div class="modal-body p-4">
            <div class="mb-4">
                <label for="role_description" class="form-label text-secondary small text-uppercase tracking-widest">How would you describe your role? (Optional)</label>
                <input type="text" class="form-control form-control-lg bg-light border-0" id="role_description" name="role_description" placeholder="e.g. Monthly Donor" value="{{ ucfirst(auth()->user()->role) }}">
            </div>
            <div class="mb-3">
                <label for="message" class="form-label text-secondary small text-uppercase tracking-widest">Your Feedback</label>
                <textarea class="form-control bg-light border-0" id="message" name="message" rows="4" required placeholder="I donated knowing every penny would reach a real family..."></textarea>
            </div>
          </div>
          <div class="modal-footer border-0 pt-0 px-4 pb-4">
            <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
            <button type="submit" class="btn btn-primary px-4">Submit Feedback</button>
          </div>
      </form>
    </div>
  </div>
</div>
@endauth
@endsection
