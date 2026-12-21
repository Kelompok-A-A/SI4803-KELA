<?php

/*
|--------------------------------------------------------------------------
| Menu fitur per peran
|--------------------------------------------------------------------------
|
| - 'roles' harus sama dengan kunci di App\Models\User::ROLES.
| - Selama 'route' bernilai null, menu tampil sebagai "Segera hadir".
| - Saat sebuah fitur selesai, pemilik fitur cukup mengisi 'route' dengan
|   nama route-nya (misalnya 'events.create'). Tidak perlu mengubah Blade.
|
*/

return [
    'items' => [
        // Admin
        [
            'label'       => 'Kelola Role',
            'description' => 'Ubah peran dan kelola akun pengguna.',
            'route'       => 'admin.users.index',
            'roles'       => ['admin'],
        ],
        [
            'label'       => 'Master klasifikasi event',
            'description' => 'Kelola data master klasifikasi event.',
            'route'       => 'admin.event-classifications.index',
            'roles'       => ['admin'],
        ],

        // Community Chronicler
        [
            'label'       => 'Catat event sosial',
            'description' => 'Catat event beserta koordinat lokasi dan waktu kejadian.',
            'route'       => 'events.record.index',
            'roles'       => ['chronicler'],
        ],

        [
            'label'       => 'Radar Warga',
            'description' => 'Kumpulkan dan telusuri informasi berita dari berbagai sumber menggunakan web crawling.',
            'route'       => 'scraped-articles.index',
            'roles'       => ['chronicler'],
        ],

        [
            'label'       => 'Profil kelompok sosial',
            'description' => 'Tambah profil kelompok sosial dan lampiran bukti pendukung.',
            'route'       => null,
            'roles'       => ['chronicler'],
        ],
        [
            'label'       => 'Klasifikasi event',
            'description' => 'Tandai event sebagai kejadian, prestasi, atau inovasi.',
            'route'       => null,
            'roles'       => ['chronicler'],
        ],

        // Spatial-Temporal Analyst
        [
            'label'       => 'Penugasan pencatat',
            'description' => 'Tugaskan pencatat ke wilayah tertentu.',
            'route'       => 'region-assignments.index',
            'roles'       => ['analyst'],
        ],
        [
            'label'       => 'Verifikasi event',
            'description' => 'Setujui atau tolak event yang diinput pencatat.',
            'route'       => 'events.verification.index',
            'roles'       => ['analyst'],
        ],
        [
            'label'       => 'Kronologi kejadian',
            'description' => 'Lihat data kejadian secara kronologis.',
            'route'       => 'events.chronology.index',
            'roles'       => ['analyst'],
        ],
        [
            'label'       => 'Perbandingan peta multi-temporal',
            'description' => 'Bandingkan peta antarperiode waktu.',
            'route'       => null,
            'roles'       => ['analyst'],
        ],
        [
            'label'       => 'Kategori aktivitas aktor',
            'description' => 'Kategorikan aktivitas aktor sosial secara bertahap.',
            'route'       => null,
            'roles'       => ['analyst'],
        ],

        // Community Leader
        [
            'label'       => 'Perubahan sosial',
            'description' => 'Lihat perubahan sosial antarperiode.',
            'route'       => null,
            'roles'       => ['leader'],
        ],
        [
            'label'       => 'Peta sebaran prestasi & inovasi',
            'description' => 'Lihat sebaran prestasi dan inovasi di peta.',
            'route'       => null,
            'roles'       => ['leader'],
        ],
        [
            'label'       => 'Peringkat wilayah',
            'description' => 'Lihat wilayah yang perlu mendapat perhatian.',
            'route'       => null,
            'roles'       => ['leader'],
        ],
        [
            'label'       => 'Laporan tren',
            'description' => 'Unduh laporan tren dalam format PDF atau Excel.',
            'route'       => null,
            'roles'       => ['leader'],
        ],

        // Policy Maker
        [
            'label'       => 'Rekam jejak wilayah',
            'description' => 'Gunakan rekam jejak sebagai dasar pengambilan keputusan.',
            'route'       => null,
            'roles'       => ['leader'],
        ],
    ],
];