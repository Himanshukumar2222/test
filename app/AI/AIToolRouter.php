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

        if (str_contains($query, 'unlock') || str_contains($query, 'remove password')) {
            return 'unlock-pdf';
        }

        if (str_contains($query, 'word') || str_contains($query, 'docx')) {
            return 'pdf-to-docx';
        }

        return $this->resolver->resolveFromKeyword($query) ?? 'compress-pdf';
    }
}
