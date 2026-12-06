<?php

namespace App\Services\Submittals;

use App\Services\AttachmentService;
use App\Support\SubmittalDefinition;
use App\Support\SubmittalSchema;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Throwable;

/**
 * All database writes for a submittal happen here, inside one transaction.
 */
final class SubmittalWriter
{
    public function __construct(
        private readonly SubmittalPdfGenerator $pdf,
        private readonly SubmittalSchema $schema,
    ) {}

    /**
     * @param  array<string, mixed>  $attributes
     */
    public function create(SubmittalDefinition $definition, array $attributes): Model|JsonResponse
    {
        return $this->transaction(function () use ($definition, $attributes): Model {
            /** @var Model $record */
            $record = $definition->model::create($attributes);

            $this->pdf->generate($definition, $record);

            return $record->load($definition->eagerLoads());
        });
    }

    /**
     * @param  array<string, mixed>  $attributes
     */
    public function update(
        Model $record,
        array $attributes,
        SubmittalDefinition $definition
    ): Model|JsonResponse {
        return $this->transaction(function () use ($record, $attributes, $definition): Model {
            $record->update($attributes);

            $this->pdf->generate($definition, $record);

            return $record->load($definition->eagerLoads());
        }, rethrowHttpExceptions: true);
    }

    public function regenerate(Model $record, SubmittalDefinition $definition): Model|JsonResponse
    {
        return $this->transaction(function () use ($record, $definition): Model {
            $this->pdf->generate($definition, $record);

            return $record->load($definition->eagerLoads());
        });
    }

    /**
     * Re-open an actioned record by clearing its action stamp and action values.
     */
    public function unaction(Model $record, SubmittalDefinition $definition): Model|JsonResponse
    {
        return $this->transaction(function () use ($record, $definition): Model {
            $record->update([
                'actioned_by' => null,
                'actioned_at' => null,
                'template_data' => $this->schema->resetActionValues(
                    $definition->type,
                    $record->template_data ?? []
                ),
            ]);

            $this->pdf->generate($definition, $record);

            return $record->load($definition->eagerLoads());
        }, rethrowHttpExceptions: true);
    }

    public function delete(Model $record): JsonResponse
    {
        return $this->transaction(function () use ($record): JsonResponse {
            foreach ($record->allAttachments()->get() as $attachment) {
                AttachmentService::deleteFromDisk($attachment->path);
                $attachment->delete();
            }

            $record->delete();

            return response()->json(null, JsonResponse::HTTP_NO_CONTENT);
        });
    }

    /**
     * @template T
     *
     * @param  callable(): T  $callback
     * @return T|JsonResponse
     */
    private function transaction(callable $callback, bool $rethrowHttpExceptions = false): mixed
    {
        DB::beginTransaction();

        try {
            $result = $callback();
            DB::commit();

            return $result;
        } catch (HttpException $exception) {
            DB::rollBack();

            if ($rethrowHttpExceptions) {
                throw $exception;
            }

            return $this->errorResponse($exception);
        } catch (Throwable $exception) {
            DB::rollBack();

            return $this->errorResponse($exception);
        }
    }

    private function errorResponse(Throwable $exception): JsonResponse
    {
        return response()->json(['error' => $exception->getMessage()], JsonResponse::HTTP_INTERNAL_SERVER_ERROR);
    }
}
