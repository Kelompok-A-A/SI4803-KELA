<?php

use App\Models\User;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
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
        $roleKey = $columns['role_pivot_key'] ?? 'role_id';

        Schema::table('users', function (Blueprint $table) use ($rolesTable): void {
            $table->foreignId('role_id')
                ->nullable()
                ->after('password')
                ->constrained($rolesTable)
                ->nullOnDelete();
        });

        if (Schema::hasTable($modelRolesTable)) {
            $assignments = DB::table("{$modelRolesTable} as model_roles")
                ->join("{$rolesTable} as roles", "roles.id", '=', "model_roles.{$roleKey}")
                ->where('model_roles.model_type', User::class)
                ->select([
                    'model_roles.model_id',
                    "model_roles.{$roleKey} as role_id",
                    'roles.name as role_name',
                ])
                ->orderByRaw('CASE WHEN LOWER(roles.name) = ? THEN 0 ELSE 1 END', ['admin system'])
                ->orderBy("model_roles.{$roleKey}")
                ->get();

            $assignedUsers = [];

            foreach ($assignments as $assignment) {
                if (isset($assignedUsers[$assignment->model_id])) {
                    continue;
                }

                DB::table('users')
                    ->where('id', $assignment->model_id)
                    ->update(['role_id' => $assignment->role_id]);
                $assignedUsers[$assignment->model_id] = true;
            }

            DB::table($modelRolesTable)
                ->where('model_type', User::class)
                ->delete();
        }

        if (Schema::hasColumn('users', 'role')) {
            Schema::table('users', function (Blueprint $table): void {
                $table->dropIndex(['role']);
                $table->dropColumn('role');
            });
        }
    }

    public function down(): void
    {
        $tables = config('permission.table_names');
        $columns = config('permission.column_names');
        $rolesTable = $tables['roles'];
        $modelRolesTable = $tables['model_has_roles'];
        $roleKey = $columns['role_pivot_key'] ?? 'role_id';

        if (! Schema::hasColumn('users', 'role')) {
            Schema::table('users', function (Blueprint $table): void {
                $table->string('role')->default('user')->after('password')->index();
            });
        }

        if (Schema::hasTable($modelRolesTable)) {
            $users = DB::table('users')
                ->whereNotNull('role_id')
                ->get(['id', 'role_id']);

            foreach ($users as $user) {
                DB::table($modelRolesTable)->insertOrIgnore([
                    $roleKey => $user->role_id,
                    'model_type' => User::class,
                    ($columns['model_morph_key'] ?? 'model_id') => $user->id,
                ]);
            }
        }

        Schema::table('users', function (Blueprint $table): void {
            $table->dropForeign(['role_id']);
            $table->dropColumn('role_id');
        });
    }
};
