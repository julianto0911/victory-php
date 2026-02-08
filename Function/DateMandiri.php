<?php

//fungsi merubah tanggal menjadi format mysql
function DateMandiri($tanggal)
{

    $pecahkan = explode(' ', $tanggal);

    // variabel pecahkan 0 = tahun
    // variabel pecahkan 1 = bulan
    // variabel pecahkan 2 = tanggal

    return $pecahkan[0] . ' ' . $pecahkan[1] . ' ' . $pecahkan[2];
}
