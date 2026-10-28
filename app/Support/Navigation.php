<?php

namespace App\Support;

use App\Models\User;
use Illuminate\Support\Facades\Route;

class Navigation
{
    /**
     * Daftar menu fitur yang boleh dilihat pengguna sesuai perannya.
     *
     * Setiap item berisi: label, description, route, roles, dan url.
     * 'url' bernilai null jika fiturnya belum tersedia (route belum diisi
     * atau route belum terdaftar).
     */
    public static function forUser( $user): array
    {
        if (! $user) {
            return [];
        }

        return collect(config('navigation.items', []))
            ->filter(fn (array $item) => $user->hasAnyRole($item['roles']))
            ->map(function (array $item) {
                $item['url'] = ($item['route'] && Route::has($item['route']))
                    ? route($item['route'])
                    : null;

                return $item;
            })
            ->values()
            ->all();
    }
}