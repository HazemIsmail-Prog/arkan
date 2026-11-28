<?php

namespace App\Support;

/**
 * Global permissions shared by every submittal type.
 */
final class SubmittalPermission
{
    public const VIEW = 'view_all_submittals';

    public const ENTRY = 'entry_submittals';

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
            self::ENTRY,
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
            self::ENTRY,
        ];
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
            $map['view_all_' . $key] = [self::VIEW, self::ENTRY];
            $map['create_' . $key] = [self::ENTRY];
            $map['update_' . $key] = [self::ENTRY];
            $map['approve_' . $key] = [self::ACTION];
            $map['delete_' . $key] = [self::DELETE];

            $attachmentTargets = [
                'view_all' => [self::VIEW_ATTACHMENTS, self::ENTRY],
                'create' => [self::CREATE_ATTACHMENTS, self::ENTRY],
                'update' => [self::UPDATE_ATTACHMENTS, self::ENTRY],
                'delete' => [self::DELETE_ATTACHMENTS, self::DELETE],
            ];

            foreach ($attachmentTargets as $action => $targets) {
                $map[$action . '_' . $key . '_attachments'] = $targets;
            }
        }

        return $map;
    }
}
