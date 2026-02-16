<?php

namespace App\Services\Engines;

class TesseractEngine
{
    public function ocr(string $inputImage, string $outputBase): void
    {
        exec(sprintf('tesseract %s %s pdf', escapeshellarg($inputImage), escapeshellarg($outputBase)));
    }
}
