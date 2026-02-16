<?php

namespace App\Services\Engines;

class WkHtmlToPdfEngine
{
    public function fromHtmlFile(string $inputHtml, string $outputPdf): void
    {
        exec(sprintf('wkhtmltopdf %s %s', escapeshellarg($inputHtml), escapeshellarg($outputPdf)));
    }
}
