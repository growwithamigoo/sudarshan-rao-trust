<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use App\Models\Event;
use App\Models\GalleryItem;
use App\Models\Initiative;
use App\Models\PageSection;
use App\Models\VolunteerSubmission;

class DashboardController extends Controller
{
    public function index()
    {
        $counts = [
            'unread_messages' => ContactMessage::where('is_read', false)->count(),
            'total_messages' => ContactMessage::count(),
            'pending_volunteers' => VolunteerSubmission::where('status', 'pending')->count(),
            'total_volunteers' => VolunteerSubmission::count(),
            'initiatives' => Initiative::count(),
            'events' => Event::count(),
            'gallery_items' => GalleryItem::count(),
            'sections' => PageSection::count(),
        ];

        $recentMessages = ContactMessage::latest()->take(5)->get();
        $recentVolunteers = VolunteerSubmission::latest()->take(5)->get();

        return view('admin.dashboard', compact('counts', 'recentMessages', 'recentVolunteers'));
    }
}
