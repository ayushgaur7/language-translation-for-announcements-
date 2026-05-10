<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Announcement;
use App\Services\TranslationService;

class AdminController extends Controller
{
    public function index()
    {
        Announcement::deactivateExpired();
        $announcements = Announcement::with('translations')->latest()->get();
        return view('admin.index', compact('announcements'));
    }

    public function create()
    {
        $languages = \App\Models\Language::where('is_active', true)->orderBy('name')->get();
        return view('admin.create', compact('languages'));
    }

    public function store(Request $request, TranslationService $translator)
    {
        $request->validate([
            'original_text' => 'required|string|max:1000',
            'languages'     => 'required|array',
            'languages.*'   => 'exists:languages,code',
            'duration'      => 'nullable|integer|min:30',
        ]);

        $duration = $request->duration ? (int) $request->duration : null;

        $announcement = Announcement::create([
            'original_text'    => $request->original_text,
            'source_language'  => 'en',
            'is_active'        => true,
            'duration_seconds' => $duration,
            'expires_at'       => $duration ? now()->addSeconds($duration) : null,
        ]);

        $translations = $translator->translateMultiple(
            $announcement->original_text,
            'en',
            $request->input('languages', [])
        );

        foreach ($translations as $code => $translatedText) {
            if ($translatedText) {
                $announcement->translations()->create([
                    'language_code'  => $code,
                    'translated_text' => $translatedText,
                ]);
            }
        }

        return redirect()->route('admin.index')->with('success', 'Announcement published and translated successfully.');
    }

    public function toggleStatus(Announcement $announcement)
    {
        $becomingActive = !$announcement->is_active;

        $updates = ['is_active' => $becomingActive];

        if ($becomingActive && $announcement->duration_seconds) {
            $updates['expires_at'] = now()->addSeconds($announcement->duration_seconds);
        }

        $announcement->update($updates);
        return redirect()->back()->with('success', 'Announcement status updated.');
    }

    public function destroy(Announcement $announcement)
    {
        $announcement->delete();
        return redirect()->back()->with('success', 'Announcement deleted.');
    }
}
