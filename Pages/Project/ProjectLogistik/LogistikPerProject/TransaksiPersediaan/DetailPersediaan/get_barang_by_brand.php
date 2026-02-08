<?php
include('../../../../../../Connection/DbaConnection.php');

if (isset($_POST['IdMsMerek'])) {
    $IdMsMerek = $_POST['IdMsMerek'];

    $query = mysqli_query($koneksi, "SELECT IdBarang, NmBarang FROM ms_inventory_barang WHERE StatusBarang = 'y' AND IdMsMerek = '$IdMsMerek'");
    echo '<option value="" hidden selected>Select Item</option>';
    while ($row = mysqli_fetch_assoc($query)) {
        echo "<option value='{$row['IdBarang']}'>{$row['IdBarang']} - {$row['NmBarang']}</option>";
    }
}
