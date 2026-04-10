<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Feedback;

class FeedbackController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'message' => 'required|string|max:500',
            'role_description' => 'nullable|string|max:100',
        ]);

        $request->user()->feedbacks()->create([
            'message' => $validated['message'],
            'role_description' => $validated['role_description'] ?? ucfirst($request->user()->role)
        ]);

        return back()->with('success', 'Thank you for your feedback! Your voice matters.');
    }
}
