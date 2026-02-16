<?php

return [
    'categories' => [
        'pdf_to_documents' => ['PDF to DOC', 'PDF to DOCX', 'PDF to XLS', 'PDF to XLSX', 'PDF to PPT', 'PDF to PPTX', 'PDF to TXT', 'PDF to RTF', 'PDF to HTML'],
        'pdf_to_images' => ['PDF to JPG', 'PDF to PNG', 'PDF to WEBP', 'PDF to TIFF', 'PDF to BMP', 'PDF to ZIP'],
        'pdf_to_ebook' => ['PDF to EPUB', 'PDF to MOBI', 'PDF to AZW'],
        'pdf_to_data' => ['PDF to CSV', 'PDF to XML', 'PDF to JSON', 'Searchable OCR PDF'],
        'document_to_pdf' => ['DOC to PDF', 'XLS to PDF', 'PPT to PDF'],
        'image_to_pdf' => ['JPG to PDF', 'PNG to PDF', 'Image reorder to PDF'],
        'web_to_pdf' => ['HTML to PDF', 'URL to PDF'],
        'ocr' => ['OCR PDF', 'Image OCR'],
        'security' => ['Protect PDF', 'Unlock PDF', 'Digital Signature'],
        'editing' => ['Merge PDF', 'Split PDF', 'Rotate PDF', 'Extract Pages'],
        'compression' => ['Compress PDF'],
        'viewer_annotation' => ['PDF Viewer', 'Annotate PDF'],
        'forms' => ['Fill PDF Form', 'Create PDF Form'],
        'metadata_privacy' => ['Edit Metadata', 'Remove Metadata'],
    ],

    'definitions' => [
        [
            'tool_name' => 'Compress PDF',
            'slug' => 'compress-pdf',
            'description' => 'Reduce PDF file size while preserving quality.',
            'faq' => [
                ['q' => 'Does compression reduce quality?', 'a' => 'Compression applies an optimized profile to preserve readability.'],
                ['q' => 'What is max upload size?', 'a' => 'Upload limit is controlled by server config and app limits.'],
            ],
            'category' => 'compression',
            'keywords' => ['compress pdf', 'reduce pdf size', 'pdf optimizer'],
        ],
        [
            'tool_name' => 'Merge PDF',
            'slug' => 'merge-pdf',
            'description' => 'Combine multiple PDF files into one document.',
            'faq' => [
                ['q' => 'Can I reorder files?', 'a' => 'Yes, file ordering is supported before merge.'],
            ],
            'category' => 'editing',
            'keywords' => ['merge pdf', 'combine pdf'],
        ],
        [
            'tool_name' => 'PDF to DOC',
            'slug' => 'pdf-to-doc',
            'description' => 'Convert PDF documents to editable DOC files.',
            'faq' => [
                ['q' => 'Is formatting preserved?', 'a' => 'Most formatting is preserved depending on source complexity.'],
            ],
            'category' => 'pdf_to_documents',
            'keywords' => ['pdf to doc', 'convert pdf to word'],
        ],
        [
            'tool_name' => 'Unlock PDF',
            'slug' => 'unlock-pdf',
            'description' => 'Remove PDF password protection from accessible files.',
            'faq' => [
                ['q' => 'Is this legal?', 'a' => 'Use only on files you own or have permission to edit.'],
            ],
            'category' => 'security',
            'keywords' => ['unlock pdf', 'remove pdf password'],
        ],
        [
            'tool_name' => 'Sign PDF',
            'slug' => 'sign-pdf',
            'description' => 'Apply digital signatures to PDF files (PFX/PEM).',
            'faq' => [
                ['q' => 'What cert formats are accepted?', 'a' => 'PFX and PEM certificate bundles are supported.'],
            ],
            'category' => 'security',
            'keywords' => ['sign pdf', 'digital signature pdf'],
        ],
        [
            'tool_name' => 'HTML to PDF',
            'slug' => 'html-to-pdf',
            'description' => 'Render HTML into high-quality PDF output.',
            'faq' => [
                ['q' => 'Which engine is used?', 'a' => 'wkhtmltopdf wrapper is used for rendering.'],
            ],
            'category' => 'web_to_pdf',
            'keywords' => ['html to pdf', 'webpage to pdf'],
        ],
    ],

    'max_upload_mb' => env('PDF_MAX_UPLOAD_MB', 100),
];
