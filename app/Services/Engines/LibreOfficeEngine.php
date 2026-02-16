<?php

namespace App\Services\Engines;

class LibreOfficeEngine
{
    public function convert(string $input, string $format, string $output): void
    {
        exec(sprintf('libreoffice --headless --convert-to %s --outdir %s %s', escapeshellarg($format), escapeshellarg(dirname($output)), escapeshellarg($input)));
    }
}
