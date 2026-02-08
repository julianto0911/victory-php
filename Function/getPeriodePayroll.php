<?php
function getPeriodePayroll($TglPayrollAdj)
{
    $tanggal = new DateTime($TglPayrollAdj);
    $cutoffDay = 25;

    // Ambil hari dari tanggal input
    $day = (int)$tanggal->format('d');

    if ($day > $cutoffDay) {
        // Jika lewat dari cutoff, ambil bulan berikutnya tanggal 1
        $tanggal->modify('first day of next month');
    } else {
        // Jika sebelum atau sama dengan cutoff, ambil bulan ini tanggal 1
        $tanggal->modify('first day of this month');
    }

    return $tanggal->format('Y-m-d');
}
