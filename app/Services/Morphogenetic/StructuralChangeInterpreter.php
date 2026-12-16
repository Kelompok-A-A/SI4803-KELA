<?php

namespace App\Services\Morphogenetic;

class StructuralChangeInterpreter
{
    public function interpret(int $relationshipChange, int $events, int $new, int $ended): array
    {
        if ($events === 0 && $new === 0 && $ended === 0) {
            return $this->result(
                'Belum cukup aktivitas untuk membaca perubahan',
                'Tidak ditemukan event tervalidasi atau perubahan hubungan yang tercatat pada periode ini. Tambahkan data aktor, hubungan, dan event agar dinamika sosial dapat dibandingkan.',
                'neutral'
            );
        }

        return match (true) {
            $relationshipChange > 0 => $this->result(
                'Struktur hubungan menunjukkan perluasan',
                "Jumlah hubungan aktif bertambah {$relationshipChange} dibandingkan awal periode. Terdapat {$new} hubungan baru dan {$ended} hubungan berakhir. Ini mengindikasikan perluasan jaringan pada data yang tercatat, bukan bukti sebab-akibat.",
                'positive'
            ),
            $relationshipChange < 0 => $this->result(
                'Struktur hubungan mengalami penyusutan',
                'Jumlah hubungan aktif berkurang ' . abs($relationshipChange) . " dibandingkan awal periode. Terdapat {$new} hubungan baru dan {$ended} hubungan berakhir. Perlu peninjauan konteks sebelum mengambil keputusan.",
                'warning'
            ),
            default => $this->result(
                'Jumlah hubungan aktif relatif stabil',
                "Jumlah hubungan aktif tidak berubah secara bersih. Selama periode ini tercatat {$new} hubungan baru dan {$ended} hubungan berakhir. Perubahan komposisi relasi tetap perlu diperhatikan.",
                'neutral'
            ),
        };
    }

    private function result(string $title, string $description, string $tone): array
    {
        return compact('title', 'description', 'tone');
    }
}