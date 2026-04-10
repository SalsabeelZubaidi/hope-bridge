@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-5">
        <h2 class="fw-bold mb-0">My Cases</h2>
        @if(auth()->user()->is_approved_by_org)
            <a href="{{ route('requester.cases.create') }}" class="btn btn-primary">Apply for Help</a>
        @else
            <button class="btn btn-secondary" disabled>Apply for Help</button>
        @endif
    </div>

    @if(!auth()->user()->is_approved_by_org && auth()->user()->organization_id)
        <div class="alert alert-warning d-flex align-items-center mb-4 border-0 border-start border-4 border-warning shadow-sm">
            <span class="me-3 fs-3">⏳</span>
            <div>
                <strong>Account Pending Verification</strong><br>
                Your account is currently under review by your affiliated organization. You will be able to apply for help once they approve your account.
            </div>
        </div>
    @endif

    @if(session('success'))
        <div class="alert alert-success mt-3 mb-4">
            {{ session('success') }}
        </div>
    @endif

    <div class="row g-4">
        @forelse($myRequests as $case)
        <div class="col-md-6">
            <div class="card h-100 p-0 overflow-hidden border">
                <div class="card-header bg-light border-0 pt-3 pb-4 px-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span class="badge bg-white text-{{ $case->status == 'approved' ? 'success' : ($case->status == 'pending' ? 'warning' : 'danger') }} border">Status: {{ ucfirst($case->status) }}</span>
                        <span class="text-secondary small">{{ $case->created_at->format('M d, Y') }}</span>
                    </div>
                </div>
                <div class="card-body px-4 pt-4">
                    <h5 class="card-title fw-bold">{{ $case->title }}</h5>
                    <p class="card-text text-secondary small text-truncate">{{ $case->description }}</p>
                    
                    @if($case->status == 'approved' && $case->monetary_goal > 0)
                    <div class="mt-4">
                        <div class="d-flex justify-content-between small text-secondary mb-1">
                            <span>${{ $case->monetary_collected }} collected</span>
                            <span>Goal: ${{ $case->monetary_goal }}</span>
                        </div>
                        <div class="progress" style="height: 6px;">
                            <div class="progress-bar bg-success" role="progressbar" style="width: {{ ($case->monetary_collected / $case->monetary_goal) * 100 }}%"></div>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
        @empty
        <div class="col-12 text-center py-5">
            <p class="text-muted">You haven't submitted any cases yet.</p>
        </div>
        @endforelse
    </div>
</div>
@endsection
