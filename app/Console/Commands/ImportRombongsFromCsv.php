<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Throwable;

class ImportRombongsFromCsv extends Command
{
    protected $signature = 'rombongs:import-csv
        {path? : Path to the CSV file}
        {--dry-run : Parse the CSV without writing to the database}';

    protected $description = 'Import atau update data rombongs dari file CSV';

    public function handle(): int
    {
        $path = $this->argument('path') ?: base_path('db_rombongs_final.csv');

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

        foreach (['rombong_id', 'lapak_id', 'user_id', 'foto_rombong', 'jenis', 'nama_jualan', 'created_at', 'updated_at'] as $requiredColumn) {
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

                $rombongId = $this->toInteger($data['rombong_id'] ?? null);
                $lapakId = $this->toInteger($data['lapak_id'] ?? null);
                $userId = $this->toInteger($data['user_id'] ?? null);
                $fotoRombong = trim((string) ($data['foto_rombong'] ?? ''));
                $jenis = strtolower(trim((string) ($data['jenis'] ?? '')));
                $namaJualan = trim((string) ($data['nama_jualan'] ?? ''));

                if ($rombongId === null || $lapakId === null || $userId === null || $fotoRombong === '' || $namaJualan === '') {
                    $skipped++;
                    continue;
                }

                if (!in_array($jenis, ['tetap', 'sementara'], true)) {
                    $jenis = 'tetap';
                }

                $payload = [
                    'lapak_id' => $lapakId,
                    'urutan' => $this->toInteger($data['urutan'] ?? null),
                    'lapak_asli_id' => $this->toInteger($data['lapak_asli_id'] ?? null),
                    'user_id' => $userId,
                    'foto_rombong' => $fotoRombong,
                    'foto_tetangga_kanan' => $this->normalizeNullableString($data['foto_tetangga_kanan'] ?? null),
                    'foto_tetangga_kiri' => $this->normalizeNullableString($data['foto_tetangga_kiri'] ?? null),
                    'latitude' => $this->normalizeNullableString($data['latitude'] ?? null),
                    'longitude' => $this->normalizeNullableString($data['longitude'] ?? null),
                    'jenis' => $jenis,
                    'berlaku_hingga' => $this->normalizeNullableString($data['berlaku_hingga'] ?? null),
                    'nama_jualan' => $namaJualan,
                    'created_at' => $this->normalizeDateTime($data['created_at'] ?? null) ?? now(),
                    'updated_at' => $this->normalizeDateTime($data['updated_at'] ?? null) ?? now(),
                ];

                $exists = DB::table('rombongs')->where('rombong_id', $rombongId)->exists();

                if (!$dryRun) {
                    if ($exists) {
                        DB::table('rombongs')->where('rombong_id', $rombongId)->update($payload);
                    } else {
                        DB::table('rombongs')->insert(array_merge(['rombong_id' => $rombongId], $payload));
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

    private function normalizeNullableString(mixed $value): ?string
    {
        $value = trim((string) $value);

        return $value === '' ? null : $value;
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