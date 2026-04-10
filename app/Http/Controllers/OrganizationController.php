<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\HelpRequest;

class OrganizationController extends Controller
{
    public function dashboard(Request $request)
    {
        $organization = $request->user()->organization;
        if (!$organization) abort(404);

        $pendingCases = $organization->helpRequests()->with('user')->where('status', 'pending')->latest()->get();
        $approvedCases = $organization->helpRequests()->with('user')->where('status', 'approved')->latest()->get();
        
        $pendingRequesters = \App\Models\User::where('organization_id', $organization->id)
                                ->where('role', 'requester')
                                ->where('is_approved_by_org', false)
                                ->latest()->get();

        return view('organization.dashboard', compact('pendingCases', 'approvedCases', 'pendingRequesters'));
    }

    public function approveCase(Request $request, HelpRequest $helpRequest)
    {
        if ($helpRequest->organization_id !== $request->user()->organization->id) abort(403);
        $helpRequest->update(['status' => 'approved']);
        return redirect()->back()->with('success', 'Case approved successfully.');
    }

    public function rejectCase(Request $request, HelpRequest $helpRequest)
    {
        if ($helpRequest->organization_id !== $request->user()->organization->id) abort(403);
        $helpRequest->update(['status' => 'rejected']);
        return redirect()->back()->with('success', 'Case rejected.');
    }

    public function approveRequester(Request $request, \App\Models\User $requesterUser)
    {
        if ($requesterUser->organization_id !== $request->user()->organization->id) abort(403);
        $requesterUser->update(['is_approved_by_org' => true]);
        return redirect()->back()->with('success', 'Requester account approved successfully.');
    }
}
