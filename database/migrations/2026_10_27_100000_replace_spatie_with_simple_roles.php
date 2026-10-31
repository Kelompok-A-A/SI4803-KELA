<?php

use App\Models\Role;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Mengganti tabel peran milik Spatie dengan tabel roles sederhana
 * dan kolom users.role_id (satu akun = satu peran).
 *
 * Aman untuk database yang sudah pernah menjalankan migration Spatie,
 * yang sudah punya users.role_id lama, maupun database baru:
 * penugasan peran lama dipetakan ke peran baru.
 */
return new class extends Migration
{
    public function up(): void
    {
        $oldRolesAreSpatie = Schema::hasTable('roles') && Schema::hasColumn('roles', 'guard_name');

        // 1. Simpan penugasan peran lama agar tidak hilang: [user_id => nama peran lama].
        $legacy = [];

        if ($oldRolesAreSpatie && Schema::hasTable('model_has_roles')) {
            $legacy = DB::table('model_has_roles')
                ->join('roles', 'roles.id', '=', 'model_has_roles.role_id')
                ->pluck('roles.name', 'model_has_roles.model_id')
                ->all();
        }

        if ($oldRolesAreSpatie && Schema::hasColumn('users', 'role_id')) {
            $fromColumn = DB::table('users')
                ->join('roles', 'roles.id', '=', 'users.role_id')
                ->pluck('roles.name', 'users.id')
                ->all();

            $legacy = $fromColumn + $legacy;
        }

        // 2. Lepas kolom users.role_id lama (jika ada) beserta foreign key-nya.
        if (Schema::hasColumn('users', 'role_id')) {
            try {
                Schema::table('users', function (Blueprint $table) {
                    $table->dropForeign(['role_id']);
                });
            } catch (\Throwable $e) {
                // foreign key memang tidak ada; lanjut.
            }

            Schema::table('users', function (Blueprint $table) {
                $table->dropColumn('role_id');
            });
        }

        // 3. Hapus tabel Spatie (tabel yang bergantung dihapus lebih dulu).
        Schema::disableForeignKeyConstraints();
        Schema::dropIfExists('role_has_permissions');
        Schema::dropIfExists('model_has_roles');
        Schema::dropIfExists('model_has_permissions');
        Schema::dropIfExists('permissions');

        if ($oldRolesAreSpatie) {
            Schema::drop('roles');
        }
        Schema::enableForeignKeyConstraints();

        // 4. Tabel roles baru.
        if (! Schema::hasTable('roles')) {
            Schema::create('roles', function (Blueprint $table) {
                $table->id();
                $table->string('name')->unique();
                $table->string('label');
                $table->timestamps();
            });
        }

        // 5. Kolom users.role_id yang baru.
        Schema::table('users', function (Blueprint $table) {
            $table->foreignId('role_id')
                ->nullable()
                ->constrained('roles')
                ->nullOnDelete();
        });

        // 6. Isi daftar peran, lalu petakan penugasan lama ke peran baru.
        Role::syncDefinitions();

        $map = [
            'user'                     => Role::USER,
            'admin'                    => Role::ADMIN,
            'admin system'             => Role::ADMIN,
            'chronicler'               => Role::CHRONICLER,
            'community chronicler'     => Role::CHRONICLER,
            'analyst'                  => Role::ANALYST,
            'spatial temporal analyst' => Role::ANALYST,
            'leader'                   => Role::LEADER,
            'community leader'         => Role::LEADER,
            'policy_maker'             => Role::LEADER,
            'policy maker'             => Role::LEADER,
        ];

        foreach ($legacy as $userId => $oldName) {
            $slug = $map[mb_strtolower(trim($oldName))] ?? null;

            if ($slug === null) {
                continue;
            }

            DB::table('users')
                ->where('id', $userId)
                ->update(['role_id' => DB::table('roles')->where('name', $slug)->value('id')]);
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('users', 'role_id')) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropConstrainedForeignId('role_id');
            });
        }

        Schema::dropIfExists('roles');
    }
};