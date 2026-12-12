<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MediaFile;
use App\Support\MediaLibrary;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MediaController extends Controller
{
    private const SORTS = [
        'newest' => ['created_at', 'desc'],
        'oldest' => ['created_at', 'asc'],
        'name' => ['name', 'asc'],
        'largest' => ['size', 'desc'],
    ];

    public function index(Request $request)
    {
        // First visit: pull in images that were uploaded before every upload
        // was registered here (tour photos, hero slides, site images …).
        if (MediaFile::count() === 0) {
            MediaLibrary::importExisting();
        }

        $query = $this->filtered($request);
        [$col, $dir] = self::SORTS[$request->query('sort')] ?? self::SORTS['newest'];
        $files = $query->orderBy($col, $dir)->orderByDesc('id')->paginate(36)->withQueryString();

        $usage = MediaLibrary::usageMap();

        $stats = [
            'total' => MediaFile::count(),
            'images' => MediaFile::where('mime_type', 'like', 'image/%')->count(),
            'size' => (int) MediaFile::sum('size'),
            'unused' => MediaFile::whereNotIn('file_path', array_keys($usage))->count(),
        ];

        return view('admin.media.index', compact('files', 'usage', 'stats'));
    }

    /** JSON feed for the media picker modal (images only). */
    public function browse(Request $request)
    {
        $files = $this->filtered($request->merge(['type' => 'image']))
            ->latest()->orderByDesc('id')
            ->paginate(30);

        return response()->json([
            'data' => $files->getCollection()->map(fn (MediaFile $m) => $this->payload($m))->values(),
            'next_page' => $files->hasMorePages() ? $files->currentPage() + 1 : null,
            'total' => $files->total(),
        ]);
    }

    public function upload(Request $request)
    {
        $request->validate([
            'files' => 'required|array|max:30',
            'files.*' => 'file|max:10240|mimes:jpg,jpeg,png,webp,gif,svg,pdf',
        ], [
            'files.*.max' => 'Each file can be at most 10 MB.',
            'files.*.mimes' => 'Only images (jpg, png, webp, gif, svg) and PDF files can be uploaded.',
        ]);

        $created = [];
        foreach ($request->file('files', []) as $file) {
            $path = MediaLibrary::store($file, 'media');
            $created[] = MediaFile::where('file_path', $path)->first();
        }

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'files' => collect($created)->filter()->map(fn ($m) => $this->payload($m))->values(),
            ]);
        }

        return back()->with('success', count($created).' file(s) uploaded.');
    }

    public function update(Request $request, MediaFile $media)
    {
        $data = $request->validate(['name' => 'required|string|max:255']);
        $media->update($data);

        if ($request->wantsJson()) {
            return response()->json(['success' => true, 'name' => $media->name]);
        }

        return back()->with('success', 'File renamed.');
    }

    public function destroy(MediaFile $media)
    {
        $uses = MediaLibrary::usages($media->file_path);
        if ($uses) {
            return back()->with('error', '"'.$media->name.'" is still used ('.count($uses).'×): '.collect($uses)->pluck('label')->implode(', ').'. Replace it there first.');
        }

        Storage::disk($media->disk ?: 'public')->delete($media->file_path);
        $media->delete();

        return back()->with('success', 'File deleted.');
    }

    public function bulkDestroy(Request $request)
    {
        $ids = $request->validate(['ids' => 'required|array', 'ids.*' => 'integer'])['ids'];
        $usage = MediaLibrary::usageMap();

        $deleted = 0;
        $skipped = 0;
        foreach (MediaFile::whereIn('id', $ids)->get() as $media) {
            if (isset($usage[$media->file_path])) {
                $skipped++;
                continue;
            }
            Storage::disk($media->disk ?: 'public')->delete($media->file_path);
            $media->delete();
            $deleted++;
        }

        $msg = $deleted.' '.($deleted === 1 ? 'file' : 'files').' deleted.';
        if ($skipped) {
            return back()->with('warning', $msg.' '.$skipped.' still in use and kept.');
        }

        return back()->with('success', $msg);
    }

    public function import()
    {
        $count = MediaLibrary::importExisting();

        return back()->with('success', $count
            ? $count.' existing '.($count === 1 ? 'image was' : 'images were').' added to the library.'
            : 'All images on the site are already in the library.');
    }

    private function filtered(Request $request)
    {
        $query = MediaFile::query();

        if ($request->filled('search')) {
            $term = '%'.$request->search.'%';
            $query->where(fn ($q) => $q->where('name', 'like', $term)->orWhere('file_path', 'like', $term));
        }

        match ($request->query('type', $request->input('type'))) {
            'image' => $query->where('mime_type', 'like', 'image/%'),
            'document' => $query->where('mime_type', 'not like', 'image/%'),
            default => null,
        };

        if ($request->query('usage') === 'unused') {
            $query->whereNotIn('file_path', array_keys(MediaLibrary::usageMap()));
        }

        return $query;
    }

    private function payload(MediaFile $m): array
    {
        $dims = $m->dimensions;

        return [
            'id' => $m->id,
            'name' => $m->name,
            'url' => $m->url,
            'path' => $m->file_path,
            'is_image' => $m->is_image,
            'size' => $m->formatted_size,
            'dimensions' => $dims ? $dims[0].' × '.$dims[1] : null,
        ];
    }
}
