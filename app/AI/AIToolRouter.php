<?php

namespace App\AI;

use App\Services\ToolSlugResolver;

class AIToolRouter
{
    public function __construct(private readonly ToolSlugResolver $resolver)
    {
    }

    public function route(string $query): string
    {
        $query = mb_strtolower($query);

        if (str_contains($query, 'compress') || str_contains($query, 'reduce size')) {
            return 'compress-pdf';
        }

        if (str_contains($query, 'merge') || str_contains($query, 'combine')) {
            return 'merge-pdf';
        }

        return $this->resolver->resolveFromKeyword($query) ?? 'compress-pdf';
    }
}
