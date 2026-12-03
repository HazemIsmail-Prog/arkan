<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Attachment extends Model
{
    protected $casts = [
        'expires_at' => 'date:Y-m-d',
        'is_confidential' => 'boolean',
        'is_actioned' => 'boolean',
        'visible_companies' => 'array',
    ];

    public function attachable()
    {
        return $this->morphTo();
    }

    /**
     * Limit a query to attachments the given user's company may see.
     *
     * A null visible_companies value (or an empty list) means the attachment
     * is visible to every company. Users without a company fall back to the
     * unrestricted attachments only; internal calls without an authenticated
     * user can use the raw relation instead of this scope.
     */
    public function scopeVisibleTo(Builder $query, ?User $user = null): Builder
    {
        $user ??= auth()->user();

        if (! $user) {
            return $query->whereNull('visible_companies');
        }

        $companyId = $user->company_id;

        if (! $companyId) {
            return $query;
        }

        return $query->where(function (Builder $query) use ($companyId): void {
            $query->whereNull('visible_companies')
                ->orWhereJsonContains('visible_companies', (int) $companyId);
        });
    }

    /**
     * Whether the given user's company may see this attachment.
     */
    public function isVisibleTo(?User $user = null): bool
    {
        $user ??= auth()->user();

        if (! $user) {
            return false;
        }

        $companyId = $user->company_id;

        if (! $companyId || empty($this->visible_companies)) {
            return true;
        }

        return in_array(
            (int) $companyId,
            array_map('intval', (array) $this->visible_companies),
            true
        );
    }

    protected $appends = ['full_path', 'description', 'formatted_expires_at', 'is_expired', 'notify_at', 'notify_now', 'encrypted_id', 'view_url'];

    public function getFullPathAttribute()
    {
        return $this->path;
        if (Storage::disk('s3')->exists($this->path) && $this->path) {
            return Storage::disk('s3')->url($this->path);
            // return Storage::disk('s3')->temporaryUrl($this->path, now()->addMinutes(5));

        }

        return null;
    }

    public function getDescriptionAttribute()
    {
        return app()->getLocale() === 'ar' ? $this->description_ar : $this->description_en;
    }

    public function getFormattedExpiresAtAttribute()
    {
        return $this->expires_at ? $this->expires_at->format('d/m/Y') : null;
    }

    public function getIsExpiredAttribute()
    {
        return $this->expires_at ? $this->expires_at->isPast() : false;
    }

    public function getNotifyAtAttribute()
    {
        if (! $this->notify_before || ! $this->expires_at || $this->is_expired) {
            return null;
        }

        return $this->expires_at->subDays($this->notify_before);
    }

    public function getNotifyNowAttribute()
    {
        if (! $this->notify_at) {
            return null;
        }

        return $this->notify_at->isPast();
    }

    public function getEncryptedIdAttribute()
    {
        return encrypt($this->id);
    }

    public function getViewUrlAttribute()
    {
        try {
            return Storage::disk('s3')->temporaryUrl($this->path, now()->addMinutes(5));
        } catch (\Throwable $e) {
            // Local/fake disks do not support temporary URLs.
            return route('attachments.view', ['encrypted_id' => $this->encrypted_id]);
        }
    }
}
