<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\Request;

class SettingsController extends Controller
{
    protected array $sections = ['company', 'tax', 'accounts', 'inventory', 'locale'];

    public function index()
    {
        $settings = [];
        foreach ($this->sections as $section) {
            $settings[$section] = Setting::where('group', $section)
                ->orderBy('key')
                ->get()
                ->keyBy('key');
        }

        return view('settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'settings' => 'required|array',
        ]);

        foreach ($request->settings as $group => $values) {
            if (!in_array($group, $this->sections)) continue;

            foreach ($values as $key => $value) {
                Setting::setValue($key, $value, $group);
            }
        }

        return redirect()->route('settings.index')->with('success', 'Settings saved successfully.');
    }
}
