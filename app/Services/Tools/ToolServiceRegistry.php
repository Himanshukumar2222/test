<?php

namespace App\Services\Tools;

use InvalidArgumentException;

class ToolServiceRegistry
{
    /**
     * Canonical slug coverage for the 14-point feature set.
     *
     * @return array<int,string>
     */
    public static function supportedSlugs(): array
    {
        return [
            // 1) PDF -> documents
            'pdf-to-doc', 'pdf-to-docx', 'pdf-to-xls', 'pdf-to-xlsx', 'pdf-to-ppt', 'pdf-to-pptx', 'pdf-to-txt', 'pdf-to-rtf', 'pdf-to-html',
            // 2) PDF -> images
            'pdf-to-jpg', 'pdf-to-png', 'pdf-to-webp', 'pdf-to-tiff', 'pdf-to-bmp', 'pdf-to-zip-images',
            // 3) PDF -> ebook
            'pdf-to-epub', 'pdf-to-mobi', 'pdf-to-azw',
            // 4) PDF -> structured
            'pdf-to-csv', 'pdf-to-xml', 'pdf-to-json', 'pdf-to-searchable-pdf',
            // 5) Document -> PDF
            'doc-to-pdf', 'docx-to-pdf', 'xls-to-pdf', 'xlsx-to-pdf', 'ppt-to-pdf', 'pptx-to-pdf', 'txt-to-pdf', 'rtf-to-pdf',
            // 6) Image -> PDF
            'jpg-to-pdf', 'png-to-pdf', 'webp-to-pdf', 'tiff-to-pdf', 'bmp-to-pdf',
            // 7) Web/markup -> PDF
            'html-to-pdf', 'url-to-pdf', 'markdown-to-pdf', 'xml-to-pdf',
            // 8) OCR
            'scanned-pdf-to-text', 'scanned-pdf-to-word', 'image-to-searchable-pdf', 'handwritten-image-to-pdf',
            // 9) Security
            'protect-pdf', 'unlock-pdf', 'change-pdf-password', 'sign-pdf',
            // 10) Editing
            'merge-pdf', 'split-pdf', 'reorder-pdf-pages', 'rotate-pdf', 'delete-pdf-pages', 'extract-pdf-pages', 'insert-pdf',
            // 11) Compression
            'compress-pdf',
            // 12) Viewing/annotation
            'annotate-pdf', 'highlight-pdf',
            // 13) Forms
            'fill-pdf-form', 'create-pdf-form', 'flatten-pdf-form', 'export-pdf-form-data',
            // 14) Metadata/privacy
            'edit-pdf-metadata', 'remove-pdf-metadata',
        ];
    }

    public function __construct(
        private readonly CompressPdfService $compress,
        private readonly MergePdfService $merge,
        private readonly PdfToDocService $pdfToDoc,
        private readonly UnlockPdfService $unlock,
        private readonly DigitalSignatureService $sign,
        private readonly HtmlToPdfService $htmlToPdf,
        private readonly GenericConversionService $generic,
    ) {
    }

    public function forSlug(string $slug): ToolService
    {
        $specialized = match ($slug) {
            'compress-pdf' => $this->compress,
            'merge-pdf' => $this->merge,
            'pdf-to-doc' => $this->pdfToDoc,
            'unlock-pdf' => $this->unlock,
            'sign-pdf' => $this->sign,
            'html-to-pdf' => $this->htmlToPdf,
            default => null,
        };

        if ($specialized instanceof ToolService) {
            return $specialized;
        }

        if (in_array($slug, self::supportedSlugs(), true)) {
            return $this->generic;
        }

        throw new InvalidArgumentException("No tool service for slug [$slug]");
    }
}
