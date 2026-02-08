<?php
function formatBulanTahun($tanggal)
{
    setlocale(LC_TIME, 'id_ID.utf8'); // untuk sistem Linux
    // Untuk Windows, gunakan: setlocale(LC_TIME, 'indonesian');

    $timestamp = strtotime($tanggal);
    return strftime('%B %Y', $timestamp); // Contoh output: April 2025
}
