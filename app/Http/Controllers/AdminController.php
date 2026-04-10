<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\HelpRequest;

class AdminController extends Controller
{
    public function dashboard()
    {
        $pendingCases = HelpRequest::with('user')->where('status', 'pending')->latest()->get();
        $approvedCases = HelpRequest::with('user')->where('status', 'approved')->latest()->get();
        return view('admin.dashboard', compact('pendingCases', 'approvedCases'));
    }

    public function approveCase(HelpRequest $helpRequest)
    {
        $helpRequest->update(['status' => 'approved']);
        return redirect()->back()->with('success', 'Case approved successfully.');
    }

    public function rejectCase(HelpRequest $helpRequest)
    {
        $helpRequest->update(['status' => 'rejected']);
        return redirect()->back()->with('success', 'Case rejected.');
    }
}
