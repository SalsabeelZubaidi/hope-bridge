@extends('layouts.app')

@section('content')
<div class="container">
    <h2 class="fw-bold mb-5">Organization Dashboard</h2>

    <ul class="nav nav-tabs mb-4" id="orgTabs" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active fw-bold" id="pending-users-tab" data-bs-toggle="tab" data-bs-target="#pending-users" type="button" role="tab" aria-controls="pending-users" aria-selected="true">Pending Accounts ({{ collect($pendingRequesters)->count() }})</button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link fw-bold" id="pending-tab" data-bs-toggle="tab" data-bs-target="#pending" type="button" role="tab" aria-controls="pending" aria-selected="false">Pending Cases ({{ collect($pendingCases)->count() }})</button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link fw-bold" id="approved-tab" data-bs-toggle="tab" data-bs-target="#approved" type="button" role="tab" aria-controls="approved" aria-selected="false">Approved Cases</button>
        </li>
    </ul>
    
    <div class="tab-content" id="orgTabsContent">
        @if(session('success'))
            <div class="alert alert-success mb-4">{{ session('success') }}</div>
        @endif

        <div class="tab-pane fade show active" id="pending-users" role="tabpanel" aria-labelledby="pending-users-tab">
            <div class="table-responsive">
                <table class="table table-hover align-middle bg-white shadow-sm rounded">
                    <thead class="table-light">
                        <tr>
                            <th>Applicant</th>
                            <th>Email</th>
                            <th>Registered At</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($pendingRequesters as $user)
                        <tr>
                            <td>{{ $user->name }}</td>
                            <td>{{ $user->email }}</td>
                            <td>{{ $user->created_at->format('M d, Y') }}</td>
                            <td>
                                <form action="{{ route('organization.requesters.approve', $user) }}" method="POST">
                                    @csrf @method('PATCH')
                                    <button class="btn btn-sm btn-success">Verify & Approve Account</button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="text-center py-4 text-muted">No pending accounts to review.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="tab-pane fade" id="pending" role="tabpanel" aria-labelledby="pending-tab">
            
            <div class="table-responsive">
                <table class="table table-hover align-middle bg-white shadow-sm rounded">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Applicant</th>
                            <th>Title & Details</th>
                            <th>Urgency</th>
                            <th>Docs</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($pendingCases as $case)
                        <tr>
                            <td>#{{ $case->id }}</td>
                            <td>{{ $case->user->name }}</td>
                            <td>
                                <strong>{{ $case->title }}</strong><br>
                                <small class="text-muted">{{ Str::limit($case->description, 50) }}</small>
                            </td>
                            <td><span class="badge bg-{{ $case->urgency === 'high' ? 'danger' : 'secondary' }} text-uppercase">{{ $case->urgency }}</span></td>
                            <td><a href="{{ route('cases.show', $case) }}" target="_blank" class="text-primary text-decoration-none">View Case</a></td>
                            <td>
                                <div class="d-flex gap-2">
                                    <form action="{{ route('organization.cases.approve', $case) }}" method="POST">
                                        @csrf @method('PATCH')
                                        <button class="btn btn-sm btn-success">Verify & Approve</button>
                                    </form>
                                    <form action="{{ route('organization.cases.reject', $case) }}" method="POST">
                                        @csrf @method('PATCH')
                                        <button class="btn btn-sm btn-danger">Reject</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-4 text-muted">No pending cases to review.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        
        <div class="tab-pane fade" id="approved" role="tabpanel" aria-labelledby="approved-tab">
            <div class="table-responsive">
                <table class="table table-hover align-middle bg-white shadow-sm rounded">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Title</th>
                            <th>Category</th>
                            <th>Funding Goal</th>
                            <th>Collected</th>
                            <th>View</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($approvedCases as $case)
                        <tr>
                            <td>#{{ $case->id }}</td>
                            <td>{{ $case->title }}</td>
                            <td>{{ ucfirst($case->category) }}</td>
                            <td>{{ $case->monetary_goal > 0 ? '$'.$case->monetary_goal : 'N/A' }}</td>
                            <td>{{ $case->monetary_goal > 0 ? '$'.$case->monetary_collected : 'N/A' }}</td>
                            <td><a href="{{ route('cases.show', $case) }}" class="btn btn-sm btn-outline-primary">Visit Page</a></td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-4 text-muted">No approved cases yet.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
