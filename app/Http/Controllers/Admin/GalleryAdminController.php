<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Tour;
use App\Support\GalleryContent;
use Illuminate\Http\Request;

/** Admin → Gallery: the photos shown on the public /galerie page. */
class GalleryAdminController extends Controller
{
    public function index()
    {
        $items = collect(GalleryContent::items())->map(function ($item) {
            $path = ltrim((string) ($item['path'] ?? ''), '/');

            return [
                'path' => $path,
                'url' => asset('storage/'.$path),
                'caption' => (string) ($item['caption'] ?? ''),
                'tour_id' => $item['tour_id'] ?? null,
                'missing' => ! is_file(storage_path('app/public/'.$path)),
            ];
        })->values();

        return view('admin.gallery.index', [
            'items' => $items,
            'tours' => Tour::orderBy('title')->get(['id', 'title', 'is_active']),
            'isCustom' => GalleryContent::isCustom(),
        ]);
    }

    public function save(Request $request)
    {
        $request->validate([
            'items' => 'nullable|array|max:300',
            'items.*.path' => 'required|string|max:500',
            'items.*.caption' => 'nullable|string|max:200',
            'items.*.tour_id' => 'nullable|integer|exists:tours,id',
        ]);

        $items = [];
        $seen = [];
        foreach ((array) $request->input('items', []) as $row) {
            $path = ltrim(str_replace(['..', '\\'], '', (string) $row['path']), '/');
            // only real files in public storage (no paths outside it, no duplicates)
            if ($path === '' || isset($seen[$path]) || ! is_file(storage_path('app/public/'.$path))) {
                continue;
            }
            $seen[$path] = true;
            $items[] = [
                'path' => $path,
                'caption' => trim((string) ($row['caption'] ?? '')),
                'tour_id' => ! empty($row['tour_id']) ? (int) $row['tour_id'] : null,
            ];
        }

        GalleryContent::save($items);

        return redirect()->route('admin.gallery.index')->with('success', 'Gallery saved – '.count($items).' '.(count($items) === 1 ? 'photo' : 'photos').' on the website.');
    }
}
