<?php

namespace App\Services\Engines;

class PdfTkEngine
{
    public function merge(array $inputs, string $output): void
    {
        $cmd = sprintf('pdftk %s cat output %s', implode(' ', array_map('escapeshellarg', $inputs)), escapeshellarg($output));
        exec($cmd);
    }

    public function unlock(string $input, string $output): void
    {
        exec(sprintf('pdftk %s output %s', escapeshellarg($input), escapeshellarg($output)));
    }
}
