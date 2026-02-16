<?php

namespace App\Services;

class FileSanitizer
{
    public function sanitize(string $name): string
    {
        $name = preg_replace('/[^A-Za-z0-9._-]/', '-', $name) ?? 'file.pdf';
        return trim($name, '-');
    }
}
