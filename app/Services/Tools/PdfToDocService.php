<?php

namespace App\Services\Tools;

use App\Services\Engines\LibreOfficeEngine;

class PdfToDocService implements ToolService
{
    public function __construct(private readonly LibreOfficeEngine $libreOffice)
    {
    }

    public function process(string $inputPath, string $outputPath): void
    {
        $this->libreOffice->convert($inputPath, 'doc', $outputPath);
    }
}
