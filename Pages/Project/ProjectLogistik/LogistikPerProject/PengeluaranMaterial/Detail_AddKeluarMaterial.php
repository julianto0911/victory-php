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

$MyIdDivision = $_SESSION['MyIdDivision'];
$IdUserLevel = $_SESSION['IdUserLevel'];
$MyIdJabatan  = $IdUserLevel;

$StaffAccess = $_SESSION['StaffAccess'];
$ManagerAccess = $_SESSION['ManagerAccess'];
$DirectorAccess = $_SESSION['DirectorAccess'];

include('../../../../../Connection/DbaConnection.php');
include('../../../../../Library/inc.session.php');
include('../../../../../Function/DateToIndo.php');
include('../../../../../Function/TglMysql_Vuk.php');
include('../../../../../Function/Enkripsi/function.php');
include('../../../../../Function/DatePendek.php');
include('../../../../../Function/MixFuncAll.php');


date_default_timezone_set('Asia/Jakarta');


$IdBarang_AddKeluarMaterial = mysqli_real_escape_string($koneksi, trim($_POST['IdBarang_AddKeluarMaterial']));
$IdProject_AddKeluarMaterial = mysqli_real_escape_string($koneksi, trim($_POST['IdProject_AddKeluarMaterial']));

//mengambil satuan barang
$q2 = mysqli_query($koneksi, "SELECT
                                    ms_item_satuan.NmMsItemSat,
                                    ms_item_satuan.IdMsItemSat
                                FROM
                                    ms_inventory_barang,
                                    ms_item_satuan
                                WHERE
                                    ms_inventory_barang.IdBarang = '" . $IdBarang_AddKeluarMaterial . "' AND
                                    ms_inventory_barang.IdMsItemSat = ms_item_satuan.IdMsItemSat 
                                ");

$data_q2 = mysqli_fetch_array($q2);
$IdMsItemSat = $data_q2['IdMsItemSat'];
$NmMsItemSat = $data_q2['NmMsItemSat'];

//mengangambil stock di gudang
$q3 = mysqli_query($koneksi, "SELECT
                                    SUM(Qty) As Qoh
                                FROM
                                    rpt_stockcard
                                WHERE
                                    IdBarang = '$IdBarang_AddKeluarMaterial' AND
                                    IdProject = '$IdProject_AddKeluarMaterial' and
                                    IdOwner = '$IdProject_AddKeluarMaterial'
                                ");
$data_q3 = mysqli_fetch_assoc($q3);
$Qoh_cek = fixFloat4($data_q3['Qoh']);

//echo '$Qoh_cek = '.$Qoh_cek;

if ($Qoh_cek == '') {
    $Qoh = 0;
} else {
    $Qoh = $Qoh_cek;
}

//echo 'IdBarang_AddKeluarMaterial = '.$IdBarang_AddKeluarMaterial.'<br>';
//echo 'IdProject_AddKeluarMaterial = '.$IdProject_AddKeluarMaterial.'<br>';

//mengambil data pending pada inputan pengeluaran
$q4 = mysqli_query($koneksi, "SELECT
                                    SUM(tr_stockout_dt.QtyMinta) AS TotalMintaHold
                                FROM
                                    tr_stockout_dt,
                                    tr_stockout_hd
                                WHERE
                                    tr_stockout_dt.IdBarang = '" . $IdBarang_AddKeluarMaterial . "' AND
                                    tr_stockout_hd.IdProjectStockOut = tr_stockout_dt.IdProjectStockOut AND
                                    tr_stockout_hd.StatusStockOut in ('a','b') AND
                                    tr_stockout_hd.IdProject = '" . $IdProject_AddKeluarMaterial . "'
                            ");
$data_q4 = mysqli_fetch_assoc($q4);
$TotalMintaHoldCek = $data_q4['TotalMintaHold'];
if ($TotalMintaHoldCek == '') {
    $TotalMintaHold = 0;
} else {
    $TotalMintaHold = $TotalMintaHoldCek;
}



$MaxKeluar = $Qoh - $TotalMintaHold;



//echo 'Qoh = ' . $Qoh . '<br>';
//echo 'TotalMintaHold = '.$TotalMintaHold.'<br>';
//echo 'MaxKeluar = '.$MaxKeluar.'<br>';


?>


<div class="row">
    <div class="col-sm">
        <div class="form-group text-right">
            <label class="text-muted small">Unit</label>
            <input type="text" class="form-control form-control-sm text-right" value="<?php echo $NmMsItemSat; ?>" readonly>
            <input type="text" class="form-control" value="<?php echo $IdMsItemSat; ?>" id="IdMsItemSat_AddKeluarMaterial" readonly hidden>
        </div>
    </div>
    <div class="col-sm">
        <div class="form-group text-right">
            <label class="text-muted small">Stock On Hand</label>
            <input type="text" class="form-control text-right form-control-sm" id="Qoh_AddKeluarMaterial" readonly value="<?php echo $Qoh; ?>" spellcheck="false">
        </div>
    </div>
    <div class="col-sm">
        <div class="form-group text-right">
            <label class="text-muted small">Qty On Hold</label>
            <input type="text" class="form-control text-right form-control-sm" id="Qoh_OnHold" readonly value="<?php echo $TotalMintaHold; ?>" spellcheck="false">
        </div>
    </div>
    <div class="col-sm">
        <div class="form-group text-right">
            <label class="text-muted small">Stock Out</label>
            <input type="text" class="form-control text-right form-control-sm" id="QtyMinta_AddKeluarMaterial" spellcheck="false" placeholder="Max <?php echo $MaxKeluar; ?>">
        </div>
    </div>
</div>
<div class="row">
    <div class="col-sm">
        <div class="form-group">
            <select class="form-control select2" id="KdCoaDetail_AddKeluarMaterial" required style="width:100%">
                <option value=""></option>
                <?php
                $q1 = mysqli_query($koneksi, "SELECT KdCoaDetail, NmCoaDetail FROM mscoa4_detail WHERE StatusCoaDetail = 'y' AND UseOnLogistics = 'Y'  ORDER BY NmCoaDetail");
                while ($data_q1 = mysqli_fetch_array($q1)) {
                    $KdCoaDetail = $data_q1['KdCoaDetail'];
                    $NmCoaDetail = $data_q1['NmCoaDetail'];
                    echo "<option value=" . $KdCoaDetail . ">" . $KdCoaDetail . ' - ' . $NmCoaDetail . "</option>";
                }
                ?>
            </select>
        </div>
    </div>
</div>
<div class="row">
    <div class="col-sm">
        <div class="form-group">
            <input type="text" id="Ket_AddKeluarMaterial" spellcheck="false" class="form-control form-control-sm" placeholder="Keterangan Permintaan" required>
            <input type="number" id="MaxKeluar_AddKeluarMaterial" value="<?php echo $MaxKeluar; ?>" readonly hidden>
        </div>
    </div>
    <div class="col-sm-2">
        <div class="form-group">
            <input type="button" class="btn btn-danger btn-xs col-sm" id="AddItem" name="AddItem" value="ADD">
        </div>
    </div>
</div>

<!-- submit detail data -->
<script type="text/javascript">
    $(document).ready(function() {
        $('#AddItem').click(function() {
            var a_IdBarang = $('#IdBarang_AddKeluarMaterial').val();
            var a_IdMsItemSat = $('#IdMsItemSat_AddKeluarMaterial').val();
            var a_IdProject = $('#IdProject').val();
            var a_Qoh = $('#Qoh_AddKeluarMaterial').val();
            var a_QtyMinta = $('#QtyMinta_AddKeluarMaterial').val();
            var a_Keterangan = $('#Ket_AddKeluarMaterial').val();
            var a_IdProjectStockOut = $('#IdProjectStockOut').val();
            var a_QohOnHold = $('#Qoh_OnHold').val();
            var a_MaxKeluar = $('#MaxKeluar_AddKeluarMaterial').val();
            var a_KdCoaDetail = $('#KdCoaDetail_AddKeluarMaterial').val();



            if (a_QtyMinta <= 0) {
                $('#alert').html('<div class="text-warning">Qty Minta harus lebih besar dari 0 </div>');
            } else if (a_Keterangan == '') {
                $('#alert').html('<div class="text-warning">Keterangan harus diisi </div>');
            } else if (a_KdCoaDetail == '') {
                $('#alert').html('<div class="text-warning">COA Accounting harus diisi </div>');
            } else {
                $.ajax({
                    type: 'post',
                    url: 'Pages/Project/ProjectLogistik/LogistikPerProject/PengeluaranMaterial/SaveDataItem.php',
                    data: {
                        a_IdBarang: a_IdBarang,
                        a_IdMsItemSat: a_IdMsItemSat,
                        a_IdProject: a_IdProject,
                        a_Qoh: a_Qoh,
                        a_QtyMinta: a_QtyMinta,
                        a_Keterangan: a_Keterangan,
                        a_IdProjectStockOut: a_IdProjectStockOut,
                        a_QohOnHold: a_QohOnHold,
                        a_MaxKeluar: a_MaxKeluar,
                        a_KdCoaDetail: a_KdCoaDetail,
                    },
                    success: function(data) {
                        if (data == 'kosong') {
                            $('#alert').html('<div class="text-warning"><i class="fa-solid fa-square-xmark"></i> FAILED (Empty Data !)</div>');
                        } else if (data == 'true') {
                            FetchRecord();
                            $('#alert').html('<div class="text-success"><i class="fa-solid fa-square-check"></i> Data successfully saved</div>');
                            $("#DetailAddKeluarMaterial_Div").hide();
                        } else if (data == 'StatusBerubah') {
                            $('#alert').html('<div class="text-warning"><i class="fa-solid fa-square-xmark"></i> FAILED (Status Penerimaan berubah, silahkan refresh browser anda)</div>');
                        } else if (data == 'DoubleItem') {
                            $('#alert').html('<div class="text-warning"><i class="fa-solid fa-square-xmark"></i> FAILED (Item ini sudah ada pada list permintaan barang)</div>');
                        } else if (data == 'OverMinta') {
                            $('#alert').html('<div class="text-warning"><i class="fa-solid fa-square-xmark"></i> FAILED (Qty yang diminta tidak cukup)</div>');
                        } else {
                            $('#alert').html('<div class="text-warning">Add Data Failed</div><br>');
                        }
                    }
                })
            }
        })
    })
</script>

<!-- select2 -->
<script>
    $(function() {
        $('.select2').select2({
            placeholder: "Select Accounting COA",
            require: true,
        })
    })
</script>