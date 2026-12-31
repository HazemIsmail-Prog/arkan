<?php

namespace App\Support;

/**
 * Global permissions shared by every submittal type.
 *
 * Data entry is split by family: contractor-issued types (TR, IR, RFSSA,
 * RFSA, MIR, DR, OT, CPA, HSE) and consultant-issued types (NCR, SVN) each
 * have their own entry permission.
 */
final class SubmittalPermission
{
    public const VIEW = 'view_all_submittals';

    public const CONTRACTOR_ENTRY = 'contractor_submittals_entry';

    public const CONSULTANT_ENTRY = 'consultant_submittals_entry';

    /** @var array<int, string> */
    public const CONTRACTOR_TYPES = ['tr', 'ir', 'rfssa', 'rfsa', 'mir', 'dr', 'ot', 'cpa', 'hse'];

    /** @var array<int, string> */
    public const CONSULTANT_TYPES = ['ncr', 'svn'];

    public const ACTION = 'action_submittals';

    public const DELETE = 'delete_submittals';

    public const VIEW_ATTACHMENTS = 'view_all_submittals_attachments';

    public const CREATE_ATTACHMENTS = 'create_submittals_attachments';

    public const UPDATE_ATTACHMENTS = 'update_submittal_attachments';

    public const DELETE_ATTACHMENTS = 'delete_submittal_attachments';

    /**
     * @return array<int, string>
     */
    public static function all(): array
    {
        return [
            self::VIEW,
            self::CONTRACTOR_ENTRY,
            self::CONSULTANT_ENTRY,
            self::ACTION,
            self::DELETE,
            self::VIEW_ATTACHMENTS,
            self::CREATE_ATTACHMENTS,
            self::UPDATE_ATTACHMENTS,
            self::DELETE_ATTACHMENTS,
        ];
    }

    /**
     * Permissions that allow the Submittals page to be opened.
     *
     * @return array<int, string>
     */
    public static function viewScopes(): array
    {
        return self::all();
    }

    /**
     * Permissions that allow attachments to be listed.
     *
     * @return array<int, string>
     */
    public static function attachmentViewScopes(): array
    {
        return [
            self::VIEW_ATTACHMENTS,
            self::CREATE_ATTACHMENTS,
            self::UPDATE_ATTACHMENTS,
            self::DELETE_ATTACHMENTS,
            self::CONTRACTOR_ENTRY,
            self::CONSULTANT_ENTRY,
        ];
    }

    /**
     * Data-entry permission for a submittal type: contractor-issued types
     * use CONTRACTOR_ENTRY, consultant-issued types CONSULTANT_ENTRY.
     */
    public static function entryFor(string $type): string
    {
        return in_array($type, self::CONSULTANT_TYPES, true)
            ? self::CONSULTANT_ENTRY
            : self::CONTRACTOR_ENTRY;
    }

    /**
     * Legacy per-type permission names mapped to their global replacements.
     *
     * @return array<string, array<int, string>>
     */
    public static function legacyMap(): array
    {
        $map = [];

        foreach (config('submittals', []) as $key => $definition) {
            $entry = self::entryFor($key);

            $map['view_all_'.$key] = [self::VIEW, $entry];
            $map['create_'.$key] = [$entry];
            $map['update_'.$key] = [$entry];
            $map['approve_'.$key] = [self::ACTION];
            $map['delete_'.$key] = [self::DELETE];

            $attachmentTargets = [
                'view_all' => [self::VIEW_ATTACHMENTS, $entry],
                'create' => [self::CREATE_ATTACHMENTS, $entry],
                'update' => [self::UPDATE_ATTACHMENTS, $entry],
                'delete' => [self::DELETE_ATTACHMENTS, self::DELETE],
            ];

            foreach ($attachmentTargets as $action => $targets) {
                $map[$action.'_'.$key.'_attachments'] = $targets;
            }
        }

        return $map;
    }
}
