<?php

namespace App\Services\Submittals;

use App\Services\AttachmentService;
use App\Services\TemplatePdfRenderer;
use App\Support\SubmittalDefinition;
use App\Support\SubmittalNumber;
use DateTimeInterface;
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

        $record->allAttachments()->create([
            'description_en' => $description,
            'description_ar' => $description,
            'path' => $path,
        ]);
    }

    private function generatedAttachment(SubmittalDefinition $definition, Model $record): ?Model
    {
        $number = data_get($record, $definition->numberField);
        $date = data_get($record, 'date');
        $year = $date instanceof DateTimeInterface ? (int) $date->format('Y') : null;

        $base = sprintf(
            'attachments/%s/%s',
            $definition->type,
            SubmittalNumber::filenameStem($number, $definition->prefix, $year)
        );
        $legacy = sprintf(
            'attachments/%s/%s',
            $definition->type,
            SubmittalNumber::legacyFilenameStem($number, $definition->prefix)
        );

        return $record->allAttachments()
            ->where(function ($query) use ($base, $legacy): void {
                $query->where('path', $base.'.pdf')
                    ->orWhere('path', 'like', $base.'-Rev-%.pdf')
                    ->orWhere('path', 'like', $legacy.'-Rev-%.pdf');
            })
            ->first();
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
}
