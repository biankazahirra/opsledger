<?php

namespace App\Http\Controllers;

use App\Models\GeneratedDocument;
use App\Models\LhstpVersion;
use App\Services\LhstpDocumentService;
use App\Services\PrivateFileService;
use Symfony\Component\HttpFoundation\StreamedResponse;

class GeneratedDocumentController extends Controller
{
    private const SUPPORTED_ENTITIES = [
        GeneratedDocument::ENTITY_PURCHASE_REQUEST,
        GeneratedDocument::ENTITY_BUDGET,
        GeneratedDocument::ENTITY_LHSTP,
    ];

    /**
     * Download a generated document through an authorized route.
     */
    public function __invoke(GeneratedDocument $document, PrivateFileService $files): StreamedResponse
    {
        abort_unless(in_array($document->entity_type, self::SUPPORTED_ENTITIES, true), 404);

        return $files->download($document->storage_path, $this->downloadName($document));
    }

    public function previewLhstpPdf(GeneratedDocument $document, PrivateFileService $files): StreamedResponse
    {
        abort_unless($document->entity_type === GeneratedDocument::ENTITY_LHSTP, 404);

        return $this->previewPdf($document, $files);
    }

    public function previewPdf(GeneratedDocument $document, PrivateFileService $files): StreamedResponse
    {
        abort_unless(
            $document->document_format === GeneratedDocument::FORMAT_PDF
                && in_array($document->entity_type, self::SUPPORTED_ENTITIES, true),
            404,
        );

        return $files->preview($document->storage_path, $this->downloadName($document));
    }

    private function downloadName(GeneratedDocument $document): string
    {
        if ($document->entity_type === GeneratedDocument::ENTITY_LHSTP) {
            $version = LhstpVersion::with('lhstp')
                ->where('lhstp_id', $document->entity_id)
                ->find($document->version_id);

            if ($version?->lhstp) {
                return LhstpDocumentService::filename($version->lhstp, $version, $document->document_format);
            }
        }

        return $document->original_filename;
    }
}
