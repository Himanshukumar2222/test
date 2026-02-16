<?php

namespace App\Services\Tools;

use App\Services\Engines\GhostscriptEngine;

class CompressPdfService implements ToolService
{
    public function __construct(private readonly GhostscriptEngine $ghostscript)
    {
    }

    public function process(string $inputPath, string $outputPath): void
    {
        $this->ghostscript->compress($inputPath, $outputPath);
    }
}
