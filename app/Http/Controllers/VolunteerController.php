<?php

namespace App\Http\Controllers;

use App\Models\VolunteerSubmission;
use Illuminate\Http\Request;

class VolunteerController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:50',
            'email' => 'required|email|max:255',
            'interests' => 'nullable|string|max:100',
            'availability' => 'nullable|string|max:100',
            'message' => 'nullable|string|max:5000',
        ]);

        $volunteer = VolunteerSubmission::create($validated);

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Thank you for registering as a volunteer! Our team will get in touch with you shortly.',
            ]);
        }

        return back()->with('success', 'Thank you for registering as a volunteer! Our team will get in touch with you shortly.');
    }
}
