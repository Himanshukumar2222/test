<?php

namespace App\Jobs;

use App\Services\Tools\ToolServiceRegistry;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProcessPdfToolJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(
        private readonly string $slug,
        private readonly string $inputPath,
        private readonly ?int $userId,
    ) {
    }

    public function handle(ToolServiceRegistry $registry): void
    {
        $service = $registry->forSlug($this->slug);
        $outputPath = 'temp/outputs/' . Str::uuid() . '.pdf';

        $service->process(storage_path('app/' . $this->inputPath), storage_path('app/' . $outputPath));

        // Example: attach signed URL to a persisted job result model.
        $signed = url()->temporarySignedRoute('download.file', now()->addMinutes(30), ['path' => $outputPath]);

        logger()->info('PDF job complete', [
            'user_id' => $this->userId,
            'slug' => $this->slug,
            'download_url' => $signed,
        ]);

        Storage::delete($this->inputPath);
    }
}
