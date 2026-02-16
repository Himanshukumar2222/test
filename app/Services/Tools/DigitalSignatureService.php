<?php

namespace App\Services\Tools;

use App\Services\Engines\TcpdfEngine;

class DigitalSignatureService implements ToolService
{
    public function __construct(private readonly TcpdfEngine $tcpdf)
    {
    }

    public function process(string $inputPath, string $outputPath): void
    {
        $this->tcpdf->sign($inputPath, $outputPath);
    }
}
