<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Support\MediaLibrary;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SiteContentController extends Controller
{
    // ── Home page content ───────────────────────────────────────────────
    public function home()
    {
        $homeIntroText = Setting::get('home_intro_text', '');

        return view('admin.content.home', compact('homeIntroText'));
    }

    public function saveHome(Request $request)
    {
        $validated = $request->validate([
            'home_intro_text' => 'nullable|string|max:2000',
        ]);

        Setting::set('home_intro_text', $validated['home_intro_text'] ?? '');

        return redirect()->route('admin.content.home')->with('success', 'Home page text saved.');
    }

    // ── About page content ──────────────────────────────────────────────
    public function about()
    {
        $aboutIntroText = Setting::get('about_intro_text', '');

        return view('admin.content.about', compact('aboutIntroText'));
    }

    public function saveAbout(Request $request)
    {
        $validated = $request->validate([
            'about_intro_text' => 'nullable|string|max:2000',
        ]);

        Setting::set('about_intro_text', $validated['about_intro_text'] ?? '');

        return redirect()->route('admin.content.about')->with('success', 'About page text saved.');
    }

    // ── Site images (hero fallbacks, about, CTA) ────────────────────────
    private const IMAGE_KEYS = ['hero_image_1', 'hero_image_2', 'hero_image_3', 'about_image', 'cta_image'];

    public function images()
    {
        $images = [];
        foreach (self::IMAGE_KEYS as $key) {
            $images[$key] = Setting::get($key, '');
        }

        return view('admin.content.images', compact('images'));
    }

    public function saveImages(Request $request)
    {
        $rules = [];
        foreach (self::IMAGE_KEYS as $key) {
            $rules[$key] = 'nullable|image|max:8192';
            $rules[$key.'_media'] = 'nullable|integer|exists:media_files,id';
        }
        $request->validate($rules);

        foreach (self::IMAGE_KEYS as $key) {
            // New upload or a library pick; the old file stays in the Media Library.
            if ($image = MediaLibrary::fromRequest($request, $key, 'site')) {
                Setting::set($key, $image);
            }
        }

        return redirect()->route('admin.content.images')->with('success', 'Images updated.');
    }

    // ── Brand colors ─────────────────────────────────────────────────────
    public function colors()
    {
        $colors = [
            'color_primary' => Setting::get('color_primary', '#0E7490'),
            'color_secondary' => Setting::get('color_secondary', '#F4B942'),
            'color_accent' => Setting::get('color_accent', '#0F172A'),
        ];

        return view('admin.content.colors', compact('colors'));
    }

    public function saveColors(Request $request)
    {
        $validated = $request->validate([
            'color_primary' => 'required|regex:/^#[0-9A-Fa-f]{6}$/',
            'color_secondary' => 'required|regex:/^#[0-9A-Fa-f]{6}$/',
            'color_accent' => 'required|regex:/^#[0-9A-Fa-f]{6}$/',
        ]);

        foreach ($validated as $key => $value) {
            Setting::set($key, $value);
        }

        return redirect()->route('admin.content.colors')->with('success', 'Colours updated.');
    }
}
