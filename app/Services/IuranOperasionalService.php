<?php

namespace App\Services;

use App\Models\IuranOperasional;
use App\Models\Rombong;
use Carbon\Carbon;

class IuranOperasionalService
{
    public const NOMINAL_OPERASIONAL = 3000;

    public static function catatUntukRombongSementara(
        Rombong $rombong,
        ?Carbon $tanggal = null,
        ?int $dicatatOleh = null,
        ?string $keterangan = null
    ): ?IuranOperasional {
        if (!$rombong->user_id) {
            return null;
        }

        $isTemporaryPlacement = $rombong->jenis === 'sementara'
            || ($rombong->lapak_asli_id && $rombong->lapak_asli_id != $rombong->lapak_id);

        if (!$isTemporaryPlacement) {
            return null;
        }

        $tanggalOperasional = ($tanggal ?? Carbon::today())->copy()->startOfDay();

        $iuran = IuranOperasional::firstOrNew([
            'user_id' => $rombong->user_id,
            'tanggal_operasional' => $tanggalOperasional->toDateString(),
        ]);

        $iuran->fill([
            'rombong_id' => $rombong->rombong_id,
            'lapak_id' => $rombong->lapak_id,
            'lapak_asli_id' => $rombong->lapak_asli_id,
            'nominal' => self::NOMINAL_OPERASIONAL,
            'keterangan' => $keterangan ?? 'Iuran operasional anggota sementara',
            'dicatat_oleh' => $dicatatOleh,
        ]);

        if (!$iuran->exists) {
            $iuran->status = 'belum_bayar';
            $iuran->tanggal_bayar = null;
        }

        $iuran->save();

        return $iuran;
    }
}