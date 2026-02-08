<?php
include('../../../../../../Connection/DbaConnection.php');

$IdDt = mysqli_real_escape_string($koneksi, $_POST['IdDt']);

if ($IdDt) {
    $delete = mysqli_query($koneksi, "DELETE FROM tr_persediaan_dt WHERE IdDt = '$IdDt'");
    if ($delete) {
        echo 'success';
    } else {
        echo 'error';
    }
} else {
    echo 'invalid';
}
