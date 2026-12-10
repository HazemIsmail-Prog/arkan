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

    'dr2' => [
        'label' => 'DR2',
        'names' => ['en' => 'DR 2 - Main Contractor Machinery', 'ar' => 'التقرير اليومي - معدات المقاول الرئيسي'],
        'model' => Submittal::class,
        'schema' => 'submittal-schemas.dr2',
    ],

    'dr3' => [
        'label' => 'DR3',
        'names' => ['en' => 'DR 3 - Sub Contractor', 'ar' => 'التقرير اليومي - المقاول من الباطن'],
        'model' => Submittal::class,
        'schema' => 'submittal-schemas.dr3',
    ],

    'dr4' => [
        'label' => 'DR4',
        'names' => ['en' => 'DR 4 - Sub Contractor Machinery', 'ar' => 'التقرير اليومي - معدات المقاول من الباطن'],
        'model' => Submittal::class,
        'schema' => 'submittal-schemas.dr4',
    ],

    'dr5' => [
        'label' => 'DR5',
        'names' => ['en' => 'DR 5 - Material Delivery', 'ar' => 'التقرير اليومي - تسليم المواد'],
        'model' => Submittal::class,
        'schema' => 'submittal-schemas.dr5',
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

];
