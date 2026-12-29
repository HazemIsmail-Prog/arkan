<?php

use App\Models\Submittal;

/*
|--------------------------------------------------------------------------
| Submittal document registry
|--------------------------------------------------------------------------
|
| Field metadata, validation rules, storage mapping and PDF geometry live in
| config/submittal-schemas/{type}.php. This registry only identifies the
| registered types and their model.
|
*/

return [

    'tr' => [
        'label' => 'TR',
        'names' => ['en' => 'TR', 'ar' => 'نموذج إرسال'],
        'model' => Submittal::class,
        'schema' => 'submittal-schemas.tr',
    ],

    'ir' => [
        'label' => 'IR',
        'names' => ['en' => 'IR', 'ar' => 'طلب الفحص'],
        'model' => Submittal::class,
        'schema' => 'submittal-schemas.ir',
    ],

    'rfssa' => [
        'label' => 'RFSSA',
        'names' => ['en' => 'RFSSA', 'ar' => 'طلب اعتماد مهندس الموقع'],
        'model' => Submittal::class,
        'schema' => 'submittal-schemas.rfssa',
    ],

    'rfsa' => [
        'label' => 'RFSA',
        'names' => ['en' => 'RFSA', 'ar' => 'طلب اعتماد المقاول من الباطن'],
        'model' => Submittal::class,
        'schema' => 'submittal-schemas.rfsa',
    ],

    'mir' => [
        'label' => 'MIR',
        'names' => ['en' => 'MIR', 'ar' => 'طلب فحص المواد'],
        'model' => Submittal::class,
        'schema' => 'submittal-schemas.mir',
    ],

    'dr' => [
        'label' => 'DR',
        'names' => ['en' => 'DR', 'ar' => 'التقرير اليومي للمقاول'],
        'model' => Submittal::class,
        'schema' => 'submittal-schemas.dr',
    ],

    'ncr' => [
        'label' => 'NCR',
        'names' => ['en' => 'NCR', 'ar' => 'تقرير عدم المطابقة'],
        'model' => Submittal::class,
        'schema' => 'submittal-schemas.ncr',
    ],

    'svn' => [
        'label' => 'SVN',
        'names' => ['en' => 'SVN', 'ar' => 'إشعار مخالفة السلامة والصحة والبيئة'],
        'model' => Submittal::class,
        'schema' => 'submittal-schemas.svn',
    ],

    'ot' => [
        'label' => 'OT',
        'names' => ['en' => 'OT', 'ar' => 'طلب العمل الإضافي'],
        'model' => Submittal::class,
        'schema' => 'submittal-schemas.ot',
    ],

    'cpa' => [
        'label' => 'CPA',
        'names' => ['en' => 'CPA', 'ar' => 'طلب الدفع للمقاول'],
        'model' => Submittal::class,
        'schema' => 'submittal-schemas.cpa',
    ],

    'hse' => [
        'label' => 'HSE',
        'names' => ['en' => 'HSE', 'ar' => 'تقرير إحصائيات السلامة والصحة والبيئة الشهري'],
        'model' => Submittal::class,
        'schema' => 'submittal-schemas.hse',
    ],

];
