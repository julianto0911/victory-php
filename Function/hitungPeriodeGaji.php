<?php
function hitungPeriodeGaji($tahun, $bulan, $TglCutoff_Hd)
{
    // Akhir periode = tanggal cutoff bulan ini
    $tgl_akhir = DateTime::createFromFormat('Y-m-d', "$tahun-$bulan-$TglCutoff_Hd");

    // Awal periode = satu hari setelah tanggal cutoff bulan sebelumnya
    $tgl_awal = clone $tgl_akhir;
    $tgl_awal->modify('-1 month')->modify('+1 day');

    return [
        'awal' => $tgl_awal->format('Y-m-d'),
        'akhir' => $tgl_akhir->format('Y-m-d')
    ];
}
