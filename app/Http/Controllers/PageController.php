<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\GalleryItem;
use App\Models\Initiative;
use App\Models\PageSection;
use App\Models\SiteSetting;
use App\Models\Testimonial;
use Illuminate\Http\Request;

class PageController extends Controller
{
    public function home()
    {
        $sections = PageSection::getForPage('home');
        $testimonials = Testimonial::where('is_active', true)->orderBy('order')->get();
        $initiatives = Initiative::where('is_active', true)->orderBy('order')->take(6)->get();
        $galleryItems = GalleryItem::orderBy('order')->take(6)->get();

        return view('pages.home', compact('sections', 'testimonials', 'initiatives', 'galleryItems'));
    }

    public function about()
    {
        $sections = PageSection::getForPage('about');
        return view('pages.about', compact('sections'));
    }

    public function founder()
    {
        $sections = PageSection::getForPage('founder');
        return view('pages.founder', compact('sections'));
    }

    public function initiatives()
    {
        $sections = PageSection::getForPage('initiatives');
        $initiatives = Initiative::where('is_active', true)->orderBy('order')->get();

        return view('pages.initiatives', compact('sections', 'initiatives'));
    }

    public function events()
    {
        $sections = PageSection::getForPage('events');
        $events = Event::orderBy('event_date', 'desc')->get();

        return view('pages.events', compact('sections', 'events'));
    }

    public function gallery()
    {
        $sections = PageSection::getForPage('gallery');
        $galleryItems = GalleryItem::orderBy('order')->get();
        $categories = GalleryItem::select('category')->distinct()->pluck('category')->filter()->values();

        return view('pages.gallery', compact('sections', 'galleryItems', 'categories'));
    }

    public function donate()
    {
        $sections = PageSection::getForPage('donate');
        $bankDetails = [
            'bank_name' => SiteSetting::get('bank_name', 'State Bank of India'),
            'account_name' => SiteSetting::get('bank_account_name', 'Sudarshan Rao Charitable Trust'),
            'account_no' => SiteSetting::get('bank_account_no', 'XXXXXXXXXXXX'),
            'ifsc' => SiteSetting::get('bank_ifsc', 'SBIN0000000'),
            'branch' => SiteSetting::get('bank_branch', 'Secunderabad Branch'),
            'upi_id' => SiteSetting::get('upi_id', 'sudarshanraotrust@sbi'),
            'upi_qr' => SiteSetting::get('upi_qr_path'),
        ];

        return view('pages.donate', compact('sections', 'bankDetails'));
    }

    public function contact()
    {
        $sections = PageSection::getForPage('contact');
        return view('pages.contact', compact('sections'));
    }
}
