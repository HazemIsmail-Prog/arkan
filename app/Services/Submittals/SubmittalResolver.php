<?php

namespace App\Services\Submittals;

use App\Support\SubmittalDefinition;
use App\Support\SubmittalSchema;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

/**
 * Resolves the submittal type, typed definition and record from a request.
 *
 * Adding a new type only requires a registry entry and a schema file; nothing
 * here needs to know the concrete type.
 */
final class SubmittalResolver
{
    public function __construct(private readonly SubmittalSchema $schema) {}

    public function isRegistered(string $type): bool
    {
        return array_key_exists($type, config('submittals', []));
    }

    public function definition(string $type): SubmittalDefinition
    {
        abort_unless($this->isRegistered($type), 404, 'Unknown submittal type.');

        return $this->schema->definition($type);
    }

    public function typeFrom(Request $request): string
    {
        $type = (string) $request->segment(1);

        abort_unless($this->isRegistered($type), 404, 'Unknown submittal type.');

        return $type;
    }

    public function findRecord(Request $request, SubmittalDefinition $definition): Model
    {
        return $definition->model::query()
            ->where('type', $definition->type)
            ->findOrFail($request->route('record'));
    }

    public function findRecordForResponse(Request $request, SubmittalDefinition $definition): Model
    {
        return $definition->model::query()
            ->where('type', $definition->type)
            ->with($definition->eagerLoads())
            ->findOrFail($request->route('record'));
    }
}
