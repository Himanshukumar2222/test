<?php

namespace App\Services;

class ToolPageFactory
{
    public function build(array $tool): array
    {
        return [
            'hero' => [
                'title' => $tool['tool_name'] . ' Online Free',
                'description' => $tool['description'],
                'cta' => 'Upload File',
            ],
            'seo' => [
                'title' => $tool['tool_name'] . ' Online Free',
                'description' => 'Convert, edit, compress using ' . $tool['tool_name'],
            ],
            'faq_schema' => $this->buildFaqSchema($tool['faq'] ?? []),
            'download' => [
                'heading' => 'Download your processed file',
            ],
        ];
    }

    private function buildFaqSchema(array $faq): array
    {
        return [
            '@context' => 'https://schema.org',
            '@type' => 'FAQPage',
            'mainEntity' => array_map(fn ($item) => [
                '@type' => 'Question',
                'name' => $item['q'],
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => $item['a'],
                ],
            ], $faq),
        ];
    }
}
