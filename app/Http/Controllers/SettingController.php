<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\Request;
use Carbon\Carbon;

class SettingController extends Controller
{
    /**
     * Display the settings page
     */
    public function index()
    {
        $setting = Setting::first();
        return view('settings.index', compact('setting'));
    }

    /**
     * Update the settings
     */
    public function update(Request $request)
    {
        $request->validate([
            'college_start_date' => 'required|date|before_or_equal:today'
        ]);

        Setting::setCollegeStartDate($request->college_start_date);

        return redirect()->route('settings.index')
            ->with('success', 'College start date updated successfully!');
    }
}
