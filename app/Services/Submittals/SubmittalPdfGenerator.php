<?php

namespace App\Services\Submittals;

use App\Services\AttachmentService;
use App\Services\TemplatePdfRenderer;
use App\Support\SubmittalDefinition;
use Illuminate\Database\Eloquent\Model;

/**
 * Renders and stores the generated PDF attachment for any submittal type.
 *
 * All layout/value mapping comes from the type's schema, so this class never
 * needs a branch for a concrete document type.
 */
final class SubmittalPdfGenerator
{
    public function __construct(private readonly TemplatePdfRenderer $renderer) {}

    public function generate(SubmittalDefinition $definition, Model $record): void
    {
        $bytes = $this->renderer->render($definition, $record);
        $filename = TemplatePdfRenderer::filename($definition, $record);
        $description = pathinfo($filename, PATHINFO_FILENAME);
        $path = AttachmentService::saveRawToDisk($bytes, $definition->type, $filename);

        $existing = $this->generatedAttachment($definition, $record);

        if ($existing) {
            $this->replaceExisting($existing, $path, $description);

            return;
        }

        $record->attachments()->create([
            'description_en' => $description,
            'description_ar' => $description,
            'path' => $path,
        ]);
    }

    private function generatedAttachment(SubmittalDefinition $definition, Model $record): ?Model
    {
        $number = $this->sanitizeFilenamePart(data_get($record, $definition->numberField), '000');
        $pattern = sprintf(
            'attachments/%s/%s-%s-Rev-%%.pdf',
            $definition->type,
            $definition->prefix,
            $number
        );

        return $record->attachments()->where('path', 'like', $pattern)->first();
    }

    private function replaceExisting(Model $attachment, string $path, string $description): void
    {
        $oldPath = $attachment->path;

        $attachment->update([
            'path' => $path,
            'description_en' => $description,
            'description_ar' => $description,
        ]);
        $attachment->touch();

        if ($oldPath && $oldPath !== $path) {
            AttachmentService::deleteFromDisk($oldPath);
        }
    }

    private function sanitizeFilenamePart(mixed $value, string $fallback): string
    {
        $value = preg_replace('/[^A-Za-z0-9._-]+/', '-', trim((string) $value)) ?? '';

        return trim($value, '-_.') ?: $fallback;
    }
}
