<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\VolunteerSubmission;
use Illuminate\Http\Request;

class VolunteerController extends Controller
{
    public function index()
    {
        $volunteers = VolunteerSubmission::latest()->paginate(20);
        return view('admin.volunteers.index', compact('volunteers'));
    }

    public function show($id)
    {
        $volunteer = VolunteerSubmission::findOrFail($id);
        return view('admin.volunteers.show', compact('volunteer'));
    }

    public function update(Request $request, $id)
    {
        $volunteer = VolunteerSubmission::findOrFail($id);
        $volunteer->status = $request->input('status', 'pending');
        $volunteer->admin_notes = $request->input('admin_notes');
        $volunteer->save();

        return back()->with('success', 'Volunteer status updated!');
    }

    public function destroy($id)
    {
        $volunteer = VolunteerSubmission::findOrFail($id);
        $volunteer->delete();

        return redirect()->route('admin.volunteers.index')->with('success', 'Volunteer application deleted!');
    }
}
