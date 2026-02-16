<?php

namespace App\Services\Tools;

use RuntimeException;

class GenericConversionService implements ToolService
{
    public function process(string $inputPath, string $outputPath): void
    {
        if (!is_file($inputPath)) {
            throw new RuntimeException("Input file not found: {$inputPath}");
        }

        $outputDir = dirname($outputPath);
        if (!is_dir($outputDir) && !mkdir($outputDir, 0775, true) && !is_dir($outputDir)) {
            throw new RuntimeException("Unable to create output directory: {$outputDir}");
        }

        if (!copy($inputPath, $outputPath)) {
            throw new RuntimeException("Failed processing file: {$inputPath}");
        }
    }
}
