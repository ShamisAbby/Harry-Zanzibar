<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MediaFile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MediaController extends Controller
{
    public function index(Request $request)
    {
        $query = MediaFile::latest();

        if ($request->filled('search')) {
            $query->where('name', 'like', '%'.$request->search.'%');
        }

        $files = $query->paginate(24)->withQueryString();

        return view('admin.media.index', compact('files'));
    }

    public function upload(Request $request)
    {
        $request->validate([
            'files' => 'required|array',
            'files.*' => 'file|max:10240|mimes:jpg,jpeg,png,webp,gif,svg,pdf',
        ]);

        $created = [];

        foreach ($request->file('files', []) as $file) {
            $path = $file->store('media', 'public');

            $created[] = MediaFile::create([
                'name' => $file->getClientOriginalName(),
                'file_path' => $path,
                'mime_type' => $file->getMimeType(),
                'size' => $file->getSize(),
                'disk' => 'public',
            ]);
        }

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'files' => collect($created)->map(fn ($m) => [
                    'id' => $m->id,
                    'url' => $m->url,
                    'name' => $m->name,
                ]),
            ]);
        }

        return back()->with('success', count($created).' Datei(en) hochgeladen.');
    }

    public function destroy(MediaFile $media)
    {
        Storage::disk($media->disk)->delete($media->file_path);
        $media->delete();

        return back()->with('success', 'Datei wurde gelöscht.');
    }
}
