<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Support\SubmittalPermission;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class PermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $models = [
            'User',
            'Role',
            'Permission',
            'Company',
            'Document',
            'Document_Attachments',
            'RequiredApproval',
            'Equipment',
            'Setting',
        ];

        $actions = [
            'view_all' => [
                'en' => 'View all :model',
                'ar' => 'عرض جميع :model',
            ],
            'create' => [
                'en' => 'Create :model',
                'ar' => 'إنشاء :model',
            ],
            'update' => [
                'en' => 'Update :model',
                'ar' => 'تعديل :model',
            ],
            'delete' => [
                'en' => 'Delete :model',
                'ar' => 'حذف :model',
            ],
        ];

        // Simple model name mappings for display in EN/AR
        $modelNames = [
            'User' => [
                'en' => 'User',
                'ar' => 'مستخدم',
            ],
            'Role' => [
                'en' => 'Role',
                'ar' => 'دور',
            ],
            'Permission' => [
                'en' => 'Permission',
                'ar' => 'إذن',
            ],
            'Company' => [
                'en' => 'Company',
                'ar' => 'شركة',
            ],
            'Document' => [
                'en' => 'Document',
                'ar' => 'مستند',
            ],
            'Document_Attachments' => [
                'en' => 'Document Attachments',
                'ar' => 'مرفقات المستندات',
            ],
            'RequiredApproval' => [
                'en' => 'Required Approval',
                'ar' => 'التقرير المطلوب',
            ],
            'Equipment' => [
                'en' => 'Equipment',
                'ar' => 'المعدات',
            ],
            'Setting' => [
                'en' => 'Setting',
                'ar' => 'الإعدادات',
            ],
        ];

        $permissions = [];

        foreach ($models as $model) {
            foreach ($actions as $action => $translations) {
                $permissions[] = [
                    'name' => strtolower($action).'_'.strtolower($model),
                    'description_en' => str_replace(':model', $modelNames[$model]['en'], $translations['en']),
                    'description_ar' => str_replace(':model', $modelNames[$model]['ar'], $translations['ar']),
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }
        }

        Permission::upsert(
            $permissions,
            ['name'],
            ['description_en', 'description_ar', 'updated_at']
        );

        $this->seedSubmittalPermissions();
        $this->migrateLegacySubmittalPermissions();
        $this->migrateLegacyEntryPermission();
    }

    private function seedSubmittalPermissions(): void
    {
        $labels = [
            SubmittalPermission::VIEW => [
                'en' => 'View All Submittals',
                'ar' => 'عرض جميع الطلبات',
            ],
            SubmittalPermission::CONTRACTOR_ENTRY => [
                'en' => 'Contractor Submittals Entry',
                'ar' => 'إدخال طلبات المقاول',
            ],
            SubmittalPermission::CONSULTANT_ENTRY => [
                'en' => 'Consultant Submittals Entry',
                'ar' => 'إدخال طلبات الاستشاري',
            ],
            SubmittalPermission::ACTION => [
                'en' => 'Take Submittals Action',
                'ar' => 'اتخاذ إجراء على الطلبات',
            ],
            SubmittalPermission::DELETE => [
                'en' => 'Delete Submittals',
                'ar' => 'حذف الطلبات',
            ],
            SubmittalPermission::VIEW_ATTACHMENTS => [
                'en' => 'View All Submittals Attachments',
                'ar' => 'عرض جميع مرفقات الطلبات',
            ],
            SubmittalPermission::CREATE_ATTACHMENTS => [
                'en' => 'Create Submittals Attachments',
                'ar' => 'إنشاء مرفقات الطلبات',
            ],
            SubmittalPermission::UPDATE_ATTACHMENTS => [
                'en' => 'Update Submittal Attachments',
                'ar' => 'تعديل مرفقات الطلبات',
            ],
            SubmittalPermission::DELETE_ATTACHMENTS => [
                'en' => 'Delete Submittal Attachments',
                'ar' => 'حذف مرفقات الطلبات',
            ],
        ];

        $permissions = [];

        foreach ($labels as $name => $label) {
            $permissions[] = [
                'name' => $name,
                'description_en' => $label['en'],
                'description_ar' => $label['ar'],
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        Permission::upsert(
            $permissions,
            ['name'],
            ['description_en', 'description_ar', 'updated_at']
        );
    }

    /**
     * Replace old per-type submittal permissions with the three global ones.
     */
    private function migrateLegacySubmittalPermissions(): void
    {
        $legacyMap = SubmittalPermission::legacyMap();

        if (! $legacyMap) {
            return;
        }

        $legacy = Permission::whereIn('name', array_keys($legacyMap))->get(['id', 'name']);

        if ($legacy->isEmpty()) {
            return;
        }

        $globalIds = Permission::whereIn('name', SubmittalPermission::all())->pluck('id', 'name');
        $legacyIds = $legacy->pluck('id')->all();

        $legacyIdsByTarget = [];

        foreach ($legacy as $permission) {
            $targets = $legacyMap[$permission->name] ?? [];

            foreach ($targets as $target) {
                if (isset($globalIds[$target])) {
                    $legacyIdsByTarget[$target][] = $permission->id;
                }
            }
        }

        $directUserIds = DB::table('permission_user')
            ->whereIn('permission_id', $legacyIds)
            ->pluck('user_id')
            ->all();

        $roleIds = DB::table('permission_role')
            ->whereIn('permission_id', $legacyIds)
            ->pluck('role_id')
            ->all();

        $roleUserIds = $roleIds
            ? DB::table('role_user')->whereIn('role_id', $roleIds)->pluck('user_id')->all()
            : [];

        foreach ([
            ['table' => 'permission_user', 'owner' => 'user_id'],
            ['table' => 'permission_role', 'owner' => 'role_id'],
        ] as $pivot) {
            $rows = DB::table($pivot['table'])
                ->whereIn('permission_id', $legacyIds)
                ->get(['permission_id', $pivot['owner']]);

            foreach ($legacyIdsByTarget as $target => $ids) {
                $ownerIds = $rows
                    ->whereIn('permission_id', $ids)
                    ->pluck($pivot['owner'])
                    ->unique()
                    ->values()
                    ->all();

                if (! $ownerIds) {
                    continue;
                }

                $targetId = $globalIds[$target];
                $existing = DB::table($pivot['table'])
                    ->where('permission_id', $targetId)
                    ->pluck($pivot['owner'])
                    ->all();

                foreach (array_diff($ownerIds, $existing) as $ownerId) {
                    DB::table($pivot['table'])->insert([
                        'permission_id' => $targetId,
                        $pivot['owner'] => $ownerId,
                    ]);
                }
            }

            DB::table($pivot['table'])->whereIn('permission_id', $legacyIds)->delete();
        }

        foreach (array_unique(array_merge($directUserIds, $roleUserIds)) as $userId) {
            Cache::forget("user_permissions_{$userId}");
        }

        Permission::whereIn('id', $legacyIds)->delete();
    }

    /**
     * Migrate grants of the retired combined entry permission
     * (`entry_submittals`) to both family entry permissions, then delete
     * the legacy permission and its remaining grants, so the split leaves
     * only contractor/consultant entry permissions behind.
     */
    private function migrateLegacyEntryPermission(): void
    {
        $legacyId = Permission::where('name', 'entry_submittals')->value('id');

        if (! $legacyId) {
            return;
        }

        $targets = Permission::whereIn('name', [
            SubmittalPermission::CONTRACTOR_ENTRY,
            SubmittalPermission::CONSULTANT_ENTRY,
        ])->pluck('id', 'name');

        if ($targets->isEmpty()) {
            return;
        }

        foreach ([
            ['table' => 'permission_user', 'owner' => 'user_id'],
            ['table' => 'permission_role', 'owner' => 'role_id'],
        ] as $pivot) {
            $ownerIds = DB::table($pivot['table'])
                ->where('permission_id', $legacyId)
                ->pluck($pivot['owner'])
                ->unique()
                ->values()
                ->all();

            if (! $ownerIds) {
                continue;
            }

            foreach ($targets as $targetId) {
                $existing = DB::table($pivot['table'])
                    ->where('permission_id', $targetId)
                    ->pluck($pivot['owner'])
                    ->all();

                foreach (array_diff($ownerIds, $existing) as $ownerId) {
                    DB::table($pivot['table'])->insert([
                        'permission_id' => $targetId,
                        $pivot['owner'] => $ownerId,
                    ]);
                }
            }
        }

        $affectedUserIds = DB::table('permission_user')
            ->where('permission_id', $legacyId)
            ->pluck('user_id')
            ->unique()
            ->all();

        foreach (['permission_user', 'permission_role'] as $table) {
            DB::table($table)->where('permission_id', $legacyId)->delete();
        }

        Permission::whereKey($legacyId)->delete();

        foreach ($affectedUserIds as $userId) {
            Cache::forget("user_permissions_{$userId}");
        }
    }
}
