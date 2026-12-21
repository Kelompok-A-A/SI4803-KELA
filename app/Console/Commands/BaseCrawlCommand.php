<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Throwable;

abstract class BaseCrawlCommand extends Command
{
    private const DEFAULT_OPTIONS = [
        'start' => 'Memulai crawling...',
        'done' => null,
        'failure_prefix' => 'Crawling gagal',
        'fetched_label' => 'Data ditemukan',
        'saved_label' => 'Data berhasil disimpan',
        'duplicates_label' => 'Data duplikat',
        'stats_method' => 'info',
    ];

    /**
     * Jalankan proses crawl dan tampilkan ringkasan hasilnya ke console.
     *
     * @param  callable(): array{fetched: int, saved: int, duplicates: int, errors?: array<int, string>}  $crawl
     * @param  array<string, mixed>  $options
     */
    protected function runCrawl(callable $crawl, array $options = []): int
    {
        $config = array_replace(self::DEFAULT_OPTIONS, $options);
        $this->info($config['start']);

        try {
            $result = $crawl();
        } catch (Throwable $e) {
            $this->error("{$config['failure_prefix']}: {$e->getMessage()}");

            return self::FAILURE;
        }

        $this->printSummary($result, $config);

        return self::SUCCESS;
    }

    /**
     * @param  array{fetched: int, saved: int, duplicates: int, errors?: array<int, string>}  $result
     * @param  array<string, mixed>  $config
     */
    private function printSummary(array $result, array $config): void
    {
        if ($config['done'] !== null) {
            $this->info($config['done']);
        }

        $printer = $config['stats_method'];
        $stats = [
            'fetched_label' => 'fetched',
            'saved_label' => 'saved',
            'duplicates_label' => 'duplicates',
        ];

        foreach ($stats as $labelKey => $resultKey) {
            $this->{$printer}("{$config[$labelKey]}: {$result[$resultKey]}");
        }

        $this->printErrors($result['errors'] ?? []);
    }

    /**
     * @param  array<int, string>  $errors
     */
    private function printErrors(array $errors): void
    {
        if ($errors === []) {
            return;
        }

        $this->warn('Ada sumber RSS yang gagal diakses:');

        foreach ($errors as $error) {
            $this->error($error);
        }
    }
}
