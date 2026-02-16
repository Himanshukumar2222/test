<?php

namespace App\Services\Engines;

class GhostscriptEngine
{
    public function compress(string $input, string $output): void
    {
        $cmd = sprintf('gs -sDEVICE=pdfwrite -dCompatibilityLevel=1.4 -dPDFSETTINGS=/ebook -o %s %s', escapeshellarg($output), escapeshellarg($input));
        exec($cmd);
    }
}
