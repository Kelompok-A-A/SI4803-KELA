<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Tren Kegiatan</title>

    <style>
        body {
            font-family: sans-serif;
            font-size: 10px;
            color: #333;
        }

        h1 {
            text-align: center;
            font-size: 20px;
            margin-bottom: 5px;
        }

        .subtitle {
            text-align: center;
            color: #666;
            margin-bottom: 25px;
        }

        h2 {
            font-size: 13px;
            background: #eeeeee;
            padding: 8px;
            margin-top: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 12px;
        }

        th, td {
            border: 1px solid #cccccc;
            padding: 7px;
            text-align: left;
        }

        th {
            background: #e8e8e8;
        }

        .summary td:first-child {
            width: 35%;
            font-weight: bold;
        }

        .conclusion {
            padding: 10px;
            border: 1px solid #cccccc;
            line-height: 1.6;
        }

        .footer {
            margin-top: 25px;
            text-align: center;
            color: #777;
            font-size: 9px;
        }
    </style>
</head>

<body>

    <h1>LAPORAN TREN KEGIATAN SOSIAL</h1>

    <div class="subtitle">
        Tanggal pembuatan:
        {{ $generatedAt->format('d-m-Y H:i') }}
    </div>

    <h2>1. Ringkasan Aktivitas</h2>

    <table class="summary">
        <tr>
            <td>Total kegiatan disetujui</td>
            <td>{{ $totalActivities }}</td>
        </tr>
        <tr>
            <td>Jumlah wilayah aktif</td>
            <td>{{ $totalRegions }}</td>
        </tr>
        <tr>
            <td>Jumlah kelompok penggerak</td>
            <td>{{ $totalGroups }}</td>
        </tr>
    </table>

    <h2>2. Peta Sebaran Kegiatan</h2>

    <p>
        Berikut merupakan daftar kegiatan yang memiliki
        koordinat lokasi dan dapat digunakan untuk pemetaan.
    </p>

    <table>
        <thead>
            <tr>
                <th>No.</th>
                <th>Nama Kegiatan</th>
                <th>Tanggal</th>
                <th>Wilayah</th>
                <th>Latitude</th>
                <th>Longitude</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($mapEvents as $index => $event)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $event->title }}</td>
                    <td>{{ $event->occurred_at?->format('d-m-Y') }}</td>
                    <td>{{ $event->region?->name ?? 'Belum ditentukan' }}</td>
                    <td>{{ $event->latitude }}</td>
                    <td>{{ $event->longitude }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6">
                        Belum terdapat data koordinat kegiatan.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <h2>3. Statistik Wilayah Teraktif</h2>

    <table>
        <thead>
            <tr>
                <th>No.</th>
                <th>Nama Wilayah</th>
                <th>Jumlah Kegiatan</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($regionStats as $index => $region)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $region->region_name }}</td>
                    <td>{{ $region->total }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="3">Belum ada data wilayah.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <h2>4. Grafik Tren Kegiatan</h2>

    <table>
        <thead>
            <tr>
                <th>Bulan</th>
                <th>Jumlah Kegiatan</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($activityTrend as $trend)
                <tr>
                    <td>{{ $trend['month'] }}</td>
                    <td>{{ $trend['total'] }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <h2>5. Daftar Kelompok Penggerak</h2>

    <table>
        <thead>
            <tr>
                <th>No.</th>
                <th>Nama Kelompok</th>
                <th>Jenis Kelompok</th>
                <th>Alamat</th>
                <th>Jumlah Kegiatan</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($groupStats as $index => $group)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $group->name }}</td>
                    <td>{{ $group->group_type }}</td>
                    <td>{{ $group->address }}</td>
                    <td>{{ $group->total_activities }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5">
                        Belum ada kelompok penggerak yang terlibat.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <h2>6. Kesimpulan Analisis</h2>

    <div class="conclusion">
        {{ $conclusion }}
    </div>

    <div class="footer">
        Laporan Tren Kegiatan Sosial - Community Leader
    </div>

</body>
</html>