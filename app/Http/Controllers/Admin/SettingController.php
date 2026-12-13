<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function index()
    {
        $settings = Setting::all()->pluck('value', 'key')->toArray();
        return view('admin.settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'whatsapp_number'  => 'required|string|max:20|regex:/^[0-9]+$/',
            'site_name'        => 'required|string|max:100',
            'site_tagline'     => 'nullable|string|max:255',
            'site_description' => 'nullable|string|max:1000',
            'contact_email'    => 'nullable|email|max:255',
            'contact_address'  => 'nullable|string|max:500',
            'instagram'        => 'nullable|url|max:255',
            'facebook'         => 'nullable|url|max:255',
            'youtube'          => 'nullable|url|max:255',
        ]);

        foreach ($data as $key => $value) {
            Setting::set($key, $value ?? '');
        }

        return redirect()->route('admin.settings.index')
            ->with('success', 'Pengaturan berhasil disimpan.');
    }
}
