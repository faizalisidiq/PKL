<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Throwable;

class ImportProduksFromCsv extends Command
{
    protected $signature = 'produks:import-csv
        {path? : Path to the CSV file}
        {--dry-run : Parse the CSV without writing to the database}';

    protected $description = 'Import atau update data produk dari file CSV';

    public function handle(): int
    {
        $path = $this->argument('path') ?: base_path('db_produks_dengan_foto.csv');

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

        foreach (['produk_id', 'user_id', 'lapak_id', 'nama_produk', 'slug', 'harga', 'stok', 'satuan', 'foto_produk', 'kategori', 'is_available', 'created_at', 'updated_at'] as $requiredColumn) {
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

                $produkId = $this->toInteger($data['produk_id'] ?? null);
                $userId = $this->toInteger($data['user_id'] ?? null);
                $lapakId = $this->toInteger($data['lapak_id'] ?? null);
                $namaProduk = trim((string) ($data['nama_produk'] ?? ''));
                $slug = trim((string) ($data['slug'] ?? ''));

                if ($produkId === null || $userId === null || $lapakId === null || $namaProduk === '') {
                    $skipped++;
                    continue;
                }

                $payload = [
                    'user_id' => $userId,
                    'lapak_id' => $lapakId,
                    'nama_produk' => $namaProduk,
                    'slug' => $slug !== '' ? $slug : null,
                    'deskripsi' => $this->normalizeNullableString($data['deskripsi'] ?? null),
                    'harga' => $this->normalizeDecimal($data['harga'] ?? null),
                    'stok' => $this->toInteger($data['stok'] ?? null) ?? 0,
                    'satuan' => $this->normalizeNullableString($data['satuan'] ?? null),
                    'foto_produk' => $this->normalizeNullableString($data['foto_produk'] ?? null),
                    'kategori' => $this->normalizeNullableString($data['kategori'] ?? null),
                    'is_available' => $this->toBoolean($data['is_available'] ?? null),
                    'created_at' => $this->normalizeDateTime($data['created_at'] ?? null) ?? now(),
                    'updated_at' => $this->normalizeDateTime($data['updated_at'] ?? null) ?? now(),
                ];

                $exists = DB::table('produks')->where('produk_id', $produkId)->exists();

                if (!$dryRun) {
                    if ($exists) {
                        DB::table('produks')->where('produk_id', $produkId)->update($payload);
                    } else {
                        DB::table('produks')->insert(array_merge(['produk_id' => $produkId], $payload));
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

    private function normalizeDecimal(mixed $value): float
    {
        $value = trim((string) $value);

        return $value === '' ? 0.0 : (float) $value;
    }

    private function toInteger(mixed $value): ?int
    {
        $value = trim((string) $value);

        if ($value === '' || !is_numeric($value)) {
            return null;
        }

        return (int) $value;
    }

    private function toBoolean(mixed $value): bool
    {
        $value = trim((string) $value);

        return in_array($value, ['1', 'true', 'yes', 'y', 'on'], true);
    }
}