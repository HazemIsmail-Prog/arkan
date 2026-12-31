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

### Grouped repeatable items

A type can split its items into separate repeaters (for example Staff and Labour). Add a hidden discriminator field and describe the groups under `items`:

```php
'items' => [
    'group_field' => 'group',
    'groups' => [
        'staff' => ['label' => ['en' => "Main Contractor's Staff"], 'fields' => ['profession', 'no'], 'max' => 26],
        'labour' => ['label' => ['en' => "Main Contractor's Labour"], 'fields' => ['profession', 'no', 'description', 'description_no'], 'max' => 26],
    ],
    'totals' => [
        'staff_total' => ['group' => 'staff', 'fields' => ['no']],
        'labour_total' => ['group' => 'labour', 'fields' => ['no', 'description_no']],
    ],
],
```

Each group renders as its own repeater in the shared form modal. Rows stay in the flat `template_data.items` array with the discriminator value, and the group `max` is enforced by `SubmittalRequestValidator`. `totals` are recalculated by `SubmittalItemBuilder` and stored in `template_data`.

### Record description

Each submittal has a nullable `description` column. It is entered through the shared form modal, stored beside `number`/`date` instead of inside `template_data`, and deliberately not rendered on the generated baked-form PDF. It is shown in the submittal listing and in the PDF report. `ir` already had a top-level schema description field, so that field supplies the same column and the shared form does not render a second description textarea.

### Attachment visibility

Attachments can be limited to selected companies from the upload/edit flyout. The `visible_companies` JSON column stores the allowed company IDs; `null` (the default) means every company can see the attachment, so existing attachments keep their previous visibility. Attachment listings and direct `/attachments/{encrypted_id}` downloads enforce this restriction alongside the confidential permission. Internal operations such as PDF regeneration and record deletion use the unfiltered `allAttachments()` relation so hidden files are still regenerated and cleaned up.

Attachments also have an `is_actioned` boolean flag. It is set from the attachment form, defaults to `false`, and is shown as a green check on the attachment card in the listing.

### Numbering

The number input and the stored `submittals.number` column stay plain sequences, for example `001`. The sequence is generated per submittal type and continues from existing records.

Generated PDF attachments are named with the full document number configured in `config/submittal-numbering.php`, with slashes replaced so the file stays in one folder:

```text
TR-ARKAN-BP1-UP-2026-001.pdf
TR-ARKAN-BP1-UP-2026-001-Rev-01.pdf
```

`SubmittalNumber::filename()` builds the filename from the stored sequence, the type prefix, the record date's year and the revision. `-Rev-XX` is only appended when the revision is not `00`. Existing attachments generated with the old `TR-006-Rev-00.pdf` convention are still found and replaced when a record is regenerated.

The generated baked-form PDF displays the same full number in its number field, using slashes instead of the filename-safe dashes:

```text
TR/ARKAN-BP1/UP/2026/001
TR/ARKAN-BP1/UP/2026/001-Rev-01
```

The number is automatically reduced in size when needed so it stays on one line inside the template box. `SubmittalNumber::formatted()` provides this display value, and `TemplatePdfRenderer` applies it whenever a schema maps its `number_field` into the PDF.

The submittal index table's **Number** column uses the same `display_number` value, while the JSON `tr_number`/`ir_number`/etc. fields and edit forms keep the stored plain sequence.

### Listing report

Every registered type exposes `GET /{type}/report` (route name `{type}.report`). The **Export PDF** button on the submittals page sends the active filters and sort to this endpoint, and `SubmittalReportRenderer` renders a tabular PDF of every matching record:

```text
TR-Submittals-Report-2026-12-04.pdf
```

The report and the JSON listing both use `SubmittalListing::filteredQuery()`, so the exported rows always match the current type, filters and ordering. The report is a plain list and does not reuse the baked form template used by generated record PDFs. The endpoint requires one of the submittal view scopes.

### Un-actioning records

Users with the action permission can re-open an actioned record through `POST /{type}/{record}/unaction`. The endpoint clears `actioned_at` and `actioned_by`, resets every `context = 'action'` template field and item value back to its schema default (entry data is preserved), and regenerates the PDF. Attachments are kept as-is. Only actioned records can be un-actioned; the endpoint returns `422` for an un-actioned record and `403` for users without the action permission.

`Submittal::can_unaction` mirrors `can_action`, and the row-actions menu shows an **Un-action** button when it is true. A successful un-action restores the take-action button and increments the listing's unactioned count.

### Response stage (before action)

A type may declare fields with `context = 'respond'` for a separate form submitted after entry but before action (currently only `svn`'s contractor response). `PUT /{type}/{record}/respond` requires the type's entry permission (the family's entry permission), rejects actioned records, merges only respond-context values onto the existing template data, regenerates the PDF, and never stamps an action. `can_respond` mirrors `can_update` for respondable types and drives the **Respond** row action. Entry create/update forms never submit respond or action fields; the shared modal renders the respond form from `SubmittalSchema::respondFormConfig()`.

### Types without action or revision

Types such as `dr` and `ncr` are data-entry only. Set `action_field` and `approval_field` to `null`; `revisionable` defaults to `false` when no revision action exists. The `/action` and `/unaction` endpoints return 404, `can_action`/`can_unaction`/`can_revise` are false, unactioned counts are always zero, and the UI omits the action modal and revision controls. (`svn` is actionable: its Action Taken + Engineer’s Representative’s Comments live in the standard action form, stamped by `action_submittals`.)

The Contractor's Daily Report (`dr`) is a single type covering all five sheets of `DR_multi_page.xlsx`: one form holds every sheet's fields and item groups (sheet‑1 staff/labour, main‑contractor machinery, sub‑contractor staff/labour, sub‑contractor machinery, material delivery and work in progress), and the generated PDF contains one page per sheet. The schema's `pdf.pages` array declares each sheet's baked template and geometry; `TemplatePdfRenderer` renders the pages in order into the single generated attachment. `dr3`'s "Total Available Manpower" is a `groups`‑scoped total over the sub‑contractor staff/labour groups. The sub‑contractor machinery list continues across its sheet's repeated header via row-block `offset`. The material sheet renders the creator's name/signature/date in its "Contractor's PM." block (the Engineer's Rep. block stays blank) plus engineer comments in the printed comments box; Work in Progress item dates print via the row column `format` option (`d/m/Y`). Records created before sheets were unified only fill sheet 1; regenerating them produces the remaining sheets header‑only.

`ncr` and `svn` split their response sections across the respond and action stages above (contractor response in the respond form; action taken and engineer comments in the standard action form), and draw the `Completely`/`Partially`/`None` checkbox from the schema `marks` geometry on the exported PDF; their creator signatures fill the initial Engineer’s Rep. blocks and the actioners’ signatures fill the final Engineer’s Rep. blocks, while the Contractor’s PM. and “Received by …” blocks stay blank for manual signing.

`ot` (Contractor's Request to Work Outside Normal Working Hours) is a contractor type whose approval stage carries grouped action items: the Engineer’s Representative sets Permission Approved (Yes/No tick), comments, and the assigned-staff overtime rows (Position No., Position, Name, From, To, Hours) in the standard action form; grouped action items are created by the action endpoint and cleared by un-action (`stageFormConfig()` exposes them as `action_item_groups`).

`hse` (Project Monthly HSE Statistics Report) is a contractor, entry-only monthly grid: one record per month (`month` select + `year`), with ~88 metric fields printed into the selected month's column of the full-year two-page template. The schema declares `pdf.pages` with `template_page` 1/2 into the same baked file and a `month_columns` offset map; the renderer shifts monthly fields by the record's month.

`svn` uses the repeatable row machinery for its seven item-description rows. Row columns can read a different item key through `source` and only draw for a matching code through `when` plus `mark`, which is how the selected `A`/`B`/`C` action code produces a tick in the correct column. Row geometry accepts either one height or a list of per-row heights when the form's rows are uneven.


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
- `SubmittalListing` — builds the page data, filtered JSON listing and report query.
- `SubmittalReportRenderer` — renders the current listing view as a PDF report.
- `SubmittalRequestValidator` — validates requests and applies approval/revision guards.
- `SubmittalTemplateDataBuilder` — builds flat entry and action `template_data`.
- `SubmittalItemBuilder` — builds/updates repeatable item rows.
- `SubmittalActionDetector` — decides when to stamp action metadata.
- `SubmittalPayload` — orchestrates the builders above.
- `SubmittalWriter` — wraps writes in transactions.
- `SubmittalPdfGenerator` — renders and stores the generated PDF.
- `SubmittalController` — thin HTTP orchestration only.
