<?php

namespace App\Services\Tools;

use App\Services\Engines\PdfTkEngine;

class UnlockPdfService implements ToolService
{
    public function __construct(private readonly PdfTkEngine $pdftk)
    {
    }

    public function process(string $inputPath, string $outputPath): void
    {
        $this->pdftk->unlock($inputPath, $outputPath);
    }
}
