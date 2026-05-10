<?php

namespace App\Http\Controllers;

use App\Models\Language;
use Illuminate\Http\Request;

class LanguageController extends Controller
{
    public function index()
    {
        $languages = Language::orderBy('name')->get();
        return view('admin.languages', compact('languages'));
    }

    public function toggleStatus(Language $language)
    {
        $language->update(['is_active' => !$language->is_active]);
        return redirect()->back()->with('success', 'Language status updated.');
    }
}
