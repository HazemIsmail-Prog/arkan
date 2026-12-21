<?php

namespace App\Services\Submittals;

use App\Support\SubmittalPermission;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

/**
 * Permission and lifecycle guards shared by every submittal endpoint.
 */
final class SubmittalAccess
{
    public function require(Request $request, string $permission): void
    {
        abort_unless($request->user()->hasPermissionTo($permission), 403);
    }

    /**
     * Data entry for a type requires its family's entry permission.
     */
    public function requireEntry(Request $request, string $type): void
    {
        abort_unless(
            $request->user()->hasPermissionTo(SubmittalPermission::entryFor($type)),
            403
        );
    }

    /**
     * Any global submittal permission allows a record to be viewed.
     */
    public function requireView(Request $request): void
    {
        $allowed = collect(SubmittalPermission::viewScopes())
            ->contains(fn (string $permission): bool => $request->user()->hasPermissionTo($permission));

        abort_unless($allowed, 403);
    }

    public function has(Request $request, string $permission): bool
    {
        return $request->user()->hasPermissionTo($permission);
    }

    public function requireNotActioned(Model $record, bool $actionRoute): void
    {
        abort_if($record->actioned_at, 422, $actionRoute
            ? 'Actioned submittals cannot be actioned again.'
            : 'Actioned submittals cannot be edited.');
    }

    public function requireActioned(Model $record): void
    {
        abort_unless($record->actioned_at, 422, 'Only actioned submittals can be un-actioned.');
    }

    /**
     * Un-actioning is only available within 48 hours of the action.
     */
    public function requireUnactionWithinWindow(Model $record): void
    {
        abort_if(
            $record->actioned_at && $record->actioned_at->lte(now()->subHours(48)),
            422,
            'Actioned submittals can no longer be un-actioned.'
        );
    }
}
