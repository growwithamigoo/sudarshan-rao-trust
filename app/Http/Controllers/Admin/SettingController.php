<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function index()
    {
        $settings = SiteSetting::all()->keyBy('key');
        return view('admin.settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $data = $request->except(['_token', 'upi_qr']);

        foreach ($data as $key => $value) {
            $existing = SiteSetting::where('key', $key)->first();
            $group = $existing ? $existing->group : 'general';
            $type = $existing ? $existing->type : 'text';
            SiteSetting::set($key, $value, $group, $type);
        }

        if ($request->hasFile('upi_qr')) {
            $path = $request->file('upi_qr')->store('uploads/settings', 'public');
            SiteSetting::set('upi_qr_path', 'storage/' . $path, 'donation', 'image');
        }

        return back()->with('success', 'Site settings updated successfully!');
    }
}
