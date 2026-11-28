<?php

use App\Models\Company;
use App\Models\Permission;
use App\Models\Role;
use App\Models\User;

function cacheTestCompany(): Company
{
    return Company::create([
        'name_en' => 'Cache Test Company',
        'name_ar' => 'شركة اختبار الكاش',
    ]);
}

function cacheTestUser(array $permissionNames = []): User
{
    $user = User::factory()->create(['company_id' => cacheTestCompany()->id]);
    $permissions = collect($permissionNames)->map(fn ($name) => Permission::firstOrCreate(
        ['name' => $name],
        ['description_en' => $name, 'description_ar' => $name]
    ));

    $user->permissions()->attach($permissions->pluck('id')->unique()->all());
    $user->clearCache();

    return $user;
}

test('removing a permission from a role clears affected users cached permissions', function () {
    $user = cacheTestUser();
    $admin = cacheTestUser(['update_role']);

    $role = Role::create(['name' => 'approver']);
    $permission = Permission::firstOrCreate(
        ['name' => 'action_submittals'],
        ['description_en' => 'Action', 'description_ar' => 'إجراء']
    );
    $role->permissions()->attach($permission);
    $user->roles()->attach($role);
    $user->clearCache();

    expect($user->hasPermissionTo('action_submittals'))->toBeTrue();

    $this->actingAs($admin)
        ->putJson("/roles/{$role->id}", ['name' => 'approver', 'permissions' => []])
        ->assertOk();

    expect($user->all_permissions->contains('action_submittals'))->toBeFalse()
        ->and($user->hasPermissionTo('action_submittals'))->toBeFalse();
});

test('removing a direct permission through the user form clears that users cache', function () {
    $user = cacheTestUser(['action_submittals']);
    $admin = cacheTestUser(['update_user']);

    expect($user->hasPermissionTo('action_submittals'))->toBeTrue();

    $this->actingAs($admin)
        ->putJson("/users/{$user->id}", [
            'company_id' => $user->company_id,
            'title' => 'Engineer',
            'sort_order' => 1,
            'is_active' => true,
            'name' => $user->name,
            'email' => $user->email,
            'roles' => [],
            'permissions' => [],
        ])
        ->assertOk();

    expect($user->hasPermissionTo('action_submittals'))->toBeFalse();
});

test('deleting a permission clears cached permissions for users who hold it', function () {
    $user = cacheTestUser(['action_submittals']);
    $admin = cacheTestUser(['delete_permission']);
    $permission = Permission::where('name', 'action_submittals')->firstOrFail();

    expect($user->hasPermissionTo('action_submittals'))->toBeTrue();

    $this->actingAs($admin)
        ->deleteJson("/permissions/{$permission->id}")
        ->assertNoContent();

    expect($user->hasPermissionTo('action_submittals'))->toBeFalse();
});
