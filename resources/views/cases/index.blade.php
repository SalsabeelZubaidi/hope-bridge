@extends('layouts.app')

@section('content')
<div class="bg-dark text-white py-5 mb-5" style="background-color: #0d3b66 !important;">
    <div class="container">
        <h6 class="text-uppercase tracking-widest text-white-50">Browse All Cases</h6>
        <h1 class="display-5 fw-bold">Families waiting for your support</h1>
        <p class="lead text-white-50">Every case is field-verified. Browse by need, priority, or location.</p>
        
        <div class="d-flex gap-3 mt-4">
            <div class="bg-white bg-opacity-10 rounded p-3 text-center border border-white border-opacity-25" style="min-width: 120px;">
                <h3 class="mb-0 fw-bold">{{ $cases->total() }}</h3>
                <small class="text-white-50">Active Cases</small>
            </div>
            <div class="bg-white bg-opacity-10 rounded p-3 text-center border border-white border-opacity-25" style="min-width: 120px;">
                <h3 class="mb-0 fw-bold">{{ $cases->where('urgency', 'high')->count() }}</h3>
                <small class="text-white-50">High Priority</small>
            </div>
        </div>
    </div>
</div>

<div class="container">
    <div class="row">
        <!-- Sidebar Filters -->
        <div class="col-lg-3 mb-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h5 class="fw-bold mb-0">Filters</h5>
                <a href="{{ route('cases.index') }}" class="text-decoration-none text-secondary small">Clear all</a>
            </div>
            
            <form action="{{ route('cases.index') }}" method="GET">
                <div class="mb-4">
                    <h6 class="text-secondary small fw-bold text-uppercase mb-3">Priority</h6>
                    <div class="form-check mb-2">
                        <input class="form-check-input" type="radio" name="urgency" value="high" id="urgHigh" {{ request('urgency') == 'high' ? 'checked' : '' }}>
                        <label class="form-check-label w-100 d-flex justify-content-between" for="urgHigh">
                            High Priority <span class="badge bg-danger bg-opacity-10 text-danger rounded-pill">Urgent</span>
                        </label>
                    </div>
                    <div class="form-check mb-2">
                        <input class="form-check-input" type="radio" name="urgency" value="medium" id="urgMed" {{ request('urgency') == 'medium' ? 'checked' : '' }}>
                        <label class="form-check-label w-100 d-flex justify-content-between" for="urgMed">
                            Medium Priority
                        </label>
                    </div>
                    <div class="form-check mb-2">
                        <input class="form-check-input" type="radio" name="urgency" value="low" id="urgLow" {{ request('urgency') == 'low' ? 'checked' : '' }}>
                        <label class="form-check-label w-100 d-flex justify-content-between" for="urgLow">
                            Low Priority
                        </label>
                    </div>
                </div>

                <div class="mb-4">
                    <h6 class="text-secondary small fw-bold text-uppercase mb-3">Need Type</h6>
                    <div class="d-flex flex-wrap gap-2">
                        <input type="radio" class="btn-check" name="category" id="catMoney" value="money" {{ request('category') == 'money' ? 'checked' : '' }}>
                        <label class="btn btn-outline-success rounded-pill px-3 py-1" for="catMoney">Money</label>

                        <input type="radio" class="btn-check" name="category" id="catClothes" value="clothes" {{ request('category') == 'clothes' ? 'checked' : '' }}>
                        <label class="btn btn-outline-primary rounded-pill px-3 py-1" for="catClothes">Clothes</label>
                        
                        <input type="radio" class="btn-check" name="category" id="catFood" value="food" {{ request('category') == 'food' ? 'checked' : '' }}>
                        <label class="btn btn-outline-warning rounded-pill px-3 py-1" for="catFood">Food</label>
                    </div>
                </div>
                
                <button type="submit" class="btn btn-primary w-100 mb-2">Apply Filters</button>
            </form>
        </div>

        <!-- Cases Grid -->
        <div class="col-lg-9">
            <div class="mb-4">
                <strong>{{ $cases->total() }} cases found</strong> matching your filters
            </div>

            <div class="row g-4">
                @forelse($cases as $case)
                <div class="col-md-6">
                    <div class="card h-100 p-0 overflow-hidden border">
                        <div class="card-header bg-{{ $case->urgency === 'high' ? 'danger' : ($case->urgency === 'medium' ? 'warning' : 'success') }} bg-opacity-10 border-0 pt-3 pb-4 px-4">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <span class="badge bg-white text-success border border-success">Verified</span>
                                <span class="badge bg-{{ $case->urgency === 'high' ? 'danger' : ($case->urgency === 'medium' ? 'warning' : 'success') }} text-white text-capitalize">{{ $case->urgency }}</span>
                            </div>
                            <div class="text-center py-4">
                                <span class="display-4 text-secondary">👤</span>
                            </div>
                        </div>
                        <div class="card-body px-4 pt-4">
                            <div class="d-flex gap-2 mb-3">
                                <span class="badge bg-light text-success border">{{ ucfirst($case->category) }}</span>
                            </div>
                            <h5 class="card-title fw-bold">{{ $case->title }}</h5>
                            <p class="card-text text-secondary small text-truncate">{{ $case->description }}</p>
                            
                            <div class="d-flex justify-content-between text-secondary small mb-3">
                                <span>{{ $case->family_size }} members</span>
                                <span>{{ $case->location }}</span>
                            </div>

                            @if($case->monetary_goal > 0)
                            <div class="mt-4">
                                <div class="d-flex justify-content-between small text-secondary mb-1">
                                    <span>${{ $case->monetary_collected }} of ${{ $case->monetary_goal }}</span>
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
                                    <a href="{{ route('cases.show', $case) }}" class="btn btn-{{ $case->category == 'money' ? 'success' : 'primary' }} w-100">Donate</a>
                                </div>
                                <div class="col-4">
                                    <a href="{{ route('cases.show', $case) }}" class="btn btn-light border w-100 text-secondary border">View</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @empty
                <div class="col-12 text-center py-5">
                    <p class="text-muted">No cases found matching your criteria.</p>
                </div>
                @endforelse
            </div>
            
            <div class="d-flex justify-content-center mt-5">
                {{ $cases->links('pagination::bootstrap-5') }}
            </div>
        </div>
    </div>
</div>
@endsection
