<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;

class Company extends Model
{
    protected $appends = ['name', 'can_update', 'can_delete', 'logo_url'];

    /**
     * Minimal company list for selectors that are available to every user
     * (for example attachment visibility), without exposing company CRUD flags.
     *
     * @return Collection<int, array{id: int, name: string}>
     */
    public static function options()
    {
        $nameColumn = app()->getLocale() === 'ar' ? 'name_ar' : 'name_en';

        return static::query()
            ->orderBy($nameColumn)
            ->get(['id', 'name_ar', 'name_en'])
            ->map(fn (self $company): array => [
                'id' => $company->id,
                'name' => $company->name,
            ]);
    }

    public function getNameAttribute()
    {
        return app()->getLocale() === 'ar' ? ($this->name_ar ?? $this->name_en) : ($this->name_en ?? $this->name_ar);
    }

    // permissions

    public function getCanUpdateAttribute()
    {
        return auth()->user()->hasPermissionTo('update_company');
    }

    public function getCanDeleteAttribute()
    {
        return auth()->user()->hasPermissionTo('delete_company');
    }

    public function getLogoUrlAttribute()
    {
        if ($this->logo_path) {
            return asset('storage/companies/logos/'.$this->logo_path);
        }

        return null;
    }
}
