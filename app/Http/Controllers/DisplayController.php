<?php

namespace App\Http\Controllers;

use App\Models\Announcement;

class DisplayController extends Controller
{
    public function index()
    {
        return view('display.board');
    }

    public function active()
    {
        Announcement::deactivateExpired();

        $announcements = Announcement::where('is_active', true)
            ->where(function ($query) {
                $query->whereNull('expires_at')
                      ->orWhere('expires_at', '>', now());
            })
            ->with(['translations' => function ($query) {
                $query->whereHas('language', fn($q) => $q->where('is_active', true))
                      ->with('language');
            }])
            ->latest()
            ->get();

        return response()->json($announcements->map(fn($a) => [
            'id'            => $a->id,
            'original_text' => $a->original_text,
            'translations'  => $a->translations,
        ])->values());
    }
}
