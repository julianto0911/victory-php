<?php

//fungsi merubah tanggal menjadi format mysql
function TglMysql_ThnBln($tanggal)
{

    $pecahkan = explode('-', $tanggal);

    // variabel pecahkan 0 = bulan
    // variabel pecahkan 1 = tahun

    //mengubah format tanggal, pada txt formatnya = DD-MM-YYYY dirubah ke YYYY-MM-01

    return $pecahkan[1] . '-' . $pecahkan[0] . '-01';
}
