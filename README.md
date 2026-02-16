# Enterprise All-in-One PDF Platform (Laravel 11 Blueprint)

Production-oriented Laravel architecture blueprint for a modular PDF SaaS platform.

## Implemented architecture highlights
- SEO-first slug routing for tool landing pages (`/{slug}`)
- AI intent router for user search query to best-fit tool page
- Dynamic tool page generation (`ToolPageFactory`) with FAQ JSON-LD
- Queue-driven upload -> process -> signed download flow
- Sticky header + dynamic Tools dropdown from `config/tools.php`
- Engine wrappers for Ghostscript/ImageMagick/LibreOffice/PDFtk/Tesseract/wkhtmltopdf/FPDI/TCPDF
- Temp file cleanup scheduler and upload rate limit profile

## Full 14-point feature coverage in catalog + routing
1. PDF -> Documents (DOC/DOCX/XLS/XLSX/PPT/PPTX/TXT/RTF/HTML)
2. PDF -> Images (JPG/PNG/WEBP/TIFF/BMP + ZIP pages)
3. PDF -> Ebook (EPUB/MOBI/AZW)
4. PDF -> Data (CSV/XML/JSON/Searchable OCR PDF)
5. Document -> PDF
6. Image -> PDF
7. Web/Markup -> PDF (HTML/URL/Markdown/XML)
8. OCR flows
9. Security (protect/unlock/change password/sign)
10. Editing (merge/split/reorder/rotate/delete/extract/insert)
11. Compression
12. Viewer/annotation
13. Forms
14. Metadata/privacy

The complete feature slug matrix is enforced in `ToolServiceRegistry::supportedSlugs()` and exposed through tool definitions in `config/tools.php`.

## Note on execution engines
Specialized services are wired for key tools (`compress-pdf`, `merge-pdf`, `pdf-to-doc`, `unlock-pdf`, `sign-pdf`, `html-to-pdf`).
Other supported slugs execute through `GenericConversionService` as a safe fallback pipeline placeholder until binary-specific service classes are attached.
