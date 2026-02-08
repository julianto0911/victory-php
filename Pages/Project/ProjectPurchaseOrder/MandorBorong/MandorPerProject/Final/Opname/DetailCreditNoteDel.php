<?php session_start(); ?>
<div id='DetailCreditNoteDelDiv'>
    <?php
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

    include('../../../../../../../Connection/DbaConnection.php');
    include('../../../../../../../Library/inc.session.php');
    include('../../../../../../../Function/DateToIndo.php');
    include('../../../../../../../Function/TglMysql_Vuk.php');
    include('../../../../../../../Function/Enkripsi/function.php');


    date_default_timezone_set('Asia/Jakarta');
    

    $NilaiValidasi = trim($_POST['NilaiValidasi']);

    if ($NilaiValidasi == 1) {
        $IdSpkUpahHd_DefaultFormPostDetailPekerjaan = mysqli_real_escape_string($koneksi, trim($_POST['IdSpkUpahHd_DefaultFormPostDetailPekerjaan']));
        $IdOpnameUpahHd_FormPostDetailPekerjaan = mysqli_real_escape_string($koneksi, trim($_POST['IdOpnameUpahHd_FormPostDetailPekerjaan']));



        //echo 'IdSpkUpahHd_DefaultFormPostDetailPekerjaan = '.$IdSpkUpahHd_DefaultFormPostDetailPekerjaan.'<br>';
        //echo 'IdOpnameUpahHd_FormPostDetailPekerjaan = '.$IdOpnameUpahHd_FormPostDetailPekerjaan.'<br>';

    ?>
        <table class="table table-striped table-hover table-sm" style="width: 100%;">
            <thead>
                <tr>
                    <th>Description</th>
                    <th class="text-right">Full Amount</th>
                    <th class="text-right">Paid</th>
                    <th class="text-right">Balance</th>
                    <th class="text-right">Pay Now</th>
                </tr>
            </thead>
            <tbody>
                <?php
                //mengambil detail kasboon
                //mengambil data CN
                $q1 = mysqli_query($koneksi, "SELECT
                                                    SUM(TotalUpahCnDt) AS TotalKasbon
                                                FROM
                                                    tr_upah_cn_dt
                                                WHERE
                                                    IdSpkUpahHd = '$IdSpkUpahHd_DefaultFormPostDetailPekerjaan' AND
                                                    StatusUpahCnDt = 'b'
                                                ");

                $data_q1 = mysqli_fetch_assoc($q1);
                $TotalKasbon = $data_q1['TotalKasbon'];

                //mengambil data paid
                $q2 = mysqli_query($koneksi, "SELECT
                                                    SUM(JumlahBayar) AS TotalPaid
                                                FROM
                                                    tr_upah_cn_pay
                                                WHERE
                                                    IdSpkUpahHd = '" . $IdSpkUpahHd_DefaultFormPostDetailPekerjaan . "' AND
                                                    StatusUpahCnPay = 'b'
                                                ");
                $data_q2 = mysqli_fetch_assoc($q2);
                $TotalPaidCek = $data_q2['TotalPaid'];

                if ($TotalPaidCek == '') {
                    $TotalPaid = 0;
                } else {
                    $TotalPaid = $TotalPaidCek;
                }

                //mengambil cn pada tagihan ini
                $q3 = mysqli_query($koneksi, "SELECT
                                                    SUM(JumlahBayar) AS TotalPayNow
                                                FROM
                                                    tr_upah_cn_pay
                                                WHERE
                                                    IdSpkUpahHd = '$IdSpkUpahHd_DefaultFormPostDetailPekerjaan' AND
                                                    StatusUpahCnPay = 'a' AND
                                                    NoTransaksi = '$IdOpnameUpahHd_FormPostDetailPekerjaan'
                                                ");

                $data_q3 = mysqli_fetch_assoc($q3);
                $TotalPayNowCek = $data_q3['TotalPayNow'];

                if ($TotalPayNowCek == '') {
                    $TotalPayNow = 0;
                } else {
                    $TotalPayNow = $TotalPayNowCek;
                }

                $TotalBalance = $TotalKasbon - $TotalPaid - $TotalPayNow;


                ?>
                <tr>
                    <td>Kasbon</td>
                    <td class="text-right"><?php echo number_format($TotalKasbon, 0, ',', '.'); ?></td>
                    <td class="text-right"><?php echo number_format($TotalPaid, 0, ',', '.'); ?></td>
                    <td class="text-right"><?php echo number_format($TotalBalance, 0, ',', '.'); ?></td>
                    <td class="text-right"><?php echo number_format($TotalPayNow, 0, ',', '.'); ?></td>
                </tr>
            </tbody>
        </table>
        <input type="number" id="GrandTotalHutangMandor_FormPost" value="<?php echo $TotalPayNow; ?>" hidden>
    <?php
    }
    ?>
</div>