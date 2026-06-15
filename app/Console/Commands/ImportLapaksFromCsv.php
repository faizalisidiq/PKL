<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Throwable;

class ImportLapaksFromCsv extends Command
{
    protected $signature = 'lapaks:import-csv
        {path? : Path to the CSV file}
        {--dry-run : Parse the CSV without writing to the database}';

    protected $description = 'Import atau update data lapaks dari file CSV';

    public function handle(): int
    {
        $path = $this->argument('path') ?: base_path('db_lapaks_dengan_foto.csv');

        if (!file_exists($path)) {
            $this->error("File CSV tidak ditemukan: {$path}");
            return self::FAILURE;
        }

        $handle = fopen($path, 'r');
        if ($handle === false) {
            $this->error("Tidak dapat membuka file CSV: {$path}");
            return self::FAILURE;
        }

        $header = fgetcsv($handle);
        if ($header === false) {
            fclose($handle);
            $this->error('CSV kosong atau header tidak terbaca.');
            return self::FAILURE;
        }

        $header[0] = preg_replace('/^\xEF\xBB\xBF/', '', (string) $header[0]);
        $headerMap = array_map(static fn ($column) => trim((string) $column), $header);

        foreach (['lapak_id', 'nama_lapak', 'created_at', 'updated_at'] as $requiredColumn) {
            if (!in_array($requiredColumn, $headerMap, true)) {
                fclose($handle);
                $this->error("Kolom wajib tidak ditemukan di CSV: {$requiredColumn}");
                return self::FAILURE;
            }
        }

        $dryRun = (bool) $this->option('dry-run');
        $inserted = 0;
        $updated = 0;
        $skipped = 0;
        $rowNumber = 1;

        try {
            DB::beginTransaction();

            while (($row = fgetcsv($handle)) !== false) {
                $rowNumber++;

                if ($this->isEmptyRow($row)) {
                    $skipped++;
                    continue;
                }

                $row = array_pad($row, count($headerMap), null);
                $data = array_combine($headerMap, $row);

                if ($data === false) {
                    $skipped++;
                    continue;
                }

                $lapakId = $this->toInteger($data['lapak_id'] ?? null);
                $namaLapak = trim((string) ($data['nama_lapak'] ?? ''));

                if ($lapakId === null || $namaLapak === '') {
                    $skipped++;
                    continue;
                }

                $payload = [
                    'nama_lapak' => $namaLapak,
                    'kapasitas_max' => $this->toInteger($data['kapasitas_max'] ?? null) ?? 3,
                    'created_at' => $this->normalizeDateTime($data['created_at'] ?? null) ?? now(),
                    'updated_at' => $this->normalizeDateTime($data['updated_at'] ?? null) ?? now(),
                ];

                $exists = DB::table('lapaks')->where('lapak_id', $lapakId)->exists();

                if (!$dryRun) {
                    if ($exists) {
                        DB::table('lapaks')->where('lapak_id', $lapakId)->update($payload);
                    } else {
                        DB::table('lapaks')->insert(array_merge(['lapak_id' => $lapakId], $payload));
                    }
                }

                if ($exists) {
                    $updated++;
                } else {
                    $inserted++;
                }
            }

            if ($dryRun) {
                DB::rollBack();
            } else {
                DB::commit();
            }
        } catch (Throwable $throwable) {
            DB::rollBack();
            fclose($handle);

            $this->error('Import gagal: ' . $throwable->getMessage());
            return self::FAILURE;
        }

        fclose($handle);

        $this->info(($dryRun ? 'Dry run selesai.' : 'Import selesai.') . " Inserted: {$inserted}, Updated: {$updated}, Skipped: {$skipped}.");

        return self::SUCCESS;
    }

    private function isEmptyRow(array $row): bool
    {
        foreach ($row as $value) {
            if (trim((string) $value) !== '') {
                return false;
            }
        }

        return true;
    }

    private function normalizeDateTime(mixed $value): ?string
    {
        $value = trim((string) $value);

        return $value === '' ? null : $value;
    }

    private function toInteger(mixed $value): ?int
    {
        $value = trim((string) $value);

        if ($value === '' || !is_numeric($value)) {
            return null;
        }

        return (int) $value;
    }
}