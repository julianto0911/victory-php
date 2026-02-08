<?php
session_start();
$UserId = $_SESSION['UserId'];
$UserName = $_SESSION['UserName'];
$IdUserLevel = $_SESSION['IdUserLevel'];
$IdSysUserLoc = $_SESSION['IdSysUserLoc'];

$IdMenu = $_SESSION['IdMenu'];
$ValidasiAccess = $_SESSION['ValidasiAccess'];
$ValidasiInput = $_SESSION['ValidasiInput'];
$ValidasiPost = $_SESSION['ValidasiPost'];
$ValidasiApprove = $_SESSION['ValidasiApprove'];
$IdProjectAccess = $_SESSION['IdProjectAccess'];

include('../../../../../../Connection/DbaConnection.php');
include('../../../../../../Library/inc.session.php');
include('../../../../../../Function/DateToIndo.php');
include('../../../../../../Function/Enkripsi/function.php');

date_default_timezone_set('Asia/Jakarta');


$IdSpk = mysqli_real_escape_string($koneksi, trim($_POST['e_IdSpk']));
$SpkTipe = mysqli_real_escape_string($koneksi, trim($_POST['e_SpkTipe']));



if ($IdSpk != 'null') {
    if ($SpkTipe == 'S') {
        $q30 = mysqli_query($koneksi, "SELECT
                                        tr_spk_finalsewaalat_dt.IdSpkSewaDt AS IdSpkDt,
                                        tr_spk_finalsewaalat_dt.NmAlatSewaDt AS NmAlatSpkDt,
                                        ms_item_satuan.NmMsItemSat AS NmSatuanSpkDt,
                                        tr_spk_finalsewaalat_dt.QtySewaDt AS QtySpkDt,
                                        tr_spk_finalsewaalat_dt.DppSatuan AS DppSatuanDt,
                                        tr_spk_finalsewaalat_dt.IdPpn AS IdPpnDt,
                                        tr_spk_finalsewaalat_dt.IdPph AS IdPphDt,
                                        tr_spk_finalsewaalat_dt.KdMsCoaProjectDt
                                    FROM
                                        tr_spk_finalsewaalat_dt
                                        JOIN ms_item_satuan ON tr_spk_finalsewaalat_dt.IdMsItemSat = ms_item_satuan.IdMsItemSat
                                    WHERE
                                        tr_spk_finalsewaalat_dt.IdSpkSewaHd = '$IdSpk'
                                ");
    } else  if ($SpkTipe == 'B') {
        $q30 = mysqli_query($koneksi, "SELECT
                                        tr_spk_alatbeli_dt.IdAlatBeliDt  AS IdSpkDt,
                                        tr_spk_alatbeli_dt.NmAsset AS NmAlatSpkDt,
                                        ms_item_satuan.NmMsItemSat AS NmSatuanSpkDt,
                                        tr_spk_alatbeli_dt.Qty AS QtySpkDt,
                                        tr_spk_alatbeli_dt.DppSatuan AS DppSatuanDt,
                                        tr_spk_alatbeli_dt.IdPpn AS IdPpnDt,
                                        tr_spk_alatbeli_dt.IdPph AS IdPphDt,
                                        tr_spk_alatbeli_dt.KdMsCoaProjectDt
                                    FROM
                                        tr_spk_alatbeli_dt
                                        JOIN ms_item_satuan ON tr_spk_alatbeli_dt.IdMsItemSat = ms_item_satuan.IdMsItemSat
                                    WHERE
                                        tr_spk_alatbeli_dt.IdSpkAlatbeliHd = '$IdSpk'
                                ");
    } else  if ($SpkTipe == 'M') {
        $q30 = mysqli_query($koneksi, "SELECT
                                        tr_spk_maintainalat_dt.IdMainAlatDt  AS IdSpkDt,
                                        tr_spk_maintainalat_dt.UraianMainAlatDt AS NmAlatSpkDt,
                                        ms_item_satuan.NmMsItemSat AS NmSatuanSpkDt,
                                        tr_spk_maintainalat_dt.Qty AS QtySpkDt,
                                        tr_spk_maintainalat_dt.DppSatuan AS DppSatuanDt,
                                        tr_spk_maintainalat_dt.IdPpn AS IdPpnDt,
                                        tr_spk_maintainalat_dt.IdPph AS IdPphDt,
                                        tr_spk_maintainalat_dt.KdMsCoaProjectDt
                                    FROM
                                        tr_spk_maintainalat_dt
                                        JOIN ms_item_satuan ON tr_spk_maintainalat_dt.IdMsItemSat = ms_item_satuan.IdMsItemSat
                                    WHERE
                                        tr_spk_maintainalat_dt.IdSpkMainAlatHd = '$IdSpk'
                                ");
    }


?>
    <table class="table table-sm table-hover" style="width: 100%;">
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Uom</th>
                <th class='text-right'>Qty PO</th>
                <th class='text-right'>Qty GR</th>
                <th class='text-right'>Qty Return</th>
            </tr>
        </thead>

        <tbody>
            <?php
            $NoUrut = 1;
            while ($data_q30 = mysqli_fetch_assoc($q30)) {
                $IdSpkDt = $data_q30['IdSpkDt'];
                $NmAlatSpkDt = $data_q30['NmAlatSpkDt'];
                $NmSatuanSpkDt = $data_q30['NmSatuanSpkDt'];
                $QtySpkDt = $data_q30['QtySpkDt'];

                $DppSatuanDt = $data_q30['DppSatuanDt'];
                $IdPpnDt = $data_q30['IdPpnDt'];
                $IdPphDt = $data_q30['IdPphDt'];

                $KdMsCoaProjectDt = $data_q30['KdMsCoaProjectDt'];

                //mengambil qty logistik
                $q31 = mysqli_query($koneksi, "SELECT
                                                    SUM(tr_gr_alat_dt.QtyTerima) AS QtyTerimaGr
                                                FROM
                                                    tr_gr_alat_hd
                                                    JOIN tr_gr_alat_dt ON tr_gr_alat_hd.IdGrAlatHd = tr_gr_alat_dt.IdGrAlatHd
                                                WHERE
                                                    tr_gr_alat_hd.IdPoHd = '$IdSpk' AND
                                                    tr_gr_alat_dt.IdTransaksiDt = '$IdSpkDt' AND
                                                    tr_gr_alat_hd.StatusGrAlatHd != 'v'
                                                    

                                                ");
                $data_q31 = mysqli_fetch_assoc($q31);
                $QtyTerimaGr = $data_q31['QtyTerimaGr'];

                $QtyTerimaGr = $QtyTerimaGr ?? 0;

                $QtyMaxTerima =  $QtyTerimaGr;

                //hanya bisa diretur max QtyMaxTerima. sisanya harus retur lapangan dulu.

                //Aambil nilai ppn
                $q32 = mysqli_query($koneksi, "SELECT
                                                    NilaiTax AS PersenPpnDt
                                                FROM
                                                    ms_tax
                                                WHERE
                                                    IdTax = '$IdPpnDt'
                                            ");
                $data_q32 = mysqli_fetch_assoc($q32);
                $PersenPpnDt = $data_q32['PersenPpnDt'];

                //Aambil nilai pph
                $q33 = mysqli_query($koneksi, "SELECT
                                                    NilaiTax AS PersenPphDt
                                                FROM
                                                    ms_tax
                                                WHERE
                                                    IdTax = '$IdPphDt'
                                            ");
                $data_q33 = mysqli_fetch_assoc($q33);
                $PersenPphDt = $data_q33['PersenPphDt'];

                echo "  <tr>
                            <td>
                                $IdSpkDt
                                <input type='text' id='IdSpkDt_FormAddSpkRt-$NoUrut' value = '$IdSpkDt' hidden readonly>
                            </td>
                            <td>" . ucwords($NmAlatSpkDt) . "</td>
                            <td>" . ucwords($NmSatuanSpkDt) . "</td>
                            <td class='text-right'>" . number_format($QtySpkDt, 2, ',', '.') . "</td>
                            <td class='text-right'>" . number_format($QtyTerimaGr, 2, ',', '.') . "</td>
                            <td class='text-right col-2'>
                                <div class='d-flex justify-content-end'>
                                    <input type='number' id='QtyRetur_FormAddSpkRtr-$NoUrut' placeholder='Max $QtyMaxTerima' class='form-control form-control-sm' min='0' max='$QtyMaxTerima' oninput='validasiQty(this, $QtyMaxTerima,$NoUrut)'  style='width: 120px;text-align: right;'>
                                </div>
                                <input type='text' id='IdPpnDt_FormAddSpkRt-$NoUrut' value = '$IdPpnDt' hidden readonly>
                                <input type='text' id='IdPphDt_FormAddSpkRt-$NoUrut' value = '$IdPphDt' hidden readonly>
                                <input type='number' id='DppSatuanDt_FormAddSpkRt-$NoUrut' value = '$DppSatuanDt' hidden readonly>

                                <input type='number' id='PersenPpnDt_FormAddSpkRt-$NoUrut' value = '$PersenPpnDt' hidden readonly>
                                <input type='number' id='NilaiPpnDt_FormAddSpkRt-$NoUrut' hidden readonly>

                                <input type='number' id='PersenPphDt_FormAddSpkRt-$NoUrut' value = '$PersenPphDt' hidden readonly>
                                <input type='number' id='NilaiPphDt_FormAddSpkRt-$NoUrut' hidden readonly>

                                <input type='number' id='SubtotalDpp_FormAddSpkRt-$NoUrut' hidden readonly>
                                <input type='number' id='LineNetRetur_FormAddSpkRt-$NoUrut' hidden readonly>

                                <input type='number' id='KdMsCoaProjectDt_FormAddSpkRt-$NoUrut' value='$KdMsCoaProjectDt' hidden readonly>
                            </td>
                        </tr>
                    ";

                $NoUrut++;
            }

            echo "<input type='number' id='JumlahDataSpkDt_FormAddSpkRtr' value='" . ($NoUrut - 1) . "' hidden>";
            ?>

        </tbody>
    </table>

    <!-- Letakkan SATU definisi saja, di luar loop -->
    <script>
        function kalkulator(noUrut) {
            // ambil nilai, pastikan numeric
            const dpp = parseFloat(
                document.getElementById('DppSatuanDt_FormAddSpkRt-' + noUrut).value
            ) || 0;

            const qty = parseFloat(
                document.getElementById('QtyRetur_FormAddSpkRtr-' + noUrut).value
            ) || 0;

            const persenppn = parseFloat(
                document.getElementById('PersenPpnDt_FormAddSpkRt-' + noUrut).value
            ) || 0;

            const persenpph = parseFloat(
                document.getElementById('PersenPphDt_FormAddSpkRt-' + noUrut).value
            ) || 0;

            const subtotal = dpp * qty;

            const nilaippn = (subtotal * persenppn) / 100;
            const nilaipph = 0 - (subtotal * persenpph) / 100;

            const linenet = subtotal + nilaippn + nilaipph;


            document.getElementById('LineNetRetur_FormAddSpkRt-' + noUrut)
                .value = linenet;

            document.getElementById('NilaiPpnDt_FormAddSpkRt-' + noUrut)
                .value = nilaippn;

            document.getElementById('NilaiPphDt_FormAddSpkRt-' + noUrut)
                .value = nilaipph;

            document.getElementById('SubtotalDpp_FormAddSpkRt-' + noUrut)
                .value = subtotal;
        }
    </script>

    <script>
        /*
        function validasiQty(el, max, noUrut) {
            // Pastikan value numerik
            let val = parseFloat(el.value) || 0;

            // Jika melebihi batas, kunci ke nilai maksimum
            if (val > max) {
                el.value = max;
                val = max;
            }

            // Panggil ulang kalkulator agar semua subtotal tersinkron
            kalkulator(noUrut);
        }
        */
        
        /*
        // dipolot hanya 2 digit
        function validasiQty(el, max, noUrut) {
            let val = el.value;

            // kalau user belum selesai ketik, jangan paksa jadi angka
            if (val === '' || val === '.' || val === '0.') return;

            val = parseFloat(val) || 0;

            // batasi maksimal
            if (val > max) val = max;

            // batasi hanya 2 digit desimal
            let parts = val.toString().split(".");
            if (parts[1] && parts[1].length > 2) {
                parts[1] = parts[1].substring(0, 2);
                val = parseFloat(parts.join("."));
            }

            el.value = val;

            kalkulator(noUrut);
        }
        */
        
        /*
        function validasiQty(el, max, noUrut) {
            let val = el.value.replace(',', '.'); // ubah koma jadi titik
        
            if (val === '' || val === '.' || val === '0.') return;
        
            val = parseFloat(val) || 0;
            if (val > max) val = max;
        
            // batasi dua desimal
            let parts = val.toString().split(".");
            if (parts[1] && parts[1].length > 2) {
                parts[1] = parts[1].substring(0, 2);
                val = parseFloat(parts.join("."));
            }
        
            el.value = val;
            kalkulator(noUrut);
        }
        
        
        // format rapi saat user selesai ketik
        function formatQty(el) {
            if (el.value !== '') {
                el.value = parseFloat(el.value).toFixed(2);
            }
        }
        */
        function validasiQty(el, max, noUrut) {
    // izinkan angka, koma, titik
    let val = el.value.replace(',', '.');

    // kalau kosong, keluar
    if (val === '' || val === '.' || val === '0.') return;

    // validasi pola: max 4 desimal
    const regex = /^\d{0,7}(\.\d{0,4})?$/;
    if (!regex.test(val)) {
        // hapus karakter terakhir kalau melanggar pola
        el.value = el.value.slice(0, -1);
        return;
    }

    // cek max jika sudah angka valid
    const num = parseFloat(val);
    if (!isNaN(num) && num > max) {
        el.value = max.toString().replace('.', ',');
        return;
    }

    kalkulator(noUrut);
}

// format rapi saat user selesai ketik (onblur)
function formatQty(el) {
    if (el.value !== '') {
        let val = parseFloat(el.value.replace(',', '.')) || 0;
        el.value = val.toFixed(2).replace('.', ',');
    }
}

        
        
        
    </script>
    
    <style>
        /* Chrome, Safari, Edge, Opera */
        input::-webkit-outer-spin-button,
        input::-webkit-inner-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }

        /* Firefox */
        input[type=number] {
            -moz-appearance: textfield;
        }
    </style>

<?php
} else {
    echo '<i class="text-warning">Please select spk/po</i>';
}
