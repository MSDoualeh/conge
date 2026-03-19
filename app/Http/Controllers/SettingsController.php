<?php

namespace App\Http\Controllers;

use App\Models\AppSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SettingsController extends Controller
{
    public function index()
    {
        $settings = AppSetting::pluck('value', 'key')->toArray();
        return view('settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'institution_name' => 'required|string|max:200',
            'institution_subtitle' => 'nullable|string|max:200',
            'address' => 'nullable|string|max:500',
            'phone' => 'nullable|string|max:50',
            'email' => 'nullable|email',
            'website' => 'nullable|url|max:200',
            'footer_text' => 'nullable|string|max:500',
            'primary_color' => 'required|string|max:10',
            'logo' => 'nullable|image|mimes:png,jpg,jpeg|max:2048',
            // Email settings
            'mail_from_address' => 'nullable|email',
            'mail_from_name' => 'nullable|string|max:100',
            'mail_host' => 'nullable|string|max:100',
            'mail_port' => 'nullable|integer',
            'mail_username' => 'nullable|string|max:100',
            'mail_password' => 'nullable|string|max:100',
            'mail_encryption' => 'nullable|in:tls,ssl,starttls',
        ]);

        $keys = [
            'institution_name', 'institution_subtitle', 'address', 'phone',
            'email', 'website', 'footer_text', 'primary_color',
            'mail_from_address', 'mail_from_name', 'mail_host', 'mail_port',
            'mail_username', 'mail_encryption',
        ];

        foreach ($keys as $key) {
            if ($request->filled($key)) {
                AppSetting::set($key, $request->$key);
            }
        }

        // Handle mail password separately (don't clear if not provided)
        if ($request->filled('mail_password')) {
            AppSetting::set('mail_password', $request->mail_password);
        }

        if ($request->hasFile('logo')) {
            $path = $request->file('logo')->store('logos', 'public');
            AppSetting::set('logo_path', $path);
        }

        return redirect()->route('settings.index')
            ->with('success', 'Paramètres mis à jour avec succès.');
    }
}
