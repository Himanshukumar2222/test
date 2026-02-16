<?php

namespace App\Services\Engines;

class TcpdfEngine
{
    public function sign(string $inputPdf, string $outputPdf): void
    {
        copy($inputPdf, $outputPdf);
    }
}
