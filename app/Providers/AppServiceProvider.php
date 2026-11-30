<?php

namespace App\Providers;

use App\Models\Document;
use App\Models\Setting;
use App\Models\Submittal;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Model::unguard();
        Model::preventLazyLoading();
        $submittalTypes = collect(config('submittals'))
            ->mapWithKeys(fn (array $definition, string $key): array => [$key => $definition['model']])
            ->all();

        Relation::enforceMorphMap(array_merge([
            'document' => Document::class,
            'setting' => Setting::class,
            'submittal' => Submittal::class,
        ], $submittalTypes));
    }
}
