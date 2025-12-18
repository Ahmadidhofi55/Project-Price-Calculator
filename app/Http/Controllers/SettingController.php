<?php

namespace App\Http\Controllers;

use App\Models\setting;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class SettingController extends Controller
{
    public function index()
    {
        $settings = Setting::all()->pluck('value', 'key')->toArray();

        return view('settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        if ($request->hasFile('company_logo')) {
            $request->validate([
                'company_logo' => 'image|mimes:jpeg,png,jpg,webp|max:2048',
            ]);

            $oldLogo = Setting::getValue('company_logo');
            if ($oldLogo && Storage::disk('public')->exists($oldLogo)) {
                Storage::disk('public')->delete($oldLogo);
            }

            $path = $request->file('company_logo')->store('settings', 'public');

            Setting::updateOrCreate(
                ['key' => 'company_logo'],
                ['value' => $path, 'type' => 'image']
            );
        }

        $textKeys = [
            'company_name',
            'company_email',
            'company_phone',
            'company_address',
            'invoice_note',
            'bank_account'
        ];

        foreach ($textKeys as $key) {
            if ($request->has($key)) {
                setting::updateOrCreate(
                    ['key' => $key],
                    ['value' => $request->input($key), 'type' => 'text']
                );
            }
        }

         ActivityLog::create([
            'user_id' => Auth::id(),
            'action'  => 'Updated Settings: ' . implode(', ', $textKeys),
            'ip_address'   => request()->ip() ?? '127.0.0.1',
            'user_agent'   => request()->header('User-Agent'),
        ]);
        return redirect()->back()->with('success', 'Settings have been updated successfully.');
    }
}
