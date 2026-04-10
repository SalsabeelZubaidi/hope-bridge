<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\HelpRequest;
use App\Models\Donation;

class DonationController extends Controller
{
    public function dashboard(Request $request)
    {
        $myDonations = $request->user()->donations()->with('helpRequest', 'inKindDonation')->latest()->get();
        return view('donor.dashboard', compact('myDonations'));
    }

    public function donate(Request $request, HelpRequest $helpRequest)
    {
        $validated = $request->validate([
            'type' => 'required|in:money,in-kind',
            'frequency' => 'nullable|required_if:type,money|in:one-time,monthly',
            'amount' => 'nullable|required_if:type,money|numeric|min:1',
            'description' => 'nullable|required_if:type,in-kind|string',
            'condition' => 'nullable|string'
        ]);

        $donation = new Donation([
            'donor_id' => $request->user()->id,
            'type' => $validated['type'],
            'frequency' => $validated['frequency'] ?? 'one-time',
            'amount' => $validated['amount'] ?? null,
            'status' => 'pending' // COD or pickup
        ]);

        $helpRequest->donations()->save($donation);

        if ($validated['type'] === 'in-kind') {
            $donation->inKindDonation()->create([
                'description' => $validated['description'],
                'condition' => $validated['condition']
            ]);
        } else {
            // Add to collected amount
            $helpRequest->increment('monetary_collected', $validated['amount']);
        }

        return redirect()->back()->with('success', 'Thank you for your donation! It is now pending collection (COD/Pickup).');
    }
}
