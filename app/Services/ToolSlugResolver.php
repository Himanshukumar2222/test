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
            'split pdf' => 'split-pdf',
            'rotate pdf' => 'rotate-pdf',
            'extract pages' => 'extract-pdf-pages',
            'pdf to doc' => 'pdf-to-doc',
            'pdf to docx' => 'pdf-to-docx',
            'pdf to jpg' => 'pdf-to-jpg',
            'pdf to png' => 'pdf-to-png',
            'pdf to epub' => 'pdf-to-epub',
            'pdf to json' => 'pdf-to-json',
            'unlock pdf' => 'unlock-pdf',
            'protect pdf' => 'protect-pdf',
            'sign pdf' => 'sign-pdf',
            'html to pdf' => 'html-to-pdf',
            'url to pdf' => 'url-to-pdf',
            'fill pdf form' => 'fill-pdf-form',
            'remove metadata' => 'remove-pdf-metadata',
            'ocr pdf' => 'scanned-pdf-to-text',
        ];

        foreach ($map as $keyword => $slug) {
            if (str_contains($query, $keyword)) {
                return $slug;
            }
        }

        return null;
    }
}
