<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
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

        return redirect()->route('admin.content.home')->with('success', 'Startseiten-Text wurde gespeichert.');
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

        return redirect()->route('admin.content.about')->with('success', 'Über-uns-Text wurde gespeichert.');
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
        $request->validate([
            'hero_image_1' => 'nullable|image|max:8192',
            'hero_image_2' => 'nullable|image|max:8192',
            'hero_image_3' => 'nullable|image|max:8192',
            'about_image' => 'nullable|image|max:8192',
            'cta_image' => 'nullable|image|max:8192',
        ]);

        foreach (self::IMAGE_KEYS as $key) {
            if ($request->hasFile($key)) {
                $old = Setting::get($key);
                if ($old) {
                    Storage::disk('public')->delete($old);
                }
                Setting::set($key, $request->file($key)->store('site', 'public'));
            }
        }

        return redirect()->route('admin.content.images')->with('success', 'Bilder wurden aktualisiert.');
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

        return redirect()->route('admin.content.colors')->with('success', 'Farben wurden aktualisiert.');
    }
}
