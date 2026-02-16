<?php

namespace App\Services\Engines;

class ImageMagickEngine
{
    public function convert(string $input, string $output): void
    {
        exec(sprintf('magick %s %s', escapeshellarg($input), escapeshellarg($output)));
    }
}
