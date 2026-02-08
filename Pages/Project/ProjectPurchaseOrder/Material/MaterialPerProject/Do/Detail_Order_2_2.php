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

include('../../../../../../Connection/DbaConnection.php');
include('../../../../../../Library/inc.session.php');
include('../../../../../../Function/DateToIndo.php');
include('../../../../../../Function/TglMysql_Vuk.php');
include('../../../../../../Function/Enkripsi/function.php');
include('../../../../../../Function/DatePendek.php');

date_default_timezone_set('Asia/Jakarta');


$IdBarang = trim($_POST['IdBarang']);
$IdProjectDefaultForm_1 = trim($_POST['IdProjectDefaultForm_1']);

//echo 'IdProjectDefaultForm_1 = '.$IdProjectDefaultForm_1;



if ($IdBarang == 'null') {
    echo '<i class="fa-solid fa-triangle-exclamation text-warning"></i> <i class = "text-warning">Please choose Product first !</i>';
} else {
    //Apa proyek berjatah
    $q5 = mysqli_query($koneksi, "SELECT
                                            PakaiRap
                                        FROM
                                            tr_project_setting
                                        WHERE
                                            IdProject = '" . $IdProjectDefaultForm_1 . "'
                                        ");
    $data_q5 = mysqli_fetch_assoc($q5);
    $PakaiRap = $data_q5['PakaiRap'];

    //echo 'PakaiRap = '.$PakaiRap.'<br>';
    //coa connected
    $q6 = mysqli_query($koneksi, "SELECT
                                            ms_inventory_barang.KdMsCoaProjectDt,
                                            ms_coa_project_dt.NmMsCoaProjectDt
                                        FROM
                                            ms_inventory_barang,
                                            ms_coa_project_dt
                                        WHERE
                                            ms_inventory_barang.IdBarang = '" . $IdBarang . "' AND
                                            ms_inventory_barang.KdMsCoaProjectDt = ms_coa_project_dt.KdMsCoaProjectDt
                                        ");
    $data_q6 = mysqli_fetch_assoc($q6);
    $KdMsCoaProjectDt = $data_q6['KdMsCoaProjectDt'];
    $NmMsCoaProjectDt = $data_q6['NmMsCoaProjectDt'];






    if ($PakaiRap == 'y') {


        //mengambil budget rap
        $q7 = mysqli_query($koneksi, "SELECT
                                                    SUM(tr_project_rap_dt.SubtotalRapDetail) as TotalRap
                                                FROM
                                                    tr_project_rap_dt,
                                                    tr_project_rap_hd
                                                WHERE
                                                    tr_project_rap_hd.IdTrRapHd = tr_project_rap_dt.IdTrRapHd AND
                                                    tr_project_rap_hd.IdProject = '" . $IdProjectDefaultForm_1 . "' AND
                                                    tr_project_rap_hd.StatusTrRapHd = 'd' AND
                                                    tr_project_rap_dt.KdMsCoaProjectDt = '" . $KdMsCoaProjectDt . "'
                                                ");

        $data_q7 = mysqli_fetch_array($q7);
        $TotalRap_Dba = $data_q7['TotalRap'];

        if ($TotalRap_Dba == '') {
            $TotalRap = 0;
        } else {
            $TotalRap = $TotalRap_Dba;
        }


        $q8 = mysqli_query($koneksi, "SELECT
                                        SUM(tr_po_dt.Subtotal) AS BudgetTerpakai_MPO
                                    FROM
                                        tr_po_dt,
                                        ms_inventory_barang,
                                        tr_po_hd,
                                        tr_project_rap_hd
                                    WHERE
                                        tr_po_dt.IdBarang = ms_inventory_barang.IdBarang AND
                                        ms_inventory_barang.KdMsCoaProjectDt = '$KdMsCoaProjectDt' AND
                                        tr_po_hd.IdPoHd  = tr_po_dt.IdPoHd AND
                                        tr_po_hd.IdProject = '$IdProjectDefaultForm_1' AND
                                        tr_po_hd.KdMsCoaProjectHd = '2' AND
                                        tr_project_rap_hd.IdProject = tr_po_hd.IdProject AND
                                        tr_po_hd.StatusPoHd not in ('r','y')
                                ");
        $data_q8 = mysqli_fetch_assoc($q8);
        $BudgetTerpakai_MPOCek = $data_q8['BudgetTerpakai_MPO'];

        if ($BudgetTerpakai_MPOCek == '') {
            $BudgetTerpakai_MPO = 0;
        } else {
            $BudgetTerpakai_MPO = $BudgetTerpakai_MPOCek;
        }


        $q8_Dpo = mysqli_query($koneksi, "SELECT
                                            SUM(tr_dpo_3.SubtotalDpp) AS UsedBudget_Dpo
                                        FROM
                                            tr_dpo_3,
                                            ms_inventory_barang,
                                            tr_project_rap_hd
                                        WHERE
                                            tr_dpo_3.IdProject = '$IdProjectDefaultForm_1' AND
                                            tr_dpo_3.IdBarang = ms_inventory_barang.IdBarang AND
                                            ms_inventory_barang.KdMsCoaProjectDt = '$KdMsCoaProjectDt' AND
                                            tr_project_rap_hd.IdProject = tr_dpo_3.IdProject 
                                    ");

        $Data_Dpo = mysqli_fetch_array($q8_Dpo);
        $UsedBudget_Dpo = $Data_Dpo['UsedBudget_Dpo'];


        $q8_Mvb = mysqli_query($koneksi, "SELECT
                                            SUM(tr_manualbill_dt.NilaiDpp) AS UsedBudget_Mvb
                                        FROM
                                            tr_manualbill,
                                            tr_manualbill_dt
                                        WHERE
                                            tr_manualbill.IdProject = '$IdProjectDefaultForm_1' AND
                                            tr_manualbill.IdMvb  = tr_manualbill_dt.IdMvb  AND
                                            tr_manualbill_dt.KdMsCoaProjectDt = '" . $KdMsCoaProjectDt . "' 
                                    ");
        $Data_Mvb = mysqli_fetch_array($q8_Mvb);
        $UsedBudget_Mvb = $Data_Mvb['UsedBudget_Mvb'];


        //sisa budget
        $SisaBudget = $TotalRap - $BudgetTerpakai_MPO - $UsedBudget_Dpo - $UsedBudget_Mvb;

        if ($SisaBudget <= 0) {
            $SisaBudgetKata = '<quote class="text-danger"><i class="fa-solid fa-circle-xmark fa-beat"></i> Validation Failed</quote>';
        } else {
            $SisaBudgetKata = '<quote class="text-success"><i class="fa-solid fa-circle-check fa-beat"></i> Validation Passed</quote>';
            $Lanjut = 'oke';
        }


        //VIEW
?>
        <div class="row form-group">
            <div class="col-sm">
                <div class="card-body border border-warning">
                    <li class='ml-2'><i class="fa-solid fa-lock text-warning"></i> <?php echo $KdMsCoaProjectDt . ' - ' . $NmMsCoaProjectDt; ?></li>
                    <li class='ml-2'>Budget : Rp. <?php echo number_format($TotalRap, 0, ',', '.'); ?></li>
                    <li class='ml-2'>Available Budget : Rp. <?php echo number_format($SisaBudget, 0, ',', '.'); ?></li>
                    <li class='ml-2'><?php echo $SisaBudgetKata; ?></li>
                </div>
            </div>
        </div>



    <?php
    } else {
        echo '
            <div class="row form-group">
                <div class="col-sm">
                    <div class="card-body border border-warning">
                        <i class="fa-solid fa-lock text-warning"></i> &nbsp; &nbsp;' . $KdMsCoaProjectDt . ' - ' . $NmMsCoaProjectDt . '
                    </div>
                </div>
            </div>
        ';

        $Lanjut = 'oke';
    }


    if ($Lanjut == 'oke') {

        $q4 =  mysqli_query($koneksi, "SELECT
                                            SUM(Qty) AS Qoh
                                        FROM
                                            rpt_stockcard
                                        WHERE
                                            IdBarang = '" . $IdBarang . "' AND
                                            IdProject = '" . $IdProjectDefaultForm_1 . "'
                                        ");

        $data_q4 = mysqli_fetch_array($q4);
        $Qoh_Dba = $data_q4['Qoh'];

        //barang belunm ada di database
        if ($Qoh_Dba == '') {
            $Qoh = 0;
        } else {
            $Qoh = $Qoh_Dba;
        }

    ?>

        <div class="row">
            <div class="col-sm">
                <div class="form-group">
                    <label class='text-muted small'>Satuan</label>
                    <select class="form-control form-control-sm" id="IdMsItemSat" required style="pointer-events: none;">
                        <?php
                        $q2 = mysqli_query($koneksi, "SELECT 
                                                            ms_item_satuan.IdMsItemSat, 
                                                            ms_item_satuan.NmMsItemSat 
                                                        FROM 
                                                            ms_item_satuan,
                                                            ms_inventory_barang
                                                        WHERE 
                                                            ms_item_satuan.StatusIdMsItemSat = 'y' AND 
                                                            ms_inventory_barang.IdMsItemSat = ms_item_satuan.IdMsItemSat AND
                                                            ms_inventory_barang.IdBarang = '" . $IdBarang . "'                                                               
                                                        ");

                        while ($data_q2 = mysqli_fetch_array($q2)) {
                            $IdMsItemSat = $data_q2['IdMsItemSat'];
                            $NmMsItemSat = $data_q2['NmMsItemSat'];
                            echo "<option value=" . $IdMsItemSat . ">" . $NmMsItemSat . "</option>";
                        }
                        ?>
                    </select>
                </div>
            </div>
            <div class="col-sm">
                <div class="form-group">
                    <label class='small text-muted'>Qty On Hand</label>
                    <input type="text" class="form-control text-right bg-danger form-control-sm" id='Qoh' placeholder="Qty On Hand" spellcheck="false" value="<?php echo $Qoh; ?>" readonly>
                </div>
            </div>
            <div class="col-sm">
                <div class="form-group">
                    <label class='text-muted small'>Qty Order</label>
                    <input type="text" class="form-control text-right form-control-sm" id='QtyReq' placeholder="Qty Order" spellcheck="false">
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-sm">
                <div class="input-group mb-3">
                    <div class="input-group-prepend">
                        <span class="input-group-text"><i class="fa-solid fa-circle-info"></i></span>
                    </div>
                    <textarea class="form-control form-control-sm" rows="3" required id="KetReq" spellcheck="false" placeholder="Descriptions"></textarea>
                </div>
            </div>
        </div>

        <br>

        <div class="row">
            <div class="col-sm text-right">
                <button type="button" id="BtnClose_AddNewRequest" class="btn btn-secondary btn-xs col-3" data-dismiss="modal">Cancel</button>
                <button type="button" id="BtnSave_AddNewRequest" class="btn btn-info btn-xs col-4">Save Material</button>
            </div>
        </div>
    <?php
    } else {
    ?>
        <br>
        <div class="row">
            <div class="col-sm text-right">
                <button type="button" id="BtnClose_AddNewRequest" class="btn btn-secondary btn-xs col-3" data-dismiss="modal">Cancel</button>
            </div>
        </div>
<?php
    }
}

?>

<script src="Pages/Project/ProjectPurchaseOrder/Material/MaterialPerProject/Ajax_HoPoDet.js"></script>
<!-- remove arrow @ input text -->
<style>
    input::-webkit-outer-spin-button,
    input::-webkit-inner-spin-button {
        -webkit-appearance: none;
        margin: 0;
    }
</style>

<!-- Harga Volume number format -->
<script type="text/javascript">
    var rupiah = document.getElementById('QtyReq');
    rupiah.addEventListener('keyup', function(e) {
        // tambahkan 'Rp.' pada saat form di ketik
        // gunakan fungsi formatRupiah() untuk mengubah angka yang di ketik menjadi format angka
        rupiah.value = formatRupiah(this.value, 'Rp. ');
    });

    /* Fungsi formatRupiah */
    function formatRupiah(angka, prefix) {
        var number_string = angka.replace(/[^,\d]/g, '').toString(),
            split = number_string.split(','),
            sisa = split[0].length % 3,
            rupiah = split[0].substr(0, sisa),
            ribuan = split[0].substr(sisa).match(/\d{3}/gi);

        // tambahkan titik jika yang di input sudah menjadi angka ribuan
        if (ribuan) {
            separator = sisa ? '.' : '';
            rupiah += separator + ribuan.join('.');
        }

        rupiah = split[1] != undefined ? rupiah + ',' + split[1] : rupiah;
        return prefix == undefined ? rupiah : (rupiah ? '' + rupiah : '');
    }
</script>