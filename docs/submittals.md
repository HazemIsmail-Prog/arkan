# Adding a submittal type

The controller is intentionally type-agnostic. A new document type is defined by data, not by new controller code.

## 1. Register the type

Add an entry to `config/submittals.php`:

```php
'example' => [
    'label' => 'EX',
    'names' => ['en' => 'Example', 'ar' => 'مثال'],
    'model' => App\Models\Submittal::class,
    'schema' => 'submittal-schemas.example',
],
```

Routes, permissions, next numbers (`window.submittalNextNumbers`), and the shared page automatically pick up the new key.

## 2. Create its schema

Create `config/submittal-schemas/example.php` and return an array with three top-level sections:

```php
return [
    'meta' => [
        'type' => 'example',
        'label' => 'EX',
        'prefix' => 'EX',
        'number_field' => 'example_number',
        'has_items' => false,
        'approval_field' => null,       // or 'approval'
        'action_field' => null,         // or 'engineer_comments'
        'eager_load' => ['creator', 'actioner'],
    ],

    'fields' => [
        // One entry per request field.
    ],

    'pdf' => [
        // Copy/adapt an existing *-template.php layout.
    ],
];
```

### Field shape

```php
'project_title' => [
    'label' => ['en' => 'Project Title'],
    'context' => 'entry',        // 'entry', 'action', or 'system'
    'input_type' => 'text',      // text, textarea, select, multiselect, date, number
    'required' => true,
    'default' => '',
    'request_key' => 'project_title',
    'storage' => [
        'kind' => 'template_data', // 'column', 'template_data', or 'none'
        'key' => 'project_title',
    ],
    'validation' => ['string', 'max:255'], // extra Laravel rules
    'options' => [],                       // select/multiselect code => label map
    'pdf' => [
        'placements' => [],                 // field-value positions
        'boxes' => [],                      // checkbox geometry (not UI options)
    ],
],
```

Rules of thumb:

- `number_field`, `revision`, and `date` use `storage.kind = 'column'`.
- Derived values such as creator name, creator signature, and action date use `storage.kind = 'none'` with `context = 'system'`; they render from relations and are never saved in `template_data`.
- `template_data` stores only plain key/value pairs. Do not add wrappers such as `value`, `input_type`, `required`, or geometry.
- `context = 'action'` fields are validated only by the `/action` endpoint.
- Use the string enums in `app/Enums` for contexts, storage kinds, and input types; invalid schema values fail fast instead of silently changing behavior.

### Repeatable items

Set `meta.has_items` to `true` and add an `items` section. Its `fields` use the same shape, plus a `pdf.column` key for row placement. Mark approver-owned item fields with `context = 'action'`.

## 3. Add the UI

- Add the form modal under `resources/views/modals/`.
- Add a per-type Alpine component under `resources/js/alpineComponents/` and extend `submittalActionMixin(type, listName)` for the action modal.
- Include the modal and tab in `resources/views/pages/submittals.blade.php`.

The shared helpers read `window.submittalSchemas`, `window.submittalOptions`, and `window.submittalNextNumbers`, so validation, select options, action fields, and numbering do not need hard-coded field lists. The action modal is rendered from `SubmittalSchema::actionFormConfig()`.

## 4. Verify

```bash
php artisan test --compact
vendor/bin/pint --dirty --format agent
```

## Architecture

- `SubmittalDefinition` — typed, schema-derived description of a type.
- `SubmittalFieldContext`, `SubmittalStorageKind`, `SubmittalInputType` — schema vocabulary enums.
- `SubmittalSchema` — converts a schema into a typed definition, validation rules, defaults, frontend metadata, action-form metadata, and PDF config.
- `SubmittalResolver` — resolves the type/definition and record from a request.
- `SubmittalListing` — builds the page data and filtered JSON listing.
- `SubmittalRequestValidator` — validates requests and applies approval/revision guards.
- `SubmittalTemplateDataBuilder` — builds flat entry and action `template_data`.
- `SubmittalItemBuilder` — builds/updates repeatable item rows.
- `SubmittalActionDetector` — decides when to stamp action metadata.
- `SubmittalPayload` — orchestrates the builders above.
- `SubmittalWriter` — wraps writes in transactions.
- `SubmittalPdfGenerator` — renders and stores the generated PDF.
- `SubmittalController` — thin HTTP orchestration only.
