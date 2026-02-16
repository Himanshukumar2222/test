<?php

namespace App\Services\Engines;

class FpdiEngine
{
    public function importPages(string $input): array
    {
        return ['source' => $input, 'pages' => []];
    }
}
