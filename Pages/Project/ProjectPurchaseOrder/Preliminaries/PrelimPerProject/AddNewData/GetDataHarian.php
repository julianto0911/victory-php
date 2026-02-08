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
$MyIdJabatan  = $IdUserLevel;

//DETAIL BARANG

include('../../../../../../Connection/DbaConnection.php');
include('../../../../../../Library/inc.session.php');
include('../../../../../../Function/DateToIndo.php');
include('../../../../../../Function/TglMysql_Vuk.php');
include('../../../../../../Function/Enkripsi/function.php');
include('../../../../../../Function/DatePendek.php');


date_default_timezone_set('Asia/Jakarta');


$IdProject = mysqli_real_escape_string($koneksi, trim($_POST['IdProject_FromAddDetail']));
$IdPrelim1 = mysqli_real_escape_string($koneksi, trim($_POST['IdPrelim1_FromAddDetail']));
$IdPrelimTgl = mysqli_real_escape_string($koneksi, trim($_POST['IdPrelimTgl_FromAddDetail']));
$StatusPerTgl = mysqli_real_escape_string($koneksi, trim($_POST['StatusPerTgl_FromAddDetail']));

//echo 'IdProject = ' . $IdProject . '<br>';
//echo 'IdPrelim1 = ' . $IdPrelim1 . '<br>';
//echo 'StatusPerTgl = ' . $StatusPerTgl . '<br>';

if ($StatusPerTgl == 'a') {
?>
    <div class="row">
        <div class="col-sm">
            <?php
            include 'View_Saldo.php';
            ?>
        </div>
    </div>
<?php
}

//mengambil data dari tr_prelim_request_dt
$q1 = mysqli_query($koneksi, "SELECT
                                tr_prelim_request_dt.IdPrelimReqDt,
                                tr_prelim_request_dt.IdMsPrelim,
                                ms_project_prelim.NmMsPrelim,
                                tr_prelim_request_dt.NilaiDpp,
                                tr_prelim_request_dt.IdPpn,
                                tr_prelim_request_dt.IdPph,
                                tr_prelim_request_dt.NilaiPpn,
                                tr_prelim_request_dt.NilaiPph,
                                tr_prelim_request_dt.JumlahKeluar,
                                tr_prelim_request_dt.KetPrelimReq,
                                ms_project_prelim.KdCoaDetail AS KdCoaDetail_Debt,
                                ms_project_prelim.KdMsCoaProjectDt AS CoaBudgetRap,
                                ms_coa_project_dt.NmMsCoaProjectDt AS NmCoaBudgetRap
                            FROM
                                tr_prelim_request_dt,
                                ms_project_prelim,
                                ms_coa_project_dt
                            WHERE
                                tr_prelim_request_dt.IdPrelim1 = '" . $IdPrelim1 . "' AND
                                tr_prelim_request_dt.IdProject = '" . $IdProject . "' AND
                                tr_prelim_request_dt.StatusPrelimReq = 'a' AND
                                ms_project_prelim.IdMsPrelim = tr_prelim_request_dt.IdMsPrelim AND
                                ms_coa_project_dt.KdMsCoaProjectDt = ms_project_prelim.KdMsCoaProjectDt
                            ");
$ada_datadetail = mysqli_num_rows($q1);

if ($ada_datadetail <= 0) {
    echo 'There is no record for this section';
} else {
?>


    <table class="table table-sm table-hover" style="width: 100%;">
        <thead>
            <tr>
                <th>No</th>
                <th>Name</th>
                <th class="text-right">Dpp</th>
                <th class="text-right">Ppn</th>
                <th class="text-right">Pph</th>
                <th class="text-right">Amount</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            <?php
            $NoUrutDetail = 1;

            $Gt_Dpp = 0;
            $Gt_Ppn = 0;
            $Gt_Pph = 0;
            $Gt_All = 0;

            while ($data_q1 = mysqli_fetch_assoc($q1)) {
                $IdPrelimReqDt = $data_q1['IdPrelimReqDt'];
                $IdMsPrelim = $data_q1['IdMsPrelim'];
                $NmMsPrelim  = $data_q1['NmMsPrelim'];
                $NilaiDpp   = $data_q1['NilaiDpp'];
                $JumlahKeluar = $data_q1['JumlahKeluar'];
                $KetPrelimReq  = $data_q1['KetPrelimReq'];

                $KdCoaDetail_Debt  = $data_q1['KdCoaDetail_Debt'];
                $CoaBudgetRap = $data_q1['CoaBudgetRap'];
                $NmCoaBudgetRap = $data_q1['NmCoaBudgetRap'];

                //PPN
                $NilaiPpn = $data_q1['NilaiPpn'];
                $IdPpn   = $data_q1['IdPpn'];
                $qPpn = mysqli_query($koneksi, "SELECT
                                                    KetTax AS KetPpn,
                                                    NilaiTax AS PersenPpn
                                                FROM
                                                    ms_tax
                                                WHERE
                                                    ms_tax.IdTax = '" . $IdPpn . "'
                                                ");
                $data_qPpn = mysqli_fetch_array($qPpn);
                $KetPpn = $data_qPpn['KetPpn'];
                $PersenPpn = $data_qPpn['PersenPpn'];

                //PPH
                $NilaiPph = $data_q1['NilaiPph'];
                $IdPph   = $data_q1['IdPph'];
                $qPph = mysqli_query($koneksi, "SELECT
                                                    KetTax AS KetPph,
                                                    NilaiTax AS PersenPph
                                                FROM
                                                    ms_tax
                                                WHERE
                                                    ms_tax.IdTax = '" . $IdPph . "'
                                                ");
                $data_qPph = mysqli_fetch_array($qPph);
                $KetPph = $data_qPph['KetPph'];
                $PersenPph = $data_qPph['PersenPph'];

                //grandtotal
                $Gt_Dpp = $Gt_Dpp  + $NilaiDpp;
                $Gt_Ppn = $Gt_Ppn + $NilaiPpn;
                $Gt_Pph = $Gt_Pph + $NilaiPph;
                $Gt_All = $Gt_All + $JumlahKeluar;

            ?>
                <tr>
                    <td><?php echo $IdPrelimReqDt; ?></td>
                    <td>
                        <?php echo $NmMsPrelim; ?><br>
                        <quote class="text-muted"><?php echo $IdMsPrelim; ?></quote><br>
                        <quote class="text-muted"><i><?php echo $KetPrelimReq; ?></i></quote><br>
                        <quote class="text-muted"><i class="fa-solid fa-check text-success"></i> <?php echo $CoaBudgetRap . ' - ' . $NmCoaBudgetRap; ?> </quote>
                    </td>
                    <td class="text-right"><?php echo number_format($NilaiDpp, 2, ',', '.'); ?></td>
                    <td class="text-right">
                        <?php echo number_format($NilaiPpn, 2, ',', '.'); ?><br>
                        <quote class="text-muted"><?php echo $KetPpn; ?></quote>
                    </td>
                    <td class="text-right">
                        <?php echo number_format($NilaiPph, 2, ',', '.'); ?><br>
                        <quote class="text-muted"><?php echo $KetPph; ?></quote>
                    </td>
                    <td class="text-right"><?php echo number_format($JumlahKeluar, 2, ',', '.'); ?></td>
                    <td class="text-right">
                        <?php
                        if ($StatusPerTgl == 'a' and in_array('96_y', $ValidasiInput)) {
                        ?>
                            <a class="btn btn-danger btn-xs" id="DelDetail-<?php echo $IdPrelimReqDt; ?>"><i class="fa-regular fa-trash-can"></i></a>
                        <?php
                        }
                        ?>
                    </td>
                </tr>

                <?php
                //difinance
                if ($StatusPerTgl == 'd' or $StatusPerTgl == 'e') {
                    if ($KdCoaDetail_Debt == '') {
                        //ms_prelim belum termapping

                ?>
                        <tr>
                            <td><i class="fa-regular fa-circle-xmark text-danger"></i></td>
                            <td colspan="4" class="text-danger text-center bg-black">No Accounting account connected</td>
                            <td></td>
                        </tr>
                    <?php
                    } else {
                        //mengambil nama coa detail
                        $q7 = mysqli_query($koneksi, "SELECT
                                                        mscoa4_detail.NmCoaDetail AS NmCoaDetail_Debt
                                                    FROM
                                                        mscoa4_detail
                                                    WHERE
                                                        mscoa4_detail.KdCoaDetail = '" . $KdCoaDetail_Debt . "' AND
                                                        StatusCoaDetail = 'y'
                                                    ");
                        $data_q7 = mysqli_fetch_assoc($q7);
                        $NmCoaDetail_Debt = $data_q7['NmCoaDetail_Debt'];

                        //mengambil coa kas ms_kas
                        $q8 = mysqli_query($koneksi, "SELECT
                                                            ms_kas.KdCoaDetail AS KdCoaDetail_Credit,
                                                            mscoa4_detail.NmCoaDetail AS NmCoaDetail_Credit
                                                        FROM
                                                            ms_kas,
                                                            mscoa4_detail
                                                        WHERE
                                                            ms_kas.IdProject = '" . $IdProject . "' AND
                                                            ms_kas.StatusMsKas = 'y'  AND
                                                            ms_kas.KdCoaDetail = mscoa4_detail.KdCoaDetail 
                                                    ");

                        $data_q8 = mysqli_fetch_assoc($q8);
                        $KdCoaDetail_Credit = $data_q8['KdCoaDetail_Credit'];
                        $NmCoaDetail_Credit  = $data_q8['NmCoaDetail_Credit'];

                        if ($NilaiPpn > 0) {
                            $KdCoaPpnMasukan = '10010000';
                        }

                        if ($NilaiPph < 0) {
                            $KdCoaPph = '20004001';
                        }

                        $KasOut = $NilaiDpp + $NilaiPpn + $NilaiPph;

                    ?>
                        <tr>
                            <td><i class="fa-regular fa-circle-check text-success"></i></td>
                            <td class="bg-black">
                                <?php
                                echo $KdCoaDetail_Debt . ' - ' . $NmCoaDetail_Debt . '<br>';

                                if ($NilaiPpn > 0) {
                                    echo $KdCoaPpnMasukan . ' - Vat - Incoming <br>';
                                }
                                if ($NilaiPph < 0) {
                                    echo $KdCoaPph . ' - Wh Tax Payable <br>';
                                }

                                echo $KdCoaDetail_Credit . ' - ' . $NmCoaDetail_Credit;
                                ?>
                            </td>
                            <td class="text-right bg-black">
                                <span class="badge badge-success"> Dr </span>
                                <br>
                                <?php
                                if ($NilaiPpn > 0) {
                                    echo '<span class = "badge badge-success"> Dr </span><br>';
                                }
                                if ($NilaiPph < 0) {
                                    echo '<span class = "badge badge-success"> Cr </span><br>';
                                }
                                ?>
                                <span class="badge badge-danger"> Cr </span>
                            </td>

                            <td colspan="2" class="text-right bg-black">
                                <?php
                                echo number_format($NilaiDpp, 2, ',', '.') . '<br>';

                                if ($NilaiPpn > 0) {
                                    echo number_format($NilaiPpn, 2, ',', '.') . '<br>';
                                }
                                if ($NilaiPph < 0) {
                                    echo number_format(0 - $NilaiPph, 2, ',', '.') . '<br>';
                                }

                                echo number_format($KasOut, 2, ',', '.');
                                ?>
                            </td>
                            <td></td>
                        </tr>

                <?php
                    }
                }

                ?>

                <input type="number" id="IdPrelimReqDt_viewDetailData-<?php echo $IdPrelimReqDt; ?>" value="<?php echo $IdPrelimReqDt; ?>" readonly hidden>

                <!-- delete detail -->
                <script>
                    $(document).ready(function() {
                        $('#DelDetail-<?php echo $IdPrelimReqDt; ?>').click(function() {
                            var conf = confirm('are you sure want to delete this data?');
                            var IdPrelimReqDt_viewDetailData = $('#IdPrelimReqDt_viewDetailData-<?php echo $IdPrelimReqDt; ?>').val();
                            var IdPrelim1_viewDetailData = $('#IdPrelim1_viewDetailData').val();
                            var IdProject_viewDetailData = $('#IdProject_viewDetailData').val();
                            var IdPrelimTgl_viewDetailData = $('#IdPrelimTgl_viewDetailData').val();

                            if (conf) {
                                if (IdPrelimReqDt_viewDetailData == '') {
                                    $('#alert-<?php echo $IdPrelim1; ?>').html('<div class="text-danger">Data Biaya tidak boleh kosong</div><br>');
                                } else {
                                    $.ajax({
                                        type: 'post',
                                        url: 'Pages/Project/ProjectPurchaseOrder/Preliminaries/PrelimPerProject/AddNewData/SaveDeleteDetailData.php',
                                        data: {
                                            c_IdPrelimReqDt: IdPrelimReqDt_viewDetailData,
                                            c_IdPrelim1: IdPrelim1_viewDetailData,
                                            c_IdPrelimTgl: IdPrelimTgl_viewDetailData,
                                            c_IdProject: IdProject_viewDetailData,

                                        },
                                        success: function(data) {
                                            if (data == 'kosong') {
                                                $('#alert-<?php echo $IdPrelim1; ?>').html('<div class="text-danger"><i class="fa-solid fa-square-xmark"></i> FAILED (Empty Data !)</div><br>');
                                            } else if (data == 'true') {
                                                FetchRecord(<?php echo $IdPrelim1; ?>);
                                                $('#alert-<?php echo $IdPrelim1; ?>').html('<div class="text-success"><i class="fa-solid fa-square-check"></i> Data successfully saved</div><br>');
                                            } else if (data == 'StatusTr_prelim_1Berubah') {
                                                $('#alert-<?php echo $IdPrelim1; ?>').html('<div class="text-danger"><i class="fa-solid fa-square-xmark"></i> FAILED (Status Tanggal Berubah)</div><br>');
                                            } else if (data == 'StatusTr_prelim_Berubah') {
                                                $('#alert-<?php echo $IdPrelim1; ?>').html('<div class="text-danger"><i class="fa-solid fa-square-xmark"></i> FAILED (Status Foto Berubah)</div><br>');
                                            } else {
                                                $('#alert-<?php echo $IdPrelim1; ?>').html('<div class="text-danger">Add Data Failed</div><br>');
                                            }

                                            $("#BtnReset_AddDetail-<?php echo $IdPrelim1; ?>").click();
                                        }
                                    });
                                }
                            }
                        });
                    });
                </script>

            <?php
                $NoUrutDetail++;
            }
            ?>

            <input type="number" id="IdPrelim1_viewDetailData" value="<?php echo $IdPrelim1; ?>" readonly hidden>
            <input type="number" id="IdPrelimTgl_viewDetailData" value="<?php echo $IdPrelimTgl; ?>" readonly hidden>
            <input type="number" id="IdProject_viewDetailData" value="<?php echo $IdProject; ?>" readonly hidden>

        </tbody>
        <tfoot>
            <tr>
                <th colspan="2">GRAND TOTAL</th>
                <th class="text-right"><?php echo number_format($Gt_Dpp, 2, ',', '.'); ?></th>
                <th class="text-right"><?php echo number_format($Gt_Ppn, 2, ',', '.'); ?></th>
                <th class="text-right"><?php echo number_format($Gt_Pph, 2, ',', '.'); ?></th>
                <th class="text-right"><?php echo number_format($Gt_All, 2, ',', '.'); ?></th>
                <th></th>
            </tr>
        </tfoot>

    </table>

<?php
}
