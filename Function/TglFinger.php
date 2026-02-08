<?php
function TglFinger($tanggal)
{
    // Ubah dari format dd/mm/yyyy ke yyyy-mm-dd
    $pecah = explode('/', $tanggal);
    if (count($pecah) === 3) {
        return $pecah[2] . '-' . $pecah[1] . '-' . $pecah[0];
    }
    return null; // format tidak valid
}
