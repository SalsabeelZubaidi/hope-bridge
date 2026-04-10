<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\HelpRequest;
use App\Models\RequestFile;
use Illuminate\Support\Facades\Storage;

class RequestController extends Controller
{
    public function index()
    {
        $urgentCases = HelpRequest::with('user')->where('status', 'approved')
                        ->orderByRaw("FIELD(urgency, 'high', 'medium', 'low')")
                        ->take(3)->get();
        $feedbacks = \App\Models\Feedback::with('user')->latest()->take(3)->get();
        return view('home', compact('urgentCases', 'feedbacks'));
    }

    public function cases(Request $request)
    {
        $query = HelpRequest::with('user')->where('status', 'approved');

        if ($request->has('urgency') && $request->urgency !== '') {
            $query->where('urgency', $request->urgency);
        }

        if ($request->has('category') && $request->category !== '') {
            $query->where('category', $request->category);
        }

        $cases = $query->paginate(9);
        return view('cases.index', compact('cases'));
    }

    public function show(HelpRequest $helpRequest)
    {
        if ($helpRequest->status !== 'approved' && (!auth()->check() || (auth()->user()->role !== 'admin' && auth()->id() !== $helpRequest->user_id))) {
            abort(404);
        }
        $helpRequest->load('files', 'user', 'donations');
        return view('cases.show', compact('helpRequest'));
    }

    public function dashboard(Request $request)
    {
        $myRequests = $request->user()->helpRequests()->with('donations')->latest()->get();
        return view('requester.dashboard', compact('myRequests'));
    }

    public function create(Request $request)
    {
        if (!$request->user()->is_approved_by_org) abort(403, 'Account pending verification by your organization.');
        return view('requester.create');
    }

    public function store(Request $request)
    {
        if (!$request->user()->is_approved_by_org) abort(403, 'Account pending verification by your organization.');

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'category' => 'required|string',
            'urgency' => 'required|in:low,medium,high',
            'location' => 'nullable|string',
            'family_size' => 'nullable|integer',
            'monetary_goal' => 'nullable|numeric',
            'evidence.*' => 'image|mimes:jpeg,png,jpg,pdf|max:2048'
        ]);

        $validated['organization_id'] = $request->user()->organization_id;
        $helpRequest = $request->user()->helpRequests()->create($validated);

        if ($request->hasFile('evidence')) {
            foreach ($request->file('evidence') as $file) {
                $path = $file->store('evidence', 'public');
                $helpRequest->files()->create(['file_path' => $path]);
            }
        }

        return redirect()->route('requester.dashboard')->with('success', 'Your request has been submitted and is pending approval.');
    }
}
