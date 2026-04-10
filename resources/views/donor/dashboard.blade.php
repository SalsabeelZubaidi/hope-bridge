@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-5">
        <h2 class="fw-bold mb-0">My Impact Tracker</h2>
    </div>

    <div class="row g-4">
        @forelse($myDonations as $donation)
        <div class="col-md-12">
            <div class="card p-4 border rounded-3 shadow-sm">
                <div class="d-flex justify-content-between">
                    <div>
                        <h5 class="fw-bold mb-1">
                            @if($donation->type == 'money')
                                <span class="text-success">${{ $donation->amount }}</span> (Monetary)
                            @else
                                <span class="text-primary">In-kind Donation</span>
                            @endif
                        </h5>
                        <p class="text-secondary small mb-3">Case: <a href="{{ route('cases.show', $donation->helpRequest) }}">{{ $donation->helpRequest->title }}</a></p>
                    </div>
                    <div>
                        <span class="badge bg-{{ $donation->status === 'completed' ? 'success' : 'warning' }} fs-6">{{ ucfirst($donation->status) }}</span>
                    </div>
                </div>
                @if($donation->type == 'in-kind' && $donation->inKindDonation)
                    <div class="bg-light p-3 rounded text-secondary small">
                        <strong>Items:</strong> {{ $donation->inKindDonation->description }} <br>
                        <strong>Condition:</strong> {{ $donation->inKindDonation->condition }}
                    </div>
                @endif
                <div class="mt-3 text-secondary small">
                    Submitted on {{ $donation->created_at->format('M d, Y h:i A') }}
                </div>
            </div>
        </div>
        @empty
        <div class="col-12 text-center py-5">
            <p class="text-muted">You haven't made any donations yet.</p>
        </div>
        @endforelse
    </div>
</div>
@endsection
