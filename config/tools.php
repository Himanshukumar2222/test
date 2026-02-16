<?php

$definitions = [];

$add = function (string $toolName, string $slug, string $description, string $category, array $keywords = []) use (&$definitions): void {
    $definitions[] = [
        'tool_name' => $toolName,
        'slug' => $slug,
        'description' => $description,
        'faq' => [
            ['q' => 'Is this secure?', 'a' => 'Yes. Files are processed temporarily and cleaned by scheduler.'],
            ['q' => 'Do you support batch flow?', 'a' => 'Yes. Queue-based processing supports scalable workloads.'],
        ],
        'category' => $category,
        'keywords' => $keywords,
    ];
};

// 1) PDF -> Documents
$add('PDF to DOC', 'pdf-to-doc', 'Convert PDF to DOC.', 'pdf_to_documents', ['pdf to doc']);
$add('PDF to DOCX', 'pdf-to-docx', 'Convert PDF to DOCX.', 'pdf_to_documents');
$add('PDF to XLS', 'pdf-to-xls', 'Convert PDF to XLS.', 'pdf_to_documents');
$add('PDF to XLSX', 'pdf-to-xlsx', 'Convert PDF to XLSX.', 'pdf_to_documents');
$add('PDF to PPT', 'pdf-to-ppt', 'Convert PDF to PPT.', 'pdf_to_documents');
$add('PDF to PPTX', 'pdf-to-pptx', 'Convert PDF to PPTX.', 'pdf_to_documents');
$add('PDF to TXT', 'pdf-to-txt', 'Convert PDF to TXT.', 'pdf_to_documents');
$add('PDF to RTF', 'pdf-to-rtf', 'Convert PDF to RTF.', 'pdf_to_documents');
$add('PDF to HTML', 'pdf-to-html', 'Convert PDF to HTML.', 'pdf_to_documents');

// 2) PDF -> Images
$add('PDF to JPG', 'pdf-to-jpg', 'Convert PDF pages to JPG.', 'pdf_to_images');
$add('PDF to PNG', 'pdf-to-png', 'Convert PDF pages to PNG.', 'pdf_to_images');
$add('PDF to WEBP', 'pdf-to-webp', 'Convert PDF pages to WEBP.', 'pdf_to_images');
$add('PDF to TIFF', 'pdf-to-tiff', 'Convert PDF pages to TIFF.', 'pdf_to_images');
$add('PDF to BMP', 'pdf-to-bmp', 'Convert PDF pages to BMP.', 'pdf_to_images');
$add('PDF to ZIP Images', 'pdf-to-zip-images', 'Export all pages as ZIP image archive.', 'pdf_to_images');

// 3) PDF -> Ebook
$add('PDF to EPUB', 'pdf-to-epub', 'Convert PDF to EPUB.', 'pdf_to_ebook');
$add('PDF to MOBI', 'pdf-to-mobi', 'Convert PDF to MOBI.', 'pdf_to_ebook');
$add('PDF to AZW', 'pdf-to-azw', 'Convert PDF to AZW.', 'pdf_to_ebook');

// 4) PDF -> Data
$add('PDF to CSV', 'pdf-to-csv', 'Extract tabular data from PDF to CSV.', 'pdf_to_data');
$add('PDF to XML', 'pdf-to-xml', 'Extract structured PDF data to XML.', 'pdf_to_data');
$add('PDF to JSON', 'pdf-to-json', 'Extract structured PDF data to JSON.', 'pdf_to_data');
$add('PDF to Searchable PDF', 'pdf-to-searchable-pdf', 'OCR-based searchable PDF output.', 'pdf_to_data');

// 5) Document -> PDF
$add('DOC to PDF', 'doc-to-pdf', 'Convert DOC to PDF.', 'document_to_pdf');
$add('DOCX to PDF', 'docx-to-pdf', 'Convert DOCX to PDF.', 'document_to_pdf');
$add('XLS to PDF', 'xls-to-pdf', 'Convert XLS to PDF.', 'document_to_pdf');
$add('XLSX to PDF', 'xlsx-to-pdf', 'Convert XLSX to PDF.', 'document_to_pdf');
$add('PPT to PDF', 'ppt-to-pdf', 'Convert PPT to PDF.', 'document_to_pdf');
$add('PPTX to PDF', 'pptx-to-pdf', 'Convert PPTX to PDF.', 'document_to_pdf');
$add('TXT to PDF', 'txt-to-pdf', 'Convert TXT to PDF.', 'document_to_pdf');
$add('RTF to PDF', 'rtf-to-pdf', 'Convert RTF to PDF.', 'document_to_pdf');

// 6) Image -> PDF
$add('JPG to PDF', 'jpg-to-pdf', 'Convert JPG to PDF.', 'image_to_pdf');
$add('PNG to PDF', 'png-to-pdf', 'Convert PNG to PDF.', 'image_to_pdf');
$add('WEBP to PDF', 'webp-to-pdf', 'Convert WEBP to PDF.', 'image_to_pdf');
$add('TIFF to PDF', 'tiff-to-pdf', 'Convert TIFF to PDF.', 'image_to_pdf');
$add('BMP to PDF', 'bmp-to-pdf', 'Convert BMP to PDF.', 'image_to_pdf');

// 7) Web/Markup -> PDF
$add('HTML to PDF', 'html-to-pdf', 'Render HTML to PDF.', 'web_to_pdf', ['html to pdf']);
$add('URL to PDF', 'url-to-pdf', 'Capture URL and export as PDF.', 'web_to_pdf');
$add('Markdown to PDF', 'markdown-to-pdf', 'Convert Markdown to PDF.', 'web_to_pdf');
$add('XML to PDF', 'xml-to-pdf', 'Convert XML to PDF.', 'web_to_pdf');

// 8) OCR
$add('Scanned PDF to Text', 'scanned-pdf-to-text', 'OCR scanned PDF into editable text.', 'ocr');
$add('Scanned PDF to Word', 'scanned-pdf-to-word', 'OCR scanned PDF into Word.', 'ocr');
$add('Image to Searchable PDF', 'image-to-searchable-pdf', 'OCR image into searchable PDF.', 'ocr');
$add('Handwritten Image to PDF', 'handwritten-image-to-pdf', 'Convert handwritten image to PDF (best effort).', 'ocr');

// 9) Security
$add('Protect PDF', 'protect-pdf', 'Apply password permissions to PDF.', 'security');
$add('Unlock PDF', 'unlock-pdf', 'Unlock PDF with valid password.', 'security', ['unlock pdf']);
$add('Change PDF Password', 'change-pdf-password', 'Change or remove PDF password.', 'security');
$add('Sign PDF', 'sign-pdf', 'Digitally sign PDF with PFX/PEM.', 'security', ['sign pdf']);

// 10) Editing
$add('Merge PDF', 'merge-pdf', 'Merge PDF files into one.', 'editing', ['merge pdf', 'combine pdf']);
$add('Split PDF', 'split-pdf', 'Split PDF by range/pages.', 'editing');
$add('Reorder PDF Pages', 'reorder-pdf-pages', 'Reorder pages in PDF.', 'editing');
$add('Rotate PDF', 'rotate-pdf', 'Rotate PDF pages.', 'editing');
$add('Delete PDF Pages', 'delete-pdf-pages', 'Delete specific pages from PDF.', 'editing');
$add('Extract PDF Pages', 'extract-pdf-pages', 'Extract selected pages.', 'editing');
$add('Insert PDF', 'insert-pdf', 'Insert one PDF into another.', 'editing');

// 11) Compression
$add('Compress PDF', 'compress-pdf', 'Reduce PDF size while preserving quality.', 'compression', ['compress pdf', 'reduce pdf size']);

// 12) Viewing/annotation
$add('Annotate PDF', 'annotate-pdf', 'Add notes, shapes, comments, and stamps.', 'viewer_annotation');
$add('Highlight PDF', 'highlight-pdf', 'Highlight, underline, and strike text in PDF.', 'viewer_annotation');

// 13) Forms
$add('Fill PDF Form', 'fill-pdf-form', 'Fill PDF form fields online.', 'forms');
$add('Create PDF Form', 'create-pdf-form', 'Create fillable PDF forms.', 'forms');
$add('Flatten PDF Form', 'flatten-pdf-form', 'Flatten interactive forms.', 'forms');
$add('Export PDF Form Data', 'export-pdf-form-data', 'Export form data to CSV/XML.', 'forms');

// 14) Metadata/privacy
$add('Edit PDF Metadata', 'edit-pdf-metadata', 'Edit title, author, and keywords.', 'metadata_privacy');
$add('Remove PDF Metadata', 'remove-pdf-metadata', 'Remove hidden metadata for privacy.', 'metadata_privacy');

return [
    'categories' => [
        'pdf_to_documents' => 'PDF to Document Conversions',
        'pdf_to_images' => 'PDF to Image Conversions',
        'pdf_to_ebook' => 'PDF to Ebook Formats',
        'pdf_to_data' => 'PDF to Structured Data',
        'document_to_pdf' => 'Document to PDF Conversions',
        'image_to_pdf' => 'Image to PDF Conversions',
        'web_to_pdf' => 'Web / Markup to PDF',
        'ocr' => 'OCR-based Conversions',
        'security' => 'PDF Security & Authentication',
        'editing' => 'PDF Editing & Page Operations',
        'compression' => 'Compression & Optimization',
        'viewer_annotation' => 'Viewing & Annotation',
        'forms' => 'PDF Form Handling',
        'metadata_privacy' => 'Metadata & Privacy',
    ],
    'definitions' => $definitions,
    'max_upload_mb' => env('PDF_MAX_UPLOAD_MB', 100),
];
