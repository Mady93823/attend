<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class SettingsController extends Controller
{
    /**
     * Display the settings page.
     */
    public function index()
    {
        $user = Auth::user();
        $setting = Setting::first();
        
        // Get dashboard settings for the form
        $dashboardSettings = [
            'top_performers_threshold' => $setting->top_performers_threshold ?? 85,
            'need_attention_threshold' => $setting->need_attention_threshold ?? 75,
            'long_absent_days' => $setting->long_absent_days ?? 3,
            'frequent_bunkers_threshold' => $setting->frequent_bunkers_threshold ?? 3,
        ];
        
        // Get semester settings for the form
        $semesterSettings = [
            'current_semester' => $setting->current_semester ?? 1,
            'current_semester_start_date' => $setting->current_semester_start_date ? $setting->current_semester_start_date->format('Y-m-d') : '',
            'current_semester_end_date' => $setting->current_semester_end_date ? $setting->current_semester_end_date->format('Y-m-d') : '',
        ];
        
        // Get chatbot settings for the form
        $chatbotSettings = [
            'chatbot_enabled' => $setting->chatbot_enabled ?? false,
            'chatbot_api_provider' => $setting->chatbot_api_provider ?? 'gemini',
            'chatbot_api_key' => $setting->chatbot_api_key ?? '',
            'chatbot_model' => $setting->chatbot_model ?? 'gemini-pro',
            'chatbot_max_tokens' => $setting->chatbot_max_tokens ?? 1000,
            'chatbot_temperature' => $setting->chatbot_temperature ?? 0.7,
            'chatbot_system_prompt' => $setting->chatbot_system_prompt ?? 'You are an AI assistant for an attendance management system. Help users with questions about student attendance, performance, and provide insights based on the data available.',
        ];
        
        return view('settings.index', compact('user', 'setting', 'dashboardSettings', 'semesterSettings', 'chatbotSettings'));
    }

    /**
     * Update user profile settings.
     */
    public function updateProfile(Request $request)
    {
        $user = Auth::user();
        
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email,' . $user->id],
        ]);

        $user->update([
            'name' => $request->name,
            'email' => $request->email,
        ]);

        return redirect()->route('settings.index')
            ->with('success', 'Profile updated successfully!');
    }

    /**
     * Update user password.
     */
    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', Password::defaults()],
        ]);

        Auth::user()->update([
            'password' => Hash::make($request->password),
        ]);

        return redirect()->route('settings.index')
            ->with('success', 'Password updated successfully!');
    }

    /**
     * Update application preferences.
     */
    public function updatePreferences(Request $request)
    {
        $request->validate([
            'timezone' => ['required', 'string'],
            'date_format' => ['required', 'string'],
            'notifications' => ['boolean'],
        ]);

        $user = Auth::user();
        
        // Store preferences in user's session for now
        // In a production app, you might want to create a user_preferences table
        session([
            'user_timezone' => $request->timezone,
            'user_date_format' => $request->date_format,
            'user_notifications' => $request->has('notifications'),
        ]);
        
        return redirect()->route('settings.index')
            ->with('success', 'Preferences updated successfully!');
    }

    /**
     * Update college start date (admin only).
     */
    public function updateCollegeStartDate(Request $request)
    {
        $request->validate([
            'college_start_date' => 'required|date|before_or_equal:today'
        ]);

        Setting::setCollegeStartDate($request->college_start_date);

        return redirect()->route('settings.index')
            ->with('success', 'College start date updated successfully!');
    }

    /**
     * Update dashboard settings (admin only).
     */
    public function updateDashboardSettings(Request $request)
    {
        $request->validate([
            'top_performers_threshold' => 'required|integer|min:0|max:100',
            'need_attention_threshold' => 'required|integer|min:0|max:100',
            'long_absent_days' => 'required|integer|min:1|max:30',
            'frequent_bunkers_threshold' => 'required|integer|min:1|max:20',
        ]);

        $setting = Setting::firstOrCreate([]);
        $setting->update([
            'top_performers_threshold' => $request->top_performers_threshold,
            'need_attention_threshold' => $request->need_attention_threshold,
            'long_absent_days' => $request->long_absent_days,
            'frequent_bunkers_threshold' => $request->frequent_bunkers_threshold,
        ]);

        return redirect()->route('settings.index')
            ->with('success', 'Dashboard settings updated successfully!');
    }
    
    /**
     * Update semester settings (admin only).
     */
    public function updateSemesterSettings(Request $request)
    {
        $request->validate([
            'current_semester' => 'required|integer|min:1|max:6',
            'current_semester_start_date' => 'required|date',
            'current_semester_end_date' => 'required|date|after:current_semester_start_date',
        ]);

        Setting::updateCurrentSemester(
            $request->current_semester,
            $request->current_semester_start_date,
            $request->current_semester_end_date
        );

        return redirect()->route('settings.index')
            ->with('success', 'Semester settings updated successfully!');
    }
    
    /**
     * Update chatbot settings (admin only).
     */
    public function updateChatbotSettings(Request $request)
    {
        $request->validate([
            'chatbot_enabled' => 'boolean',
            'chatbot_api_provider' => 'required|in:gemini,openai',
            'chatbot_api_key' => 'nullable|string|max:255',
            'chatbot_model' => 'required|string|max:100',
            'chatbot_max_tokens' => 'required|integer|min:100|max:4000',
            'chatbot_temperature' => 'required|numeric|min:0|max:1',
            'chatbot_system_prompt' => 'nullable|string|max:2000',
        ]);

        $setting = Setting::firstOrCreate([]);
        
        $updateData = [
            'chatbot_enabled' => $request->has('chatbot_enabled'),
            'chatbot_api_provider' => $request->chatbot_api_provider,
            'chatbot_model' => $request->chatbot_model,
            'chatbot_max_tokens' => $request->chatbot_max_tokens,
            'chatbot_temperature' => $request->chatbot_temperature,
            'chatbot_system_prompt' => $request->chatbot_system_prompt,
        ];
        
        // Only update API key if provided
        if ($request->filled('chatbot_api_key')) {
            $updateData['chatbot_api_key'] = $request->chatbot_api_key;
        }
        
        $setting->update($updateData);

        return redirect()->route('settings.index')
            ->with('success', 'Chatbot settings updated successfully!');
    }
    
    /**
     * Close current semester and archive data (admin only).
     */
    public function closeSemester(Request $request)
    {
        try {
            $currentSemester = Setting::getCurrentSemester();
            
            if ($currentSemester >= 6) {
                return redirect()->route('settings.index')
                    ->with('error', 'Cannot close semester 6. This is the final semester.');
            }
            
            // Close current semester and move to next
            Setting::closeCurrentSemester();
            
            return redirect()->route('settings.index')
                ->with('success', 'Semester closed successfully and data archived!');
                
        } catch (\Exception $e) {
            return redirect()->route('settings.index')
                ->with('error', 'Error closing semester: ' . $e->getMessage());
        }
    }
}