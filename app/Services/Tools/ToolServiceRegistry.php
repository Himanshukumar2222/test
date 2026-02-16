<?php

namespace App\Services\Tools;

use InvalidArgumentException;

class ToolServiceRegistry
{
    public function __construct(
        private readonly CompressPdfService $compress,
        private readonly MergePdfService $merge,
        private readonly PdfToDocService $pdfToDoc,
        private readonly UnlockPdfService $unlock,
        private readonly DigitalSignatureService $sign,
        private readonly HtmlToPdfService $htmlToPdf,
    ) {
    }

    public function forSlug(string $slug): ToolService
    {
        return match ($slug) {
            'compress-pdf' => $this->compress,
            'merge-pdf' => $this->merge,
            'pdf-to-doc' => $this->pdfToDoc,
            'unlock-pdf' => $this->unlock,
            'sign-pdf' => $this->sign,
            'html-to-pdf' => $this->htmlToPdf,
            default => throw new InvalidArgumentException("No tool service for slug [$slug]"),
        };
    }
}
