<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Support\HomeContent;
use App\Support\MediaLibrary;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SiteContentController extends Controller
{
    // ── Home page content ───────────────────────────────────────────────
    public function home()
    {
        return view('admin.content.home', [
            'schema' => HomeContent::schema(),
            'content' => HomeContent::get(),
        ]);
    }

    public function saveHome(Request $request)
    {
        $schema = HomeContent::schema();

        // Every text is optional (empty = use the default) and length-capped.
        $rules = ['c' => 'array'];
        foreach ($request->allFiles() as $name => $file) {
            if (str_starts_with($name, 'img__')) {
                $rules[$name] = 'nullable|image|max:8192';
            }
        }
        $request->validate($rules, ['*.image' => 'Please choose an image file.', '*.max' => 'Images can be at most 8 MB.']);

        $input = $request->input('c', []);
        $reset = array_keys(array_filter((array) $request->input('reset_img', [])));
        $saved = json_decode((string) Setting::get(HomeContent::SETTING, ''), true) ?: [];
        $clean = fn ($v, $max = 3000) => is_string($v) ? mb_substr(trim(str_replace("\r\n", "\n", $v)), 0, $max) : '';
        $image = function (string $inputName, ?string $now) use ($request, $reset) {
            if (in_array($inputName, $reset, true)) {
                return '';                                   // back to the default image
            }

            return MediaLibrary::fromRequest($request, $inputName, 'site') ?? ($now ?? '');
        };

        $data = [];
        foreach ($schema as $sKey => $section) {
            foreach ($section['fields'] as $fKey => $field) {
                $value = $input[$sKey][$fKey] ?? null;

                if ($field['type'] === 'image') {
                    $data[$sKey][$fKey] = $image(HomeContent::imageInput($sKey, $fKey), $saved[$sKey][$fKey] ?? '');
                } elseif ($field['type'] === 'group') {
                    foreach ($field['default'] as $i => $def) {
                        foreach ($field['fields'] as $k => $sub) {
                            $data[$sKey][$fKey][$i][$k] = $sub['type'] === 'image'
                                ? $image(HomeContent::imageInput($sKey, $fKey, $i, $k), $saved[$sKey][$fKey][$i][$k] ?? '')
                                : $clean($value[$i][$k] ?? '');
                        }
                    }
                } elseif ($field['type'] === 'repeater') {
                    $items = [];
                    foreach (array_values(is_array($value) ? $value : []) as $row) {
                        $item = [];
                        foreach ($field['fields'] as $k => $sub) {
                            $item[$k] = $clean($row[$k] ?? '');
                        }
                        if (implode('', $item) !== '') {
                            $items[] = $item;
                        }
                    }
                    $data[$sKey][$fKey] = array_slice($items, 0, $field['max'] ?? 20);
                } else {
                    $data[$sKey][$fKey] = $clean($value, $field['type'] === 'textarea' ? 3000 : 300);
                }
            }
        }

        Setting::set(HomeContent::SETTING, json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));

        $tab = preg_replace('/[^a-z]/', '', (string) $request->input('_tab', ''));

        return redirect()->to(route('admin.content.home').($tab ? '#'.$tab : ''))->with('success', 'Home page saved.');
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
}
