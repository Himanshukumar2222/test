<?php

namespace App\Services\Tools;

use App\Services\Engines\WkHtmlToPdfEngine;

class HtmlToPdfService implements ToolService
{
    public function __construct(private readonly WkHtmlToPdfEngine $wkhtml)
    {
    }

    public function process(string $inputPath, string $outputPath): void
    {
        $this->wkhtml->fromHtmlFile($inputPath, $outputPath);
    }
}
