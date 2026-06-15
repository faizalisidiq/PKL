<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Throwable;

class ImportUsersFromCsv extends Command
{
    protected $signature = 'users:import-csv
        {path? : Path to the CSV file}
        {--dry-run : Parse the CSV without writing to the database}';

    protected $description = 'Import atau update data users dari file CSV';

    public function handle(): int
    {
        $path = $this->argument('path') ?: base_path('db_users_final.csv');

        if (!is_string($path) || trim($path) === '') {
            $this->error('Path CSV tidak valid.');
            return self::FAILURE;
        }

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
        $headerMap = array_map(static fn ($column) => Str::of((string) $column)->trim()->toString(), $header);

        $requiredColumns = [
            'user_id',
            'name',
            'email',
            'password',
            'alamat',
            'no_telp',
            'role',
            'status',
            'created_at',
            'updated_at',
        ];

        foreach ($requiredColumns as $requiredColumn) {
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
                    $this->warn("Baris {$rowNumber} dilewati karena format tidak valid.");
                    continue;
                }

                $userId = $this->toInteger($data['user_id'] ?? null);
                $email = $this->normalizeNullableString($data['email'] ?? null);

                if ($userId === null || $email === null) {
                    $skipped++;
                    $this->warn("Baris {$rowNumber} dilewati karena user_id/email kosong.");
                    continue;
                }

                $payload = [
                    'name' => $this->normalizeString($data['name'] ?? ''),
                    'email' => $email,
                    'email_verified_at' => $this->normalizeDateTime($data['email_verified_at'] ?? null),
                    'password' => (string) ($data['password'] ?? ''),
                    'alamat' => $this->normalizeNullableString($data['alamat'] ?? null),
                    'no_telp' => $this->normalizePhoneNumber($data['no_telp'] ?? null),
                    'profile_image' => $this->normalizeNullableString($data['profile_image'] ?? null),
                    'foto_ktp' => $this->normalizeNullableString($data['foto_ktp'] ?? null),
                    'role' => $this->normalizeRole($data['role'] ?? null),
                    'status' => $this->normalizeStatus($data['status'] ?? null),
                    'remember_token' => $this->normalizeNullableString($data['remember_token'] ?? null),
                    'created_at' => $this->normalizeDateTime($data['created_at'] ?? null) ?? now(),
                    'updated_at' => $this->normalizeDateTime($data['updated_at'] ?? null) ?? now(),
                ];

                $existingByEmail = DB::table('users')->where('email', $email)->first();
                $existingByUserId = DB::table('users')->where('user_id', $userId)->first();

                $targetUserId = null;
                $targetMode = 'insert';

                if ($existingByEmail) {
                    $targetUserId = (int) $existingByEmail->user_id;
                    $targetMode = 'email';
                } elseif ($existingByUserId) {
                    $targetUserId = (int) $existingByUserId->user_id;
                    $targetMode = 'user_id';
                }

                if (!$dryRun) {
                    if ($targetMode === 'email') {
                        DB::table('users')
                            ->where('user_id', $targetUserId)
                            ->update($payload);
                    } elseif ($targetMode === 'user_id') {
                        DB::table('users')
                            ->where('user_id', $targetUserId)
                            ->update(array_merge(['user_id' => $userId], $payload));
                    } else {
                        DB::table('users')->insert(array_merge(['user_id' => $userId], $payload));
                    }
                }

                if ($targetMode !== 'insert') {
                    $updated++;
                } else {
                    $inserted++;
                }

                if (
                    $existingByEmail
                    && $existingByUserId
                    && (int) $existingByEmail->user_id !== (int) $existingByUserId->user_id
                ) {
                    $this->warn(sprintf(
                        'Baris %d conflict: email %s sudah ada di user_id %d, sedangkan CSV menunjuk user_id %d. Dipakai record berdasarkan email.',
                        $rowNumber,
                        $email,
                        (int) $existingByEmail->user_id,
                        $userId
                    ));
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

    private function normalizeString(mixed $value): string
    {
        return trim((string) $value);
    }

    private function normalizeNullableString(mixed $value): ?string
    {
        $value = trim((string) $value);

        return $value === '' ? null : $value;
    }

    private function normalizePhoneNumber(mixed $value): ?string
    {
        $value = preg_replace('/\D+/', '', (string) $value);

        return $value === '' ? null : $value;
    }

    private function normalizeDateTime(mixed $value): ?string
    {
        $value = trim((string) $value);

        return $value === '' ? null : $value;
    }

    private function normalizeRole(mixed $value): string
    {
        $role = strtolower(trim((string) $value));

        return in_array($role, ['admin', 'user', 'pembeli'], true) ? $role : 'user';
    }

    private function normalizeStatus(mixed $value): string
    {
        $status = strtolower(trim((string) $value));

        return in_array($status, ['pending', 'approve', 'rejected', 'aktif', 'nonaktif', 'disetujui', 'ditolak'], true)
            ? $status
            : 'approve';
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