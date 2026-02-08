<?php
ini_set('session.cookie_lifetime', 0);
session_start();
//mengambil session login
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

$MyIdDivision = $_SESSION['MyIdDivision'];
$IdUserLevel = $_SESSION['IdUserLevel'];
$MyIdJabatan = $IdUserLevel;

$StaffAccess = $_SESSION['StaffAccess'];
$ManagerAccess = $_SESSION['ManagerAccess'];
$DirectorAccess = $_SESSION['DirectorAccess'];

include('../../../../../Connection/DbaConnection.php');
include('../../../../../Library/inc.session.php');
include('../../../../../Function/DateToIndo.php');
include('../../../../../Function/TglMysql_Vuk.php');
include('../../../../../Function/Enkripsi/function.php');
include('../../../../../Function/DatePendek.php');

date_default_timezone_set('Asia/Jakarta');


$IdBarang = mysqli_real_escape_string($koneksi, trim($_POST['IdBarang']));
$IdProject = mysqli_real_escape_string($koneksi, trim($_POST['IdProject']));

//mengambil barang
if ($IdBarang != '' and $IdProject != '') {
    //cek stock card
    $q20 = mysqli_query($koneksi, "SELECT
                                                        rpt_stockcard.IdStockcard,
                                                        rpt_stockcard.TglRecord AS TglOut,
                                                        rpt_stockcard.Qty AS QtyOut,
                                                        rpt_stockcard.Hpp AS HppOut,
                                                        rpt_stockcard.DocNo AS DocNoOut,
                                                        ms_item_satuan.NmMsItemSat AS NmMsItemSatOut,
                                                        tr_stockout_dt.KdCoaDetail AS KdCoaAccOut
                                                    FROM
                                                        rpt_stockcard
                                                        JOIN ms_inventory_barang ON ms_inventory_barang.IdBarang = rpt_stockcard.IdBarang
                                                        JOIN tr_stockout_dt ON tr_stockout_dt.IdBarang = rpt_stockcard.IdBarang AND rpt_stockcard.DocNo = tr_stockout_dt.IdProjectStockOut
                                                        JOIN ms_item_satuan ON ms_item_satuan.IdMsItemSat = ms_inventory_barang.IdMsItemSat
                                                    WHERE
                                                        rpt_stockcard.IdBarang = '$IdBarang' AND
                                                        rpt_stockcard.KeluarMasuk = 'o' AND
                                                        rpt_stockcard.IdProject = '$IdProject'  AND
                                                        rpt_stockcard.IdOwner = '$IdProject'
                                                    ORDER BY
                                                        rpt_stockcard.IdStockcard desc
                                                    LIMIT
                                                        10
                                                ");

    $JumlahData = mysqli_num_rows($q20);

    if ($JumlahData == 0) {
        echo '<br><i class="text-warning"> No Data for this item</i>';
    } else {
?>
        <br>


        <div class="row">
            <div class="col-sm">
                <i class="text-warning">Record ini hanya menampilkan 10 data pemakaian material terakhir</i>
            </div>
        </div>

        <br>

        <div class="card">
            <div class="card-body">
                <table class="table table-sm table-hover" style="width: 100%;">
                    <thead>
                        <tr>
                            <th>Choose</th>
                            <th>ID</th>
                            <th>Sock Out Date</th>
                            <th>Unit</th>
                            <th class="text-right">Qty Stockcard</th>
                            <th class="text-right">Qty Return</th>
                            <th class="text-right">Unit Price</th>
                            <th>Coa Accounting</th>
                            <th>Ref No</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php

                        $No = 1;
                        while ($data_q20 = mysqli_fetch_assoc($q20)) {
                            $IdStockcard = $data_q20['IdStockcard'];
                            $TglOut = $data_q20['TglOut'];
                            $QtyOut = 0 - $data_q20['QtyOut'];
                            $HppOut = $data_q20['HppOut'];
                            $DocNoOut = $data_q20['DocNoOut'];
                            $NmMsItemSatOut = $data_q20['NmMsItemSatOut'];
                            $KdCoaAccOut = $data_q20['KdCoaAccOut'];

                            if ($KdCoaAccOut != 0) {
                                //mengambil coa
                                $q21 = mysqli_query($koneksi, "SELECT
                                                                    NmCoaDetail AS NmCoaDetailOut
                                                                FROM
                                                                    mscoa4_detail
                                                                WHERE
                                                                    KdCoaDetail = '" . $KdCoaAccOut . "'
                                                            ");
                                $data_q21 = mysqli_fetch_assoc($q21);
                                $NmCoaDetailOut = $data_q21['NmCoaDetailOut'];

                                $NmCoaTampil = $KdCoaAccOut . ' - ' . $NmCoaDetailOut;
                            } else {
                                $NmCoaTampil = '<quote class="text-danger">Not Set</quote>';
                            }

                        ?>

                            <tr>
                                <td>
                                    <div class="custom-control custom-checkbox">
                                        <input class="custom-control-input" type="checkbox" id="IdStockcard-<?php echo $No; ?>" value="<?php echo $IdStockcard; ?>" name="IdStockcard-<?php echo $No; ?>">
                                        <label for="IdStockcard-<?php echo $No; ?>" class="custom-control-label"></label>
                                    </div>
                                </td>
                                <td><?php echo $IdStockcard; ?></td>
                                <td><?php echo datetoindo($TglOut); ?></td>
                                <td><?php echo $NmMsItemSatOut; ?></td>
                                <td class="text-right">
                                    <?php
                                    //number pembulatan
                                    if (strpos($QtyOut, ".") !== false) {
                                        // Is float
                                        $decimals = strlen($QtyOut) - (strpos($QtyOut, ".") + 1);
                                    } else {
                                        // Is integer == no decimals
                                        $decimals = 2;
                                    }

                                    echo number_format($QtyOut, $decimals, ',', '.');
                                    ?>
                                    <input type="text" id="QtyOut-<?php echo $No; ?>" name="QtyOut-<?php echo $No; ?>" value="<?php echo $QtyOut; ?>" hidden readonly>

                                </td>
                                <td class="text-right">
                                    <input type="text" id="QtyRetur-<?php echo $No; ?>" class="form-control form-control-sm col-sm text-right border-success" placeholder="Max retur <?php echo $QtyOut; ?>" name="QtyRetur-<?php echo $No; ?>">
                                </td>
                                <td class="text-right">
                                    <?php
                                    //number pembulatan
                                    if (strpos($HppOut, ".") !== false) {
                                        // Is float
                                        $decimals1 = strlen($HppOut) - (strpos($HppOut, ".") + 1);
                                    } else {
                                        // Is integer == no decimals
                                        $decimals1 = 2;
                                    }

                                    echo number_format($HppOut, $decimals1, ',', '.');
                                    ?>
                                    <input type="text" id="HppOut-<?php echo $No; ?>" name="HppOut-<?php echo $No; ?>" value="<?php echo $HppOut; ?>" hidden readonly>
                                </td>
                                <td><?php echo $NmCoaTampil; ?></td>
                                <td><?php echo $DocNoOut; ?></td>
                            </tr>

                            <input type="number" id="KdCoaAccOut-<?php echo $No; ?>" value="<?php echo $KdCoaAccOut; ?>" name="KdCoaAccOut-<?php echo $No; ?>" hidden readonly>

                            <!-- New SPK Volume -->
                            <script type="text/javascript">
                                var rupiahVolNew<?php echo $No; ?> = document.getElementById('QtyRetur-<?php echo $No; ?>');
                                rupiahVolNew<?php echo $No; ?>.addEventListener('keyup', function(e) {
                                    // tambahkan 'Rp.' pada saat form di ketik
                                    // gunakan fungsi formatRupiah() untuk mengubah angka yang di ketik menjadi format angka
                                    rupiahVolNew<?php echo $No; ?>.value = formatRupiah(this.value, '');
                                });

                                /* Fungsi formatRupiah */
                                function formatRupiah(angka, prefix) {
                                    var number_string = angka.replace(/[^,\d]/g, '').toString(),
                                        split = number_string.split(','),
                                        sisa = split[0].length % 3,
                                        rupiahVolNew<?php echo $No; ?> = split[0].substr(0, sisa),
                                        ribuan = split[0].substr(sisa).match(/\d{3}/gi);

                                    // tambahkan titik jika yang di input sudah menjadi angka ribuan
                                    if (ribuan) {
                                        separator = sisa ? '.' : '';
                                        rupiahVolNew<?php echo $No; ?> += separator + ribuan.join('.');
                                    }

                                    rupiahVolNew<?php echo $No; ?> = split[1] != undefined ? rupiahVolNew<?php echo $No; ?> + ',' + split[1] : rupiahVolNew<?php echo $No; ?>;
                                    return prefix == undefined ? rupiahVolNew<?php echo $No; ?> : (rupiahVolNew<?php echo $No; ?> ? '' + rupiahVolNew<?php echo $No; ?> : '');
                                }
                            </script>
                        <?php
                            $No++;
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card">
            <div class="card-body">
                <textarea class="form-control form-control-sm" placeholder="Keterangan" id="Keterangan" name="Keterangan" required></textarea>
            </div>
        </div>

        <input type="number" value="<?php echo $JumlahData; ?>" id="JumlahData" name="JumlahData" hidden readonly>



        <div class="row">
            <div class="col-sm text-right">
                <input type="submit" name="SaveSubmit" value="Save" class='btn btn-outline-success btn-xs col-2 text-white' onclick="return confirm('Apakah anda yakin akan submit data ini ?');" />
            </div>
        </div>


        <script>
            function validateForm() {
                let JumlahData = document.forms["myForm"]["JumlahData"].value;
                let JumlahDiCheck = 0;
                let JumlahDiCheckAdaQty = 0;
                let JumlahQtySesuai = 0;

                for (i = 1; i <= JumlahData; i++) {
                    let Check = document.getElementById("IdStockcard-" + i).checked;

                    let QtyOut = document.forms["myForm"]["QtyOut-" + i].value; //qty yang keluar dari stockcard

                    let QtyReturKotor = document.forms["myForm"]["QtyRetur-" + i].value;
                    let QtyReturKotor1 = QtyReturKotor.replace(/[^\d,]+/g, ''); //menghapus titik
                    let QtyRetur = QtyReturKotor1.replace(/,/g, '.'); //mengubah koma jadi titik

                    if (Check) {
                        JumlahDiCheck++;
                    }

                    if (Check && QtyRetur > 0) {
                        JumlahDiCheckAdaQty++;
                    }

                    if (Check && QtyRetur > 0 && (parseFloat(QtyRetur) <= parseFloat(QtyOut))) {
                        JumlahQtySesuai++;
                    }

                }

                if (JumlahDiCheck == 0) {
                    alert('Minimal pilih 1 data');
                    return false;
                } else {
                    if (JumlahDiCheck != JumlahDiCheckAdaQty) {
                        alert('Data yang dicheck harus diisi qty returnya');
                        return false;
                    } else {
                        if (JumlahDiCheckAdaQty != JumlahQtySesuai) {
                            alert('qty yang diretur harus lebih kecil dari qty stockcard');
                            return false;
                        } else {
                            return true;
                        }
                    }
                }

            }
        </script>


<?php
    }
} else {
    echo 'Silahkan pilih barang dulu';
}
