<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'signature_path',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    protected $appends = ['all_permissions', 'can_update', 'can_delete', 'initials'];

    /**
     * Get the user's initials
     */
    public function initials(): string
    {
        return Str::of($this->name)
            ->explode(' ')
            ->take(2)
            ->map(fn ($word) => Str::substr($word, 0, 1))
            ->implode('');
    }

    public function getInitialsAttribute(): string
    {
        return $this->initials();
    }

    public function getSignatureUrlAttribute(): ?string
    {
        if (! $this->signature_path) {
            return null;
        }

        return asset('storage/'.$this->signature_path);
    }

    public function roles()
    {
        return $this->belongsToMany(Role::class);
    }

    public function permissions()
    {
        return $this->belongsToMany(Permission::class);
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function getAllPermissionsAttribute()
    {
        // get unique permission names from permissions and roles and cache the result
        return cache()->rememberForever("user_permissions_{$this->id}", function () {
            return $this
                ->permissions()
                ->pluck('name')
                ->merge($this->roles()
                    ->with('permissions')
                    ->get()
                    ->pluck('permissions')
                    ->flatten()
                    ->pluck('name'))
                ->unique()
                ->sort()
                ->values(); // convert to non-associative collection
        });
    }

    // function to clear the cache
    public function clearCache()
    {
        cache()->forget("user_permissions_{$this->id}");
    }

    /**
     * @param  iterable<int, mixed>  $userIds
     */
    public static function clearPermissionCacheFor(iterable $userIds): void
    {
        foreach (array_unique(collect($userIds)->all()) as $userId) {
            cache()->forget("user_permissions_{$userId}");
        }
    }

    // haspermission
    public function hasPermissionTo($permission)
    {
        // return true;
        return $this->getAllPermissionsAttribute()->contains($permission);
    }

    // permissions

    public function getCanUpdateAttribute()
    {
        return auth()->user()->hasPermissionTo('update_user');
    }

    public function getCanDeleteAttribute()
    {
        return auth()->user()->hasPermissionTo('delete_user');
    }
}
