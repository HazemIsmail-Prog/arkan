<?php

use App\Models\Submittal;
use App\Support\SubmittalNumber;

test('generated submittal numbers follow the project numbering system', function () {
    expect(SubmittalNumber::base('TR', 1, 2026))->toBe('TR/ARKAN-BP1/UP/2026/001');
});

test('the next number continues from legacy and formatted numbers', function () {
    $template = submittalTemplateValues('tr');

    Submittal::create([
        'type' => 'tr',
        'number' => '001',
        'revision' => '00',
        'date' => '2026-04-14',
        'template_data' => $template,
    ]);

    expect(Submittal::nextNumberForType('tr'))->toBe('002');

    Submittal::create([
        'type' => 'tr',
        'number' => 'TR/ARKAN-BP1/UP/2026/004',
        'revision' => '00',
        'date' => '2026-04-14',
        'template_data' => $template,
    ]);

    expect(Submittal::nextNumberForType('tr'))->toBe('005');
});

test('revision suffixes are appended only when the revision is not 00', function () {
    expect(SubmittalNumber::display('TR/ARKAN-BP1/UP/2026/001', '00'))
        ->toBe('TR/ARKAN-BP1/UP/2026/001')
        ->and(SubmittalNumber::display('TR/ARKAN-BP1/UP/2026/001', '01'))
        ->toBe('TR/ARKAN-BP1/UP/2026/001-Rev-01')
        ->and(SubmittalNumber::display('TR/ARKAN-BP1/UP/2026/001', null))
        ->toBe('TR/ARKAN-BP1/UP/2026/001');
});

test('the full number used for filenames is available for display', function () {
    expect(SubmittalNumber::formatted('001', '00', 'TR', 2026))
        ->toBe('TR/ARKAN-BP1/UP/2026/001')
        ->and(SubmittalNumber::formatted('001', '01', 'TR', 2026))
        ->toBe('TR/ARKAN-BP1/UP/2026/001-Rev-01')
        ->and(SubmittalNumber::formatted('006', null, 'TR', 2026))
        ->toBe('TR/ARKAN-BP1/UP/2026/006')
        ->and(SubmittalNumber::formatted('TR/ARKAN-BP1/UP/2026/004', '02', 'TR', 2026))
        ->toBe('TR/ARKAN-BP1/UP/2026/004-Rev-02');
});

test('generated pdf filenames use the full number and optional revision', function () {
    expect(SubmittalNumber::filename('001', '00', 'TR', 2026))
        ->toBe('TR-ARKAN-BP1-UP-2026-001.pdf')
        ->and(SubmittalNumber::filename('001', '01', 'TR', 2026))
        ->toBe('TR-ARKAN-BP1-UP-2026-001-Rev-01.pdf')
        ->and(SubmittalNumber::filename('006', '00', 'TR', 2026))
        ->toBe('TR-ARKAN-BP1-UP-2026-006.pdf');
});

test('stored numbers stay as plain sequences', function () {
    $record = Submittal::create([
        'type' => 'tr',
        'number' => '001',
        'revision' => '01',
        'date' => '2026-04-14',
        'template_data' => submittalTemplateValues('tr'),
    ]);

    expect($record->number)->toBe('001')
        ->and($record->toArray()['number'])->toBe('001')
        ->and($record->toArray()['display_number'])->toBe('TR/ARKAN-BP1/UP/2026/001-Rev-01');
});
