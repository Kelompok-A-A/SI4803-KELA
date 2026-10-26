<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $tables = config('permission.table_names');
        $columns = config('permission.column_names');
        $rolesTable = $tables['roles'];
        $modelRolesTable = $tables['model_has_roles'];
        $rolePermissionsTable = $tables['role_has_permissions'];
        $roleKey = $columns['role_pivot_key'] ?? 'role_id';
        $teams = config('permission.teams');
        $teamKey = $columns['team_foreign_key'] ?? 'team_id';

        if (! Schema::hasTable($rolesTable)) {
            return;
        }

        DB::transaction(function () use (
            $rolesTable,
            $modelRolesTable,
            $rolePermissionsTable,
            $roleKey,
            $teams,
            $teamKey
        ): void {
            $duplicateRoles = DB::table($rolesTable)
                ->where('guard_name', 'web')
                ->whereRaw('LOWER(name) = ?', ['admin'])
                ->get();

            foreach ($duplicateRoles as $duplicate) {
                $canonicalQuery = DB::table($rolesTable)
                    ->where('guard_name', $duplicate->guard_name)
                    ->whereRaw('LOWER(name) = ?', ['admin system']);

                if ($teams) {
                    $duplicate->team_id === null
                        ? $canonicalQuery->whereNull($teamKey)
                        : $canonicalQuery->where($teamKey, $duplicate->team_id);
                }

                $canonical = $canonicalQuery->first();

                if ($canonical === null) {
                    DB::table($rolesTable)
                        ->where('id', $duplicate->id)
                        ->update(['name' => 'Admin system']);

                    continue;
                }

                if (Schema::hasTable($modelRolesTable)) {
                    $assignments = DB::table($modelRolesTable)
                        ->where($roleKey, $duplicate->id)
                        ->get();

                    foreach ($assignments as $assignment) {
                        $attributes = (array) $assignment;
                        $attributes[$roleKey] = $canonical->id;
                        DB::table($modelRolesTable)->insertOrIgnore($attributes);
                    }

                    DB::table($modelRolesTable)->where($roleKey, $duplicate->id)->delete();
                }

                if (Schema::hasTable($rolePermissionsTable)) {
                    $permissions = DB::table($rolePermissionsTable)
                        ->where($roleKey, $duplicate->id)
                        ->get();

                    foreach ($permissions as $permission) {
                        $attributes = (array) $permission;
                        $attributes[$roleKey] = $canonical->id;
                        DB::table($rolePermissionsTable)->insertOrIgnore($attributes);
                    }

                    DB::table($rolePermissionsTable)->where($roleKey, $duplicate->id)->delete();
                }

                DB::table($rolesTable)->where('id', $duplicate->id)->delete();
            }
        });

        Cache::forget(config('permission.cache.key'));
    }

    public function down(): void
    {
        throw new \RuntimeException('Merging duplicate admin roles is irreversible.');
    }
};
