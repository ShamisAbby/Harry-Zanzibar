<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Support\ContentStore;
use App\Support\HomeContent;
use App\Support\LayoutContent;
use App\Support\MediaLibrary;
use Illuminate\Http\Request;

class SiteContentController extends Controller
{
    // ── Home page content ───────────────────────────────────────────────
    public function home()
    {
        return $this->editor(HomeContent::class, 'admin.content.home', 'Home Page', 'Edit every text and photo on the home page.', route('home'), 'Save home page');
    }

    public function saveHome(Request $request)
    {
        return $this->saveStore($request, HomeContent::class, 'admin.content.home', 'Home page saved.');
    }

    // ── Header, menus & footer ──────────────────────────────────────────
    public function layout()
    {
        return $this->editor(LayoutContent::class, 'admin.content.layout', 'Header & Footer', 'Edit the header, menus and footer shown on every page.', route('home'), 'Save header & footer');
    }

    public function saveLayout(Request $request)
    {
        $response = $this->saveStore($request, LayoutContent::class, 'admin.content.layout', 'Header & footer saved.');
        \Illuminate\Support\Facades\Cache::forget('nav.tour-menu');

        return $response;
    }

    // ── Shared editor for schema-based content (ContentStore) ───────────
    /** @param class-string<ContentStore> $store */
    private function editor(string $store, string $route, string $title, string $intro, string $preview, string $saveLabel)
    {
        return view('admin.content.editor', [
            'store' => $store,
            'schema' => $store::schema(),
            'content' => $store::get(),
            'action' => route($route),
            'pageTitle' => $title,
            'intro' => $intro,
            'previewUrl' => $preview,
            'saveLabel' => $saveLabel,
        ]);
    }

    /** @param class-string<ContentStore> $store */
    private function saveStore(Request $request, string $store, string $route, string $message)
    {
        $schema = $store::schema();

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
        $saved = json_decode((string) Setting::get($store::SETTING, ''), true) ?: [];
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
                    $data[$sKey][$fKey] = $image($store::imageInput($sKey, $fKey), $saved[$sKey][$fKey] ?? '');
                } elseif ($field['type'] === 'group') {
                    foreach ($field['default'] as $i => $def) {
                        foreach ($field['fields'] as $k => $sub) {
                            $data[$sKey][$fKey][$i][$k] = $sub['type'] === 'image'
                                ? $image($store::imageInput($sKey, $fKey, $i, $k), $saved[$sKey][$fKey][$i][$k] ?? '')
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

        Setting::set($store::SETTING, json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));

        $tab = preg_replace('/[^a-z]/', '', (string) $request->input('_tab', ''));

        return redirect()->to(route($route).($tab ? '#'.$tab : ''))->with('success', $message);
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
}
