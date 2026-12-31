<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class UploadController extends Controller
{
    private const IMAGES = ['jpg'=>'image/jpeg','jpeg'=>'image/jpeg','png'=>'image/png','svg'=>'image/svg+xml','webp'=>'image/webp'];
    private const FILES  = ['pdf'=>'application/pdf','zip'=>'application/zip','csv'=>'text/csv','txt'=>'text/plain',
        'svg'=>'image/svg+xml','png'=>'image/png','docx'=>'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
        'pptx'=>'application/vnd.openxmlformats-officedocument.presentationml.presentation'];

    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'file' => ['required','file','max:15360'],
            'kind' => ['required','in:image,resource'],
        ]);
        $file = $request->file('file');
        $ext = strtolower($file->getClientOriginalExtension());
        $allowed = $request->string('kind') === 'image' ? self::IMAGES : self::FILES;
        if (! isset($allowed[$ext])) return response()->json(['error'=>'File type not allowed'], 422);

        $mime = $file->getMimeType();
        if ($request->string('kind') === 'image' && ! str_starts_with($mime, 'image/')) {
            return response()->json(['error'=>'Invalid MIME type'], 422);
        }
        // SVG is XML: reject script/foreignObject payloads before storage.
        if ($ext === 'svg' && preg_match('/<script|on\w+\s*=|foreignObject|javascript:/i', file_get_contents($file->getRealPath()))) {
            return response()->json(['error'=>'Unsafe SVG content'], 422);
        }
        $name = date('Ymd') . '-' . Str::random(16) . '.' . $ext;
        $dir = $request->string('kind') === 'image' ? 'public/previews' : 'resources/downloads';
        $dest = base_path($dir);
        if (! is_dir($dest)) mkdir($dest, 0755, true);
        $file->move($dest, $name);
        $path = $request->string('kind') === 'image' ? '/previews/'.$name : $name;
        return response()->json(['path'=>$path,'name'=>$file->getClientOriginalName(),'size'=>filesize($dest.'/'.$name)]);
    }
}
