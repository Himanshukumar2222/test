# Enterprise All-in-One PDF Platform (Laravel 11 Blueprint)

This repository contains a production-oriented Laravel architecture blueprint for a modular PDF SaaS platform.

## Highlights
- SEO-first tool slugs with direct landing pages (`/compress-pdf`, `/merge-pdf`, etc.)
- AI-like query router (`AIToolRouter`) with local keyword intent matching
- Dynamic tool page generation (`ToolPageFactory`)
- Modular service layout under `app/Modules/*`
- Queue-based processing pipeline with secure signed downloads
- Reusable Blade components (`x-upload-box`, `x-progress-bar`, etc.)
- Blog system for traffic capture and internal linking
- Engine wrapper abstractions for Ghostscript/ImageMagick/LibreOffice/PDFtk/Tesseract/wkhtmltopdf/FPDI/TCPDF

## Example flow
1. User lands on `/compress-pdf`
2. Upload via `UploadController`
3. Job dispatched: `ProcessPdfToolJob`
4. Tool service runs (e.g. `CompressPdfService`)
5. Secure signed URL returned for download
6. Temp files are pruned via scheduler

## Next steps
- Run `composer create-project laravel/laravel .` and merge these files into the generated app skeleton.
- Bind concrete binaries in engine wrappers and configure queue/storage drivers.

## AI prompt templates
- `prompts/codexneo_sales_agent_ollama.txt`: Ready-to-use system prompt for generating CodexNeo B2B lead JSON with a `{{NUM_LEADS}}` placeholder.
