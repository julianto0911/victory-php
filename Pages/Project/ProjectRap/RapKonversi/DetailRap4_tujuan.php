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

include('../../../../Connection/DbaConnection.php');
include('../../../../Library/inc.session.php');
include('../../../../Function/DateToIndo.php');
include('../../../../Function/Enkripsi/function.php');

date_default_timezone_set('Asia/Jakarta');


$IdTrRapHd_FormAdd4 = mysqli_real_escape_string($koneksi, trim($_POST['IdTrRapHd_FormAdd3']));
$IdProject_FormAdd4 = mysqli_real_escape_string($koneksi, trim($_POST['IdProject_FormAdd3']));
$KdMsCoaProjectDt_Tujuan_FormAdd4 = mysqli_real_escape_string($koneksi, trim($_POST['KdMsCoaProjectDt_Tujuan_FormAdd3']));
$KdMsCoaProjectHd_Tujuan_FormAdd4 = mysqli_real_escape_string($koneksi, trim($_POST['KdMsCoaProjectHd_Tujuan_FormAdd3']));

echo '<br>';

//USED BUDGET
//prelim 1
if ($KdMsCoaProjectHd_Tujuan_FormAdd4 == 1) {
    $q1_prelim = mysqli_query($koneksi, "SELECT
                                        SUM(tr_prelim_request_dt.JumlahKeluar) AS UsedBudget_Prelim
                                    FROM
                                        tr_prelim_request_dt,
                                        ms_project_prelim,
                                        tr_project_rap_hd
                                    WHERE
                                        tr_prelim_request_dt.KdMsCoaProjectHd = '$KdMsCoaProjectHd_Tujuan_FormAdd4' AND
                                        tr_prelim_request_dt.IdMsPrelim = ms_project_prelim.IdMsPrelim AND
                                        ms_project_prelim.KdMsCoaProjectDt = '$KdMsCoaProjectDt_Tujuan_FormAdd4' AND
                                        tr_prelim_request_dt.IdProject = '$IdProject_FormAdd4' AND
                                        tr_prelim_request_dt.IdProject = tr_project_rap_hd.IdProject AND
                                        tr_project_rap_hd.IdTrRapHd = '$IdTrRapHd_FormAdd4'
                                ");
    $Data_prelim = mysqli_fetch_array($q1_prelim);
    $UsedBudget_Prelim = $Data_prelim['UsedBudget_Prelim'];

    //Manual Bills
    $q1_Mvb = mysqli_query($koneksi, "SELECT
                                            SUM(tr_manualbill_dt.NilaiDpp) AS UsedBudget_Mvb
                                        FROM
                                            tr_manualbill,
                                            tr_manualbill_dt
                                        WHERE
                                            tr_manualbill.IdTrRapHd = '$IdTrRapHd_FormAdd4' AND
                                            tr_manualbill.IdProject = '$IdProject_FormAdd4' AND
                                            tr_manualbill.IdMvb  = tr_manualbill_dt.IdMvb  AND
                                            tr_manualbill_dt.KdMsCoaProjectDt = '" . $KdMsCoaProjectDt_Tujuan_FormAdd4 . "' 
                                    ");
    $Data_Mvb = mysqli_fetch_array($q1_Mvb);
    $UsedBudget_Mvb = $Data_Mvb['UsedBudget_Mvb'];

    $UsedBudgetCek_Tujuan = $UsedBudget_Prelim + $UsedBudget_Mvb;
}

//material 2
else if ($KdMsCoaProjectHd_Tujuan_FormAdd4 == 2) {
    //PO
    $q2_Po = mysqli_query($koneksi, "SELECT
                                        SUM(tr_po_dt.Subtotal) AS UsedBudget_Po
                                    FROM
                                        tr_po_dt,
                                        ms_inventory_barang,
                                        tr_po_hd,
                                        tr_project_rap_hd
                                    WHERE
                                        tr_po_dt.IdBarang = ms_inventory_barang.IdBarang AND
                                        ms_inventory_barang.KdMsCoaProjectDt = '$KdMsCoaProjectDt_Tujuan_FormAdd4' AND
                                        tr_po_hd.IdPoHd  = tr_po_dt.IdPoHd AND
                                        tr_po_hd.IdProject = '$IdProject_FormAdd4' AND
                                        tr_po_hd.KdMsCoaProjectHd = '$KdMsCoaProjectHd_Tujuan_FormAdd4' AND
                                        tr_project_rap_hd.IdProject = tr_po_hd.IdProject AND
                                        tr_project_rap_hd.IdTrRapHd = '$IdTrRapHd_FormAdd4' AND
                                        tr_po_hd.StatusPoHd not in ('r','y')
                                ");
    $Data_Po = mysqli_fetch_array($q2_Po);
    $UsedBudget_Po = $Data_Po['UsedBudget_Po'];

    //direct PO
    $q2_Dpo = mysqli_query($koneksi, "SELECT
                                            SUM(tr_dpo_3.SubtotalDpp) AS UsedBudget_Dpo
                                        FROM
                                            tr_dpo_3,
                                            ms_inventory_barang,
                                            tr_project_rap_hd
                                        WHERE
                                            tr_dpo_3.IdProject = '$IdProject_FormAdd4' AND
                                            tr_dpo_3.IdBarang = ms_inventory_barang.IdBarang AND
                                            ms_inventory_barang.KdMsCoaProjectDt = '$KdMsCoaProjectDt_Tujuan_FormAdd4' AND
                                            tr_project_rap_hd.IdProject = tr_dpo_3.IdProject AND
                                            tr_project_rap_hd.IdTrRapHd = '$IdTrRapHd_FormAdd4'
                                    ");

    $Data_Dpo = mysqli_fetch_array($q2_Dpo);
    $UsedBudget_Dpo = $Data_Dpo['UsedBudget_Dpo'];

    //manual bills
    $q2_Mvb = mysqli_query($koneksi, "SELECT
                                            SUM(tr_manualbill_dt.NilaiDpp) AS UsedBudget_Mvb
                                        FROM
                                            tr_manualbill,
                                            tr_manualbill_dt
                                        WHERE
                                            tr_manualbill.IdTrRapHd = '$IdTrRapHd_FormAdd4' AND
                                            tr_manualbill.IdProject = '$IdProject_FormAdd4' AND
                                            tr_manualbill.IdMvb  = tr_manualbill_dt.IdMvb  AND
                                            tr_manualbill_dt.KdMsCoaProjectDt = '" . $KdMsCoaProjectDt_Tujuan_FormAdd4 . "' 
                                    ");
    $Data_Mvb = mysqli_fetch_array($q2_Mvb);
    $UsedBudget_Mvb = $Data_Mvb['UsedBudget_Mvb'];


    //PO Cost
    $q2_Cost = mysqli_query($koneksi, "SELECT
                                            SUM(tr_po_cost_dt.JumlahKotor) AS UsedBudget_Cost
                                        FROM
                                            tr_po_cost_dt,
                                            tr_po_hd
                                        WHERE
                                            tr_po_hd.IdProject = '$IdProject_FormAdd4' AND
                                            tr_po_hd.IdPoHd  = tr_po_cost_dt.IdPoHd  AND
                                            tr_po_cost_dt.KdMsCoaProjectDt = '" . $KdMsCoaProjectDt_Tujuan_FormAdd4 . "' 
                                        ");

    $Data_Cost = mysqli_fetch_array($q2_Cost);
    $UsedBudget_Cost = $Data_Cost['UsedBudget_Cost'];

    $UsedBudgetCek_Tujuan = $UsedBudget_Po + $UsedBudget_Dpo + $UsedBudget_Mvb + $UsedBudget_Cost;

    //echo 'UsedBudget_Mvb = ' . $UsedBudget_Mvb . '<br>';
    //echo 'UsedBudget_Dpo = ' . $UsedBudget_Dpo . '<br>';
    //echo 'UsedBudgetCek = ' . $UsedBudgetCek_Tujuan . '<br>';
}

//subkon 3
else if ($KdMsCoaProjectHd_Tujuan_FormAdd4 == 3) {
    //subkon
    $q3_Subkon = mysqli_query($koneksi, "SELECT
                                                SUM(tr_spk_subkon_dt.AllTotalSubkonDt) AS UsedBudget_Subkon
                                            FROM
                                                tr_spk_subkon_dt,
                                                tr_spk_subkon_hd
                                            WHERE
                                                tr_spk_subkon_dt.KdMsCoaProjectDtSubkonDt = '$KdMsCoaProjectDt_Tujuan_FormAdd4' AND
                                                tr_spk_subkon_dt.IdSpkSubkonHd = tr_spk_subkon_hd.IdSpkSubkonHd AND
                                                tr_spk_subkon_hd.KdMsCoaProjectHd = '$KdMsCoaProjectHd_Tujuan_FormAdd4' AND
                                                tr_spk_subkon_hd.IdProject = '$IdProject_FormAdd4'  AND
                                                tr_spk_subkon_hd.IdTrRapHd = '$IdTrRapHd_FormAdd4'
                                        ");

    $Data_Subkon = mysqli_fetch_array($q3_Subkon);
    $UsedBudget_Subkon = $Data_Subkon['UsedBudget_Subkon'];

    //Manual Bills
    $q3_Mvb = mysqli_query($koneksi, "SELECT
                                            SUM(tr_manualbill_dt.NilaiDpp) AS UsedBudget_Mvb
                                        FROM
                                            tr_manualbill,
                                            tr_manualbill_dt
                                        WHERE
                                            tr_manualbill.IdTrRapHd = '$IdTrRapHd_FormAdd4' AND
                                            tr_manualbill.IdProject = '$IdProject_FormAdd4' AND
                                            tr_manualbill.IdMvb  = tr_manualbill_dt.IdMvb  AND
                                            tr_manualbill_dt.KdMsCoaProjectDt = '" . $KdMsCoaProjectDt_Tujuan_FormAdd4 . "' 
                                    ");
    $Data_Mvb = mysqli_fetch_array($q3_Mvb);
    $UsedBudget_Mvb = $Data_Mvb['UsedBudget_Mvb'];


    $UsedBudgetCek_Tujuan = $UsedBudget_Subkon + $UsedBudget_Mvb;
}

//Upah 4
else if ($KdMsCoaProjectHd_Tujuan_FormAdd4 == 4) {
    //MANDOR
    $q4_Mandor = mysqli_query($koneksi, "SELECT
                                        SUM(tr_spk_upah_dt.Subtotal) AS UsedBudget_Mandor
                                    FROM
                                        tr_spk_upah_dt,
                                        tr_spk_upah_hd
                                    WHERE
                                        tr_spk_upah_hd.IdSpkUpahHd = tr_spk_upah_dt.IdSpkUpahHd AND
                                        tr_spk_upah_dt.IdTrRapHd = '" . $IdTrRapHd_FormAdd4 . "'  AND
                                        tr_spk_upah_hd.IdProject = '" . $IdProject_FormAdd4 . "' AND
                                        tr_spk_upah_hd.KdMsCoaProjectHd = '" . $KdMsCoaProjectHd_Tujuan_FormAdd4 . "' AND
                                        tr_spk_upah_dt.KdMsCoaProjectDt = '" . $KdMsCoaProjectDt_Tujuan_FormAdd4 . "' AND
                                        tr_spk_upah_dt.StatusSpkUpahDt = 'b'
                                ");

    $data_Mandor = mysqli_fetch_array($q4_Mandor);
    $UsedBudget_Mandor = $data_Mandor['UsedBudget_Mandor'];

    //Manual Bills
    $q4_Mvb = mysqli_query($koneksi, "SELECT
                                            SUM(tr_manualbill_dt.NilaiDpp) AS UsedBudget_Mvb
                                        FROM
                                            tr_manualbill,
                                            tr_manualbill_dt
                                        WHERE
                                            tr_manualbill.IdTrRapHd = '$IdTrRapHd_FormAdd4' AND
                                            tr_manualbill.IdProject = '$IdProject_FormAdd4' AND
                                            tr_manualbill.IdMvb  = tr_manualbill_dt.IdMvb  AND
                                            tr_manualbill_dt.KdMsCoaProjectDt = '" . $KdMsCoaProjectDt_Tujuan_FormAdd4 . "' 
                                        ");

    $Data_Mvb = mysqli_fetch_array($q4_Mvb);
    $UsedBudget_Mvb = $Data_Mvb['UsedBudget_Mvb'];

    $UsedBudgetCek_Tujuan = $UsedBudget_Mandor + $UsedBudget_Mvb;
}

//ALat 5
else if ($KdMsCoaProjectHd_Tujuan_FormAdd4 == 5) {
    //beli
    $q1_beli = mysqli_query($koneksi, "SELECT
                                            SUM(tr_spk_alatbeli_dt.TotalDpp) AS UsedBudget_beli
                                        FROM
                                            tr_spk_alatbeli_dt,
                                            tr_spk_alatbeli_hd
                                        WHERE
                                            tr_spk_alatbeli_dt.IdSpkAlatbeliHd = tr_spk_alatbeli_hd.IdSpkAlatbeliHd AND
                                            tr_spk_alatbeli_hd.IdTrRapHd = '" . $IdTrRapHd_FormAdd4 . "' AND
                                            tr_spk_alatbeli_dt.KdMsCoaProjectDt = '" . $KdMsCoaProjectDt_Tujuan_FormAdd4 . "' AND
                                            tr_spk_alatbeli_hd.IdProject = '" . $IdProject_FormAdd4 . "' AND
                                            tr_spk_alatbeli_hd.KdMsCoaProjectHd = '" . $KdMsCoaProjectHd_Tujuan_FormAdd4 . "' AND
                                            tr_spk_alatbeli_dt.StatusAlatBeliDt != 'r'
                                    ");

    //sewa
    $q1_sewa = mysqli_query($koneksi, "SELECT
                                            SUM(tr_spk_finalsewaalat_dt.TotalDpp) AS UsedBudget_sewa
                                        FROM
                                            tr_spk_finalsewaalat_dt,
                                            tr_spk_finalsewaalat_hd
                                        WHERE
                                            tr_spk_finalsewaalat_dt.IdSpkSewaHd = tr_spk_finalsewaalat_hd.IdSpkSewaHd AND
                                            tr_spk_finalsewaalat_hd.IdTrRapHd = '" . $IdTrRapHd_FormAdd4 . "' AND
                                            tr_spk_finalsewaalat_dt.KdMsCoaProjectDt = '" . $KdMsCoaProjectDt_Tujuan_FormAdd4 . "' AND
                                            tr_spk_finalsewaalat_hd.IdProject = '" . $IdProject_FormAdd4 . "' AND
                                            tr_spk_finalsewaalat_dt.StatusSpkSewaDt != 'r'
                                    ");
    //maintain
    $q1_maintain = mysqli_query($koneksi, "SELECT
                                                SUM(tr_spk_maintainalat_dt.TotalDpp) AS UsedBudget_main
                                            FROM
                                                tr_spk_maintainalat_dt,
                                                tr_spk_maintainalat_hd
                                            WHERE
                                                tr_spk_maintainalat_dt.IdSpkMainAlatHd  = tr_spk_maintainalat_hd.IdSpkMainAlatHd  AND
                                                tr_spk_maintainalat_hd.IdTrRapHd = '" . $IdTrRapHd_FormAdd4 . "' AND
                                                tr_spk_maintainalat_dt.KdMsCoaProjectDt = '" . $KdMsCoaProjectDt_Tujuan_FormAdd4 . "' AND
                                                tr_spk_maintainalat_hd.IdProject = '" . $IdProject_FormAdd4 . "' AND
                                                tr_spk_maintainalat_dt.StatusMainAlatDt != 'r'
                                        ");

    //Cost
    $q1_Cost = mysqli_query($koneksi, "SELECT
                                            SUM(tr_alat_cost_dt.JumlahKotor) AS UsedBudget_Cost
                                        FROM
                                            tr_alat_cost_dt,
                                            tr_spk_maintainalat_hd
                                        WHERE
                                            tr_spk_maintainalat_hd.IdTrRapHd = '" . $IdTrRapHd_FormAdd4 . "' AND
                                            tr_spk_maintainalat_hd.IdProject = '" . $IdProject_FormAdd4 . "' AND
                                            tr_spk_maintainalat_hd.IdSpkMainAlatHd  = tr_alat_cost_dt.IdSpkAlatbeliHd  AND
                                            tr_alat_cost_dt.KdMsCoaProjectDt = '" . $KdMsCoaProjectDt_Tujuan_FormAdd4 . "'  AND
                                            tr_spk_maintainalat_hd.StatusSpkAlatMainHd != 'r'
                                    ");

    //Manual Bills
    $q1_Mvb = mysqli_query($koneksi, "SELECT
                                            SUM(tr_manualbill_dt.NilaiDpp) AS UsedBudget_Mvb
                                        FROM
                                            tr_manualbill,
                                            tr_manualbill_dt
                                        WHERE
                                            tr_manualbill.IdTrRapHd = '$IdTrRapHd_FormAdd4' AND
                                            tr_manualbill.IdProject = '$IdProject_FormAdd4' AND
                                            tr_manualbill.IdMvb  = tr_manualbill_dt.IdMvb  AND
                                            tr_manualbill_dt.KdMsCoaProjectDt = '" . $KdMsCoaProjectDt_Tujuan_FormAdd4 . "' 
                                    ");

    $data_q1_beli = mysqli_fetch_array($q1_beli);
    $UsedBudgetBeli_asal = $data_q1_beli['UsedBudget_beli'];

    $data_q1_Sewa = mysqli_fetch_array($q1_sewa);
    $UsedBudgetAsal_Tujuan = $data_q1_Sewa['UsedBudget_sewa']; //sewa

    $data_q1_maintain = mysqli_fetch_array($q1_maintain);
    $UsedBudgetMain_asal = $data_q1_maintain['UsedBudget_main'];

    $data_q1_Cost = mysqli_fetch_array($q1_Cost);
    $UsedBudgetCost_asal = $data_q1_Cost['UsedBudget_Cost'];

    $data_q1_Mvb = mysqli_fetch_array($q1_Mvb);
    $UsedBudgetMvb_asal = $data_q1_Mvb['UsedBudget_Mvb'];

    $UsedBudgetCek_Tujuan = $UsedBudgetBeli_asal + $UsedBudgetAsal_Tujuan + $UsedBudgetMain_asal + $UsedBudgetCost_asal + $UsedBudgetMvb_asal;
}

//payroll
else if ($KdMsCoaProjectHd_Tujuan_FormAdd4 == 6) {
    $q6_Mvb = mysqli_query($koneksi, "SELECT
                                            SUM(tr_manualbill_dt.NilaiDpp) AS UsedBudget_Mvb
                                        FROM
                                            tr_manualbill,
                                            tr_manualbill_dt
                                        WHERE
                                            tr_manualbill.IdTrRapHd = '$IdTrRapHd_FormAdd4' AND
                                            tr_manualbill.IdProject = '$IdProject_FormAdd4' AND
                                            tr_manualbill.IdMvb  = tr_manualbill_dt.IdMvb  AND
                                            tr_manualbill_dt.KdMsCoaProjectDt = '" . $KdMsCoaProjectDt_Tujuan_FormAdd4 . "' 
                                        ");

    $Data_Mvb = mysqli_fetch_array($q6_Mvb);
    $UsedBudget_Mvb = $Data_Mvb['UsedBudget_Mvb'];

    $UsedBudgetCek_Tujuan = $UsedBudget_Mvb;
}


//echo 'UsedBudgetCek_Tujuan = '.$UsedBudgetCek_Tujuan_Tujuan;

if ($UsedBudgetCek_Tujuan == '') {
    $UsedBudget_Tujuan = 0;
} else {
    $UsedBudget_Tujuan = $UsedBudgetCek_Tujuan;
}

//echo 'UsedBudget_Tujuan = '.$UsedBudget_Tujuan;

$no = 1;
$TotalBudget = 0;
$q5 = mysqli_query($koneksi, "SELECT
                                    IdTrRapDt,
                                    KdMsCoaProjectDt,
                                    NmRapDetail,
                                    SubtotalRapDetail
                                FROM
                                    tr_project_rap_dt
                                WHERE
                                    IdTrRapHd = '" . $IdTrRapHd_FormAdd4 . "' AND
                                    KdMsCoaProjectDt = '" . $KdMsCoaProjectDt_Tujuan_FormAdd4 . "'  
                                ");
$ada_q5 = mysqli_num_rows($q5);

if ($ada_q5 == 0) {
    $TotalBudget = 0;

?>
    <div class="row">
        <div class="col-sm">
            <quote class="text-xl text-bold">Konversi Masuk</quote>
        </div>
        <div class="col-sm">
            <input type="text" class="form-control col-9 float-right text-right is-valid border-success" placeholder="Jumlah keluar" id="NilaiKonversi_Tujuan">
        </div>
    </div>

<?php
} else {

?>
    <div class="row">
        <div class="col-sm">
            <table class="table table-hover table-sm" style="width: 100%;">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>COA</th>
                        <th>Name</th>
                        <th class="text-right">Budget</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    //mengambuil detail rap

                    while ($data_q5 = mysqli_fetch_array($q5)) {
                        $IdTrRapDt = $data_q5['IdTrRapDt'];
                        $KdMsCoaProjectDt = $data_q5['KdMsCoaProjectDt'];
                        $NmRapDetail = $data_q5['NmRapDetail'];
                        $SubtotalRapDetail = $data_q5['SubtotalRapDetail'];

                        $TotalBudget = $SubtotalRapDetail + $TotalBudget;


                    ?>
                        <tr>
                            <td><?php echo $IdTrRapDt; ?></td>
                            <td><?php echo $KdMsCoaProjectDt; ?></td>
                            <td><?php echo $NmRapDetail; ?></td>
                            <td class="text-right"><?php echo number_format($SubtotalRapDetail, 0, ',', '.'); ?></td>
                        </tr>
                    <?php
                        $no++;
                    }
                    ?>
                </tbody>
                <tfoot>
                    <tr>
                        <th colspan="3">
                            Total Budget<br>
                            Used Budget<br>
                            Available<br><br>
                            <p class="text-xl">Konversi Masuk</p>
                        </th>
                        <th class="text-right">
                            <?php echo number_format($TotalBudget, 0, ',', '.'); ?><br>
                            <?php echo number_format($UsedBudget_Tujuan, 0, ',', '.'); ?><br>
                            <?php echo number_format($TotalBudget - $UsedBudget_Tujuan, 0, ',', '.'); ?><br><br>
                            <input type="text" value="<?php echo number_format($TotalBudget - $UsedBudget_Tujuan, 0, ',', '.'); ?>" id="Available_Tujuan" hidden>
                            <input type="text" class="form-control col-9 float-right text-right is-valid border-success" placeholder="Max Rp. <?php echo number_format($TotalBudget - $UsedBudget_Tujuan, 0, ',', '.'); ?>" id="NilaiKonversi_Tujuan">
                        </th>
                    </tr>
                </tfoot>
            </table>

        </div>
    </div>
<?php
}
?>

<!-- format number -->
<script type="text/javascript">
    var rupiah1 = document.getElementById('NilaiKonversi_Tujuan');
    rupiah1.addEventListener('keyup', function(e) {
        // tambahkan 'Rp.' pada saat form di ketik
        // gunakan fungsi formatRupiah() untuk mengubah angka yang di ketik menjadi format angka
        rupiah1.value = formatRupiah(this.value, '');
    });

    /* Fungsi formatRupiah */
    function formatRupiah(angka, prefix) {
        var number_string = angka.replace(/[^,\d]/g, '').toString(),
            split = number_string.split(','),
            sisa = split[0].length % 3,
            rupiah1 = split[0].substr(0, sisa),
            ribuan = split[0].substr(sisa).match(/\d{3}/gi);

        // tambahkan titik jika yang di input sudah menjadi angka ribuan
        if (ribuan) {
            separator = sisa ? '.' : '';
            rupiah1 += separator + ribuan.join('.');
        }

        rupiah1 = split[1] != undefined ? rupiah1 + ',' + split[1] : rupiah1;
        return prefix == undefined ? rupiah1 : (rupiah1 ? '' + rupiah1 : '');
    }
</script>