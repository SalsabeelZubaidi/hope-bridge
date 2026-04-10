@extends('layouts.app')

@section('content')
<div class="container">
    <div class="mb-4">
        <a href="{{ route('cases.index') }}" class="text-decoration-none text-secondary">&larr; Back to Cases</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success mt-3">
            {{ session('success') }}
        </div>
    @endif

    <div class="row g-5">
        <div class="col-lg-8">
            <div class="card rounded-4 overflow-hidden mb-5">
                <div class="bg-{{ $helpRequest->urgency === 'high' ? 'danger' : ($helpRequest->urgency === 'medium' ? 'warning' : 'success') }} bg-opacity-10 pt-4 pb-5 px-5 d-flex flex-column align-items-center justify-content-center" style="min-height: 250px;">
                    <div class="w-100 d-flex justify-content-between mb-auto">
                        <span class="badge bg-white text-success border border-success px-3 py-2 rounded-pill"><i class="bi bi-check-circle"></i> Field Verified</span>
                        <span class="badge bg-{{ $helpRequest->urgency === 'high' ? 'danger' : ($helpRequest->urgency === 'medium' ? 'warning' : 'success') }} text-white px-3 py-2 rounded-pill text-capitalize">{{ $helpRequest->urgency }} Priority</span>
                    </div>
                    <span class="display-1 text-secondary mt-3">👤</span>
                </div>
                <div class="card-body p-5">
                    <h2 class="fw-bold text-dark mb-3">{{ $helpRequest->title }}</h2>
                    <div class="d-flex gap-3 text-secondary mb-4 small">
                        <span class="badge bg-light text-success border">{{ ucfirst($helpRequest->category) }}</span>
                        <span>{{ $helpRequest->location }}</span>
                        <span>Added {{ $helpRequest->created_at->diffForHumans() }}</span>
                    </div>

                    @if($helpRequest->monetary_goal > 0)
                    <div class="mb-5">
                        <h3 class="text-success fw-bold">${{ $helpRequest->monetary_collected }}</h3>
                        <div class="d-flex justify-content-between small text-secondary mb-2">
                            <span>{{ round(($helpRequest->monetary_collected / $helpRequest->monetary_goal) * 100) }}% funded</span>
                            <span>of ${{ $helpRequest->monetary_goal }} goal</span>
                        </div>
                        <div class="progress" style="height: 8px;">
                            <div class="progress-bar bg-success" role="progressbar" style="width: {{ ($helpRequest->monetary_collected / $helpRequest->monetary_goal) * 100 }}%"></div>
                        </div>
                    </div>
                    @endif

                    <h5 class="fw-bold mb-3 d-flex align-items-center"><span class="text-primary me-2">📝</span> Their story</h5>
                    <p class="text-secondary lh-lg mb-5" style="font-size: 1.1rem;">
                        {{ $helpRequest->description }}
                    </p>

                    <h5 class="fw-bold mb-3 d-flex align-items-center"><span class="text-primary me-2">👥</span> Family information</h5>
                    <ul class="list-group list-group-flush mb-5">
                        <li class="list-group-item d-flex justify-content-between text-secondary bg-transparent border-light px-0">
                            <span>Family size</span>
                            <span class="text-dark">{{ $helpRequest->family_size }} members</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between text-secondary bg-transparent border-light px-0">
                            <span>Location</span>
                            <span class="text-dark">{{ $helpRequest->location }}</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between text-secondary bg-transparent border-light px-0">
                            <span>Primary need</span>
                            <span class="text-dark">{{ ucfirst($helpRequest->category) }}</span>
                        </li>
                    </ul>
                    
                    @if($helpRequest->files->count() > 0)
                    <h5 class="fw-bold mb-3 d-flex align-items-center"><span class="text-primary me-2">📎</span> Attachments/Documents</h5>
                    <div class="d-flex gap-3 flex-wrap">
                        @foreach($helpRequest->files as $file)
                        <a href="{{ Storage::url($file->file_path) }}" target="_blank" class="btn btn-outline-secondary btn-sm">View Document {{ $loop->iteration }}</a>
                        @endforeach
                    </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Sticky Sidebar for Donation -->
        <div class="col-lg-4">
            <div class="card rounded-4 border-0 shadow-sm sticky-top" style="top: 2rem;">
                <div class="card-header bg-dark text-white p-4 border-0">
                    <h4 class="mb-0 fw-bold">Support this family</h4>
                    <p class="text-white-50 mb-0 small">Choose how you'd like to help</p>
                </div>
                <div class="card-body p-4">
                    @auth
                        @if(auth()->user()->role === 'donor')
                            <!-- Donation Form -->
<style>
    .type-pill { border-radius: 20px; padding: 10px 0; text-align: center; cursor: pointer; font-weight: bold; transition: 0.2s; color: #1a568c; }
    .type-pill.active { background-color: #1a568c; color: white; }
    .amount-btn { background-color: #f4f6f9; border: 1px solid #f4f6f9; padding: 15px 0; border-radius: 8px; cursor: pointer; color: #333; font-weight: 500; transition: 0.2s; }
    .amount-btn:hover { background-color: #e2eaf2; }
    .amount-btn.active { background-color: #e2eaf2; color: #1a568c; border: 1px solid #1a568c; }
    .freq-box { border: 1px solid #ddd; padding: 15px; cursor: pointer; display: flex; align-items: center; gap: 10px; background: #fff; }
    .freq-box.active { background-color: #e2eaf2; border-color: #1a568c; color: #1a568c; }
    .freq-box:first-of-type { border-bottom: none; }
    .custom-input { border: none; border-bottom: 1px solid #ccc; border-radius: 0; padding-left: 20px; background: transparent; }
    .custom-input:focus { box-shadow: none; border-color: #1a568c; }
    .custom-symbol { position: absolute; left: 5px; top: 50%; transform: translateY(-50%); color: #333; font-weight: 500; }
</style>

                            <form action="{{ route('donor.donate', $helpRequest) }}" method="POST" id="donationForm">
                                @csrf
                                <!-- Hidden Inputs for form submission -->
                                <input type="hidden" name="type" id="hidden_type" value="money">
                                <input type="hidden" name="amount" id="hidden_amount" value="25">
                                <input type="hidden" name="frequency" id="hidden_frequency" value="one-time">

                                <div class="d-flex mb-4 gap-2 bg-transparent">
                                    <div class="flex-fill type-pill active" onclick="setDonationType('money')" id="pill_money">Money</div>
                                    <div class="flex-fill type-pill" onclick="setDonationType('in-kind')" id="pill_inkind">In-Kind Items</div>
                                </div>
                                
                                <!-- MONEY FIELDS -->
                                <div id="money-fields">
                                    <p class="small text-dark mb-2">Select amount</p>
                                    <div class="row g-2 mb-4">
                                        <div class="col-6"><div class="amount-btn text-center" onclick="setAmount(10)" id="amt_10">$10</div></div>
                                        <div class="col-6"><div class="amount-btn active text-center" onclick="setAmount(25)" id="amt_25">$25</div></div>
                                        <div class="col-6"><div class="amount-btn text-center" onclick="setAmount(50)" id="amt_50">$50</div></div>
                                        <div class="col-6"><div class="amount-btn text-center" onclick="setAmount(100)" id="amt_100">$100</div></div>
                                    </div>

                                    <div class="position-relative mb-4">
                                        <span class="custom-symbol">$</span>
                                        <input type="number" class="form-control custom-input" id="custom_amount" oninput="setCustomAmount(this.value)" placeholder="Custom amount">
                                    </div>

                                    <p class="small text-dark mb-2">Donation type</p>
                                    <div class="mb-4">
                                        <div class="freq-box active" id="freq_onetime" onclick="setFrequency('one-time')">
                                            <input type="radio" name="freq_dummy" checked style="pointer-events:none;"> 
                                            <span>One-time donation</span>
                                        </div>
                                        <div class="freq-box" id="freq_monthly" onclick="setFrequency('monthly')">
                                            <input type="radio" name="freq_dummy" style="pointer-events:none;"> 
                                            <span>Monthly recurring</span>
                                        </div>
                                    </div>
                                </div>

                                <!-- IN-KIND FIELDS -->
                                <div id="inkind-fields" style="display: none;">
                                    <p class="small text-dark mb-2">Items Description</p>
                                    <textarea name="description" class="form-control mb-3" rows="3" placeholder="Describe the items (e.g. 3 winter coats, a blanket...)"></textarea>
                                    
                                    <p class="small text-dark mb-2">Condition</p>
                                    <select name="condition" class="form-select mb-4">
                                        <option value="New">New</option>
                                        <option value="Like New">Like New</option>
                                        <option value="Good">Good</option>
                                    </select>
                                </div>

                                <button type="submit" class="btn btn-primary btn-lg w-100 fw-bold border-0 py-3" style="background-color:#1a568c;" id="submit_btn">Donate $25 Now</button>
                                <p class="text-center text-muted small mt-3 mb-0">Our agent will contact you to collect the donation.</p>
                            </form>

                            <script>
                                function setDonationType(type) {
                                    document.getElementById('hidden_type').value = type;
                                    if(type === 'money') {
                                        document.getElementById('pill_money').classList.add('active');
                                        document.getElementById('pill_inkind').classList.remove('active');
                                        document.getElementById('money-fields').style.display = 'block';
                                        document.getElementById('inkind-fields').style.display = 'none';
                                        updateButtonText();
                                    } else {
                                        document.getElementById('pill_inkind').classList.add('active');
                                        document.getElementById('pill_money').classList.remove('active');
                                        document.getElementById('money-fields').style.display = 'none';
                                        document.getElementById('inkind-fields').style.display = 'block';
                                        document.getElementById('submit_btn').innerHTML = 'Confirm Item Donation';
                                    }
                                }

                                function setAmount(val) {
                                    document.getElementById('hidden_amount').value = val;
                                    document.getElementById('custom_amount').value = '';
                                    [10, 25, 50, 100].forEach(amt => {
                                        document.getElementById('amt_'+amt).className = 'amount-btn text-center' + (amt === val ? ' active' : '');
                                    });
                                    updateButtonText();
                                }

                                function setCustomAmount(val) {
                                    let num = parseInt(val);
                                    if(!isNaN(num) && num > 0) {
                                        document.getElementById('hidden_amount').value = num;
                                    } else {
                                        document.getElementById('hidden_amount').value = 0;
                                    }
                                    [10, 25, 50, 100].forEach(amt => {
                                        document.getElementById('amt_'+amt).className = 'amount-btn text-center';
                                    });
                                    updateButtonText();
                                }

                                function setFrequency(freq) {
                                    document.getElementById('hidden_frequency').value = freq;
                                    if(freq === 'one-time') {
                                        document.getElementById('freq_onetime').classList.add('active');
                                        document.getElementById('freq_onetime').querySelector('input').checked = true;
                                        document.getElementById('freq_monthly').classList.remove('active');
                                        document.getElementById('freq_monthly').querySelector('input').checked = false;
                                    } else {
                                        document.getElementById('freq_monthly').classList.add('active');
                                        document.getElementById('freq_monthly').querySelector('input').checked = true;
                                        document.getElementById('freq_onetime').classList.remove('active');
                                        document.getElementById('freq_onetime').querySelector('input').checked = false;
                                    }
                                    updateButtonText();
                                }

                                function updateButtonText() {
                                    if(document.getElementById('hidden_type').value !== 'money') return;
                                    let amt = document.getElementById('hidden_amount').value;
                                    let freq = document.getElementById('hidden_frequency').value;
                                    let time = freq === 'monthly' ? ' Monthly' : ' Now';
                                    document.getElementById('submit_btn').innerHTML = amt > 0 ? ('Donate $' + amt + time) : 'Donate' + time;
                                }
                            </script>
                        @elseif(auth()->user()->role === 'admin' && $helpRequest->status === 'pending')
                            <!-- Admin Actions -->
                            <div class="alert alert-warning mb-4">This case is currently pending approval.</div>
                            <form action="{{ route('admin.cases.approve', $helpRequest) }}" method="POST" class="mb-3">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="btn btn-success btn-lg w-100 fw-bold">Approve Case</button>
                            </form>
                            <form action="{{ route('admin.cases.reject', $helpRequest) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="btn btn-outline-danger w-100 fw-bold">Reject Case</button>
                            </form>
                        @else
                            <div class="alert alert-info">
                                You are not logged in as a donor.
                            </div>
                        @endif
                    @else
                        <div class="text-center py-4">
                            <h5 class="mb-3">Log in to donate</h5>
                            <a href="{{ route('login') }}" class="btn btn-primary d-block mb-3">Login</a>
                            <a href="{{ route('register') }}" class="text-decoration-none text-secondary">Create an account</a>
                        </div>
                    @endauth
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
