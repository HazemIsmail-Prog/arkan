<?php

namespace App\Models\Concerns;

use App\Models\Attachment;
use App\Models\Submittal;
use App\Models\User;
use App\Support\SubmittalPermission;

/**
 * Shared behaviour for every generated submittal document model.
 *
 * A model only needs to define its table, casts and submittalKey(); numbering,
 * attachment visibility and permission flags are handled here.
 */
trait HasSubmittalBehaviour
{
    /**
     * Register the permission flags without redeclaring Model's $appends
     * property (a trait/parent property with a different default is fatal).
     */
    public function initializeHasSubmittalBehaviour(): void
    {
        $this->appends = array_merge($this->appends, [
            'can_update',
            'can_respond',
            'can_action',
            'can_unaction',
            'can_revise',
            'can_regenerate',
            'can_delete',
            'can_view_attachment',
            'can_create_attachment',
            'can_update_attachment',
            'can_delete_attachment',
        ]);
    }

    /**
     * Short key shared by the morph map and the submittals config.
     */
    abstract public function submittalKey(): string;

    /**
     * Column that stores the document number (e.g. "tr_number").
     */
    public function numberField(): string
    {
        return $this->getTable() === 'submittals'
            ? 'number'
            : $this->submittalKey().'_number';
    }

    public function getNumberFieldAttribute(): string
    {
        return $this->numberField();
    }

    /**
     * Next zero-padded number for this document type.
     */
    public static function nextNumber(): string
    {
        $model = new static;

        if ($model->getTable() === 'submittals') {
            $type = $model->submittalKey();

            return Submittal::nextNumberForType($type);
        }

        $field = $model->numberField();

        $max = static::query()
            ->pluck($field)
            ->map(fn ($number): int => (int) $number)
            ->filter(fn (int $number): bool => $number > 0)
            ->max() ?? 0;

        return str_pad((string) ($max + 1), 3, '0', STR_PAD_LEFT);
    }

    /**
     * User who originally submitted this document.
     */
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Approver who last actioned this document.
     */
    public function actioner()
    {
        return $this->belongsTo(User::class, 'actioned_by');
    }

    /**
     * Attachments visible to the current user.
     */
    public function attachments()
    {
        $query = $this->allAttachments();

        if (! $this->hasSubmittalPermission('view_confidential_attachments')) {
            $query->where('is_confidential', false);
        }

        return $query->visibleTo(auth()->user());
    }

    /**
     * Raw attachment relation used for internal writes and cleanup.
     */
    public function allAttachments()
    {
        return $this->morphMany(Attachment::class, 'attachable');
    }

    public function getCanUpdateAttribute()
    {
        return ! $this->actioned_at
            && $this->canEnter();
    }

    public function getCanRespondAttribute()
    {
        return $this->definition()->isRespondable()
            && ! $this->actioned_at
            && $this->canEnter();
    }

    public function getCanActionAttribute()
    {
        return $this->definition()->isActionable()
            && ! $this->actioned_at
            && $this->hasSubmittalPermission(SubmittalPermission::ACTION);
    }

    public function getCanUnactionAttribute()
    {
        return $this->definition()->isActionable()
            && $this->actioned_at
            && $this->actioned_at->gt(now()->subHours(48))
            && $this->hasSubmittalPermission(SubmittalPermission::ACTION);
    }

    public function getCanReviseAttribute($value)
    {
        if (! is_null($value)) {
            return (bool) $value;
        }

        return $this->definition()->revisionable
            && (int) $this->revision >= (int) $this->latestRevision();
    }

    public function getCanRegenerateAttribute(): bool
    {
        return $this->canEnter();
    }

    /**
     * Highest revision currently stored for this document number.
     */
    public function latestRevision(): string
    {
        $numberField = $this->numberField();

        $query = static::query();

        if ($this->getTable() === 'submittals') {
            $query->where('type', $this->submittalKey());
        }

        $latest = $query
            ->where($numberField, $this->{$numberField})
            ->max('revision');

        return (string) ($latest ?? $this->revision);
    }

    public function getCanDeleteAttribute()
    {
        return $this->hasSubmittalPermission(SubmittalPermission::DELETE);
    }

    public function getCanViewAttachmentAttribute()
    {
        return $this->hasAnySubmittalPermission(SubmittalPermission::attachmentViewScopes());
    }

    public function getCanCreateAttachmentAttribute()
    {
        return $this->canEnter()
            || $this->hasSubmittalPermission(SubmittalPermission::CREATE_ATTACHMENTS);
    }

    public function getCanUpdateAttachmentAttribute()
    {
        return $this->canEnter()
            || $this->hasSubmittalPermission(SubmittalPermission::UPDATE_ATTACHMENTS);
    }

    public function getCanDeleteAttachmentAttribute()
    {
        return $this->hasAnySubmittalPermission([
            SubmittalPermission::DELETE_ATTACHMENTS,
            SubmittalPermission::DELETE,
        ]);
    }

    private function hasSubmittalPermission(string $name): bool
    {
        return auth()->check() && auth()->user()->hasPermissionTo($name);
    }

    /**
     * Whether the current user may enter data for this record's family.
     */
    private function canEnter(): bool
    {
        return $this->hasSubmittalPermission(SubmittalPermission::entryFor($this->submittalKey()));
    }

    /**
     * @param  array<int, string>  $names
     */
    private function hasAnySubmittalPermission(array $names): bool
    {
        if (! auth()->check()) {
            return false;
        }

        return collect($names)->contains(
            fn (string $name) => auth()->user()->hasPermissionTo($name)
        );
    }
}
