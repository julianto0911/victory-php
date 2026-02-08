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

//DETAIL BARANG
include('../../../../../../Connection/DbaConnection.php');
include('../../../../../../Library/inc.session.php');
include('../../../../../../Function/DateToIndo.php');
include('../../../../../../Function/Enkripsi/function.php');

date_default_timezone_set('Asia/Jakarta');



$IdBarang_Detail = mysqli_real_escape_string($koneksi, trim($_POST['IdBarang_Detail']));
$IdProjectLokasiBarangAsal = mysqli_real_escape_string($koneksi, trim($_POST['a_IdProjectLokasiBarangAsal']));


//echo 'IdBarang_Detail = ' . $IdBarang_Detail . '<br>';
//echo 'IdProjectLokasiBarangAsal = ' . $IdProjectLokasiBarangAsal . '<br>';

?>
<div class="row">
    <div class="col-4">
        <label class="text-muted small">Uom</label>
        <select class="form-control" name="IdSatuan_Detail" id="IdSatuan_Detail">
            <?php
            $q2 = mysqli_query($koneksi, "SELECT
                                    ms_item_satuan.IdMsItemSat,
                                    ms_item_satuan.NmMsItemSat
                                FROM
                                    ms_inventory_barang,
                                    ms_item_satuan
                                WHERE
                                    ms_inventory_barang.IdMsItemSat = ms_item_satuan.IdMsItemSat AND
                                    ms_inventory_barang.IdBarang = '" . $IdBarang_Detail . "' AND
                                    ms_inventory_barang.StatusBarang = 'y' 
                                ");

            while ($data_q2 = mysqli_fetch_assoc($q2)) {
                $IdMsItemSat = $data_q2['IdMsItemSat'];
                $NmMsItemSat = $data_q2['NmMsItemSat'];

                echo "<option value='" . $IdMsItemSat . "'>" . $NmMsItemSat . "</option>";
            }
            ?>
        </select>
    </div>

    <div class="col">
        <label class="text-muted small">Owner</label>
        <select class="form-control" name="IdOwnerAsalBarang" id="IdOwnerAsalBarang">
            <option value=""></option>
            <?php
            //ambil idowner stock yang trersedia
            $q200 = mysqli_query($koneksi, "SELECT
                                                rpt_stockcard.IdOwner AS IdOwnerAsalBarang,
                                                tr_project.NmProject AS NmOwnerAsalBarang
                                            FROM
                                                rpt_stockcard
                                                JOIN tr_project ON rpt_stockcard.IdOwner = tr_project.IdProject
                                            WHERE
                                                rpt_stockcard.IdBarang = '$IdBarang_Detail' AND
                                                rpt_stockcard.IdProject = '$IdProjectLokasiBarangAsal'
                                            GROUP BY
                                                rpt_stockcard.IdOwner
                                            ");


            while ($data_q200 = mysqli_fetch_assoc($q200)) {
                $IdOwnerAsalBarang = $data_q200['IdOwnerAsalBarang'];
                $NmOwnerAsalBarang = $data_q200['NmOwnerAsalBarang'];

                echo "<option value='" . $IdOwnerAsalBarang . "'>" . $IdOwnerAsalBarang . ' - ' . $NmOwnerAsalBarang . "</option>";
            }
            ?>
        </select>
    </div>
</div>

<script>
    //owner
    $('#IdOwnerAsalBarang').change(function() {
        var IdBarang_Detail = $('#IdBarang_Detail').val();
        var IdProjectTerimaBarang = $('#IdProjectTujuanBarang').val();
        var IdOwnerAsalBarang = $('#IdOwnerAsalBarang').val();

        $.ajax({
            type: 'POST',
            url: "Pages/Project/ProjectLogistik/LogistikPerProject/TransferMaterial/DetailTransfer/DetailQoh.php",
            data: {
                IdBarang_Detail: IdBarang_Detail,
                IdProjectTerimaBarang: IdProjectTerimaBarang,
                a_IdOwnerAsalBarang: IdOwnerAsalBarang,
            },
            cache: false,
            success: function(msg) {
                $("#Qoh_Detail1").html(msg);
            }
        });
    });
</script>