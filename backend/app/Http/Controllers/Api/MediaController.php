<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Media;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class MediaController extends Controller
{
    // GET /media
    public function index(Request $request)
    {
        $media = Media::orderBy('id', 'desc')->paginate(20);

        $media->getCollection()->transform(function ($m) {
            return [
                'id' => $m->id,
                'filename' => $m->filename,
                'url' => $m->url,
                'mime' => $m->mime,
                'size' => $m->size,
                'created_at' => $m->created_at,
            ];
        });

        return response()->json($media);
    }

    // POST /media/upload
    public function upload(Request $request)
    {
        $request->validate([
            'file' => 'required|file|max:5120', // 5MB
        ]);

        $file = $request->file('file');
        $filename = Str::random(40) . '.' . $file->getClientOriginalExtension();
        $path = $file->storeAs('media', $filename, 'public');

        $media = Media::create([
            'filename' => 'media/' . $filename,
            'mime' => $file->getMimeType(),
            'size' => $file->getSize(),
            'disk' => 'public',
        ]);

        return response()->json([
            'id' => $media->id,
            'filename' => $media->filename,
            'url' => $media->url,
            'mime' => $media->mime,
            'size' => $media->size,
        ], 201);
    }

    // DELETE /media/{id}
    public function destroy(Media $media)
    {
        Storage::disk($media->disk)->delete($media->filename);

        $media->delete();

        return response()->json(['message' => 'Deleted'], 200);
    }
}
