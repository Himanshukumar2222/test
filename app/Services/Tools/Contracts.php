<?php

namespace App\Services\Tools;

interface ToolService
{
    public function process(string $inputPath, string $outputPath): void;
}
