@extends('layouts.app')

@section('content')
<div class="container maxWidth-800">
    <div class="card border-0 shadow-sm rounded-4 p-5">
        <h2 class="fw-bold mb-4">Request Help</h2>
        <p class="text-secondary mb-5">Please provide accurate information. Our field agents will verify your request.</p>

        <form action="{{ route('requester.cases.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            
            <div class="mb-4">
                <label class="form-label fw-bold small text-secondary">Case Title</label>
                <input type="text" name="title" class="form-control form-control-lg @error('title') is-invalid @enderror" value="{{ old('title') }}" required placeholder="e.g. Need winter clothes for children">
                @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-4">
                <label class="form-label fw-bold small text-secondary">Detailed Description</label>
                <textarea name="description" rows="5" class="form-control @error('description') is-invalid @enderror" required placeholder="Describe your situation in detail...">{{ old('description') }}</textarea>
                @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>



            <div class="row mb-4">
                <div class="col-md-6">
                    <label class="form-label fw-bold small text-secondary">Primary Need Category</label>
                    <select name="category" class="form-select @error('category') is-invalid @enderror" required>
                        <option value="money">Financial Support (Rent, Bills)</option>
                        <option value="clothes">Clothing</option>
                        <option value="food">Food</option>
                        <option value="medical">Medical Aid</option>
                        <option value="furniture">Furniture</option>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-bold small text-secondary">Urgency/Priority</label>
                    <select name="urgency" class="form-select @error('urgency') is-invalid @enderror" required>
                        <option value="high">High (Life-threatening, Eviction, etc.)</option>
                        <option value="medium">Medium</option>
                        <option value="low">Low</option>
                    </select>
                </div>
            </div>

            <div class="row mb-4">
                <div class="col-md-4">
                    <label class="form-label fw-bold small text-secondary">Location (City)</label>
                    <input type="text" name="location" class="form-control @error('location') is-invalid @enderror" value="{{ old('location') }}" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-bold small text-secondary">Family Size</label>
                    <input type="number" name="family_size" class="form-control @error('family_size') is-invalid @enderror" value="{{ old('family_size') }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-bold small text-secondary">Monetary Goal ($)</label>
                    <input type="number" name="monetary_goal" class="form-control @error('monetary_goal') is-invalid @enderror" placeholder="Optional" value="{{ old('monetary_goal') }}">
                </div>
            </div>

            <div class="mb-5">
                <label class="form-label fw-bold small text-secondary">Upload Evidence/Documents (Max 2MB each)</label>
                <input type="file" name="evidence[]" multiple class="form-control @error('evidence.*') is-invalid @enderror" accept="image/*,.pdf">
                <small class="text-muted">ID copies, rent contracts, medical prescriptions, or photos.</small>
                @error('evidence.*') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <button type="submit" class="btn btn-primary btn-lg w-100 fw-bold">Submit Request</button>
        </form>
    </div>
</div>
@endsection
