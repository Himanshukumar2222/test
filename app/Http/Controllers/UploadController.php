<?php

namespace App\Http\Controllers;

use App\Jobs\ProcessPdfToolJob;
use App\Services\FileSanitizer;
use Illuminate\Http\Request;

class UploadController
{
    public function __invoke(Request $request, string $slug, FileSanitizer $sanitizer)
    {
        $request->validate([
            'file' => ['required', 'file', 'mimes:pdf,doc,docx,png,jpg,jpeg,webp', 'max:' . (config('tools.max_upload_mb') * 1024)],
        ]);

        $file = $request->file('file');
        $safeName = $sanitizer->sanitize($file->getClientOriginalName());
        $path = $file->storeAs('temp/uploads', $safeName);

        ProcessPdfToolJob::dispatch($slug, $path, $request->user()?->id);

        return back()->with('status', 'File uploaded. Processing started.');
    }
}
