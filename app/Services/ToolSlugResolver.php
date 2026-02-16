<?php

namespace App\Services;

class ToolSlugResolver
{
    public function resolveFromKeyword(string $query): ?string
    {
        $query = mb_strtolower(trim($query));
        $map = [
            'compress pdf' => 'compress-pdf',
            'reduce pdf size' => 'compress-pdf',
            'optimize pdf' => 'compress-pdf',
            'combine pdf' => 'merge-pdf',
            'merge pdf' => 'merge-pdf',
            'pdf to doc' => 'pdf-to-doc',
            'unlock pdf' => 'unlock-pdf',
            'sign pdf' => 'sign-pdf',
            'html to pdf' => 'html-to-pdf',
        ];

        foreach ($map as $keyword => $slug) {
            if (str_contains($query, $keyword)) {
                return $slug;
            }
        }

        return null;
    }
}
