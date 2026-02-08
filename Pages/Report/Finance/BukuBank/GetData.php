<?php
ini_set('session.cookie_lifetime', 0);
session_start();

date_default_timezone_set('Asia/Jakarta');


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

include('../../../../Connection/DbaConnection.php');
include('../../../../Library/inc.session.php');
include('../../../../Function/DateToIndo.php');
include('../../../../Function/TglMysql_Vuk.php');
include('../../../../Function/Enkripsi/function.php');
include('../../../../Function/DatePendek.php');
include('../../../../Function/MinusKurung.php');

$TglAwalFilter = TglMysql_Vuk(mysqli_real_escape_string($koneksi, trim($_POST['c_TglAwalFilter'])));
$TglAkhirFilter = TglMysql_Vuk(mysqli_real_escape_string($koneksi, trim($_POST['c_TglAkhirFilter'])));

$MixBankFilter = (mysqli_real_escape_string($koneksi, trim($_POST['c_MixBankFilter_FormAdd'])));
$Pecah100 = explode(",", $MixBankFilter);
$IdMsBank = $Pecah100[0];
$KetMsBank = $Pecah100[1];
$NoRekening = $Pecah100[2];
$KdCoaDetail = $Pecah100[3];



if ($MixBankFilter != '' and $TglAwalFilter != '--' and $TglAkhirFilter != '--') {


?>
    <div id="ResultId">
        <div class="card">
            <div class="card-body">
                <table class="table table-sm table-hover" style="width: 100%;" id="TableGlId">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Description</th>
                            <th></th>
                            <th></th>
                            <th></th>
                            <th></th>
                            <th class="text-right">Debit</th>
                            <th class="text-right">Credit</th>
                            <th class="text-right">Saldo</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php
                        //===> MENGAMBIL SALDO AWAL DEBET
                        $q3 = mysqli_query($koneksi, "SELECT
                                                        SUM(tr_gl_dt.NilaiDt) AS SA_Debit
                                                        FROM
                                                        tr_gl_hd,
                                                        tr_gl_dt,
                                                        mscoa4_detail
                                                        WHERE
                                                        tr_gl_hd.TglGlHd < '$TglAwalFilter' AND
                                                            tr_gl_hd.IdGLHd=tr_gl_dt.IdGlHd AND
                                                            tr_gl_dt.KdCoaDetail='$KdCoaDetail' AND
                                                            mscoa4_detail.KdCoaDetail=tr_gl_dt.KdCoaDetail AND
                                                            tr_gl_dt.Posisi='D' 
                                                    ");

                        $data_q3 = mysqli_fetch_assoc($q3);
                        $SA_Debit_Cek = $data_q3['SA_Debit'];

                        if ($SA_Debit_Cek == '') {
                            $SA_Debit = 0;
                        } else {
                            $SA_Debit =  $SA_Debit_Cek;
                        }

                        //===> MENGAMBIL SALDO AWAL CREDIT
                        $q4 = mysqli_query($koneksi, " SELECT
                                                            SUM(tr_gl_dt.NilaiDt) AS SA_Credit
                                                            FROM
                                                            tr_gl_hd,
                                                            tr_gl_dt,
                                                            mscoa4_detail
                                                            WHERE
                                                            tr_gl_hd.TglGlHd < '$TglAwalFilter' AND
                                                            tr_gl_hd.IdGLHd=tr_gl_dt.IdGlHd AND
                                                            tr_gl_dt.KdCoaDetail='$KdCoaDetail' AND
                                                            mscoa4_detail.KdCoaDetail=tr_gl_dt.KdCoaDetail AND
                                                            tr_gl_dt.Posisi='C'
                                                        ");
                        $data_q4 = mysqli_fetch_assoc($q4);
                        $SA_Credit_Cek = $data_q4['SA_Credit'];

                        if ($SA_Credit_Cek == '') {
                            $SA_Credit = 0;
                        } else {
                            $SA_Credit =  $SA_Credit_Cek;
                        }

                        $TotalSaldoAwalCek = $SA_Debit - $SA_Credit; //nilai sebenearnya

                        if ($TotalSaldoAwalCek >= 0) {
                            $TotalSaldoAwalCekPositive = $TotalSaldoAwalCek;
                            $GtSa_d = $TotalSaldoAwalCekPositive;
                            $GtSa_c = 0;
                        } else {
                            $TotalSaldoAwalCekPositive = 0 - $TotalSaldoAwalCek;
                            $GtSa_d = 0;
                            $GtSa_c = $TotalSaldoAwalCekPositive;
                        }


                        ?>
                        <tr>
                            <td><?php echo DateToIndo($TglAwalFilter); ?></td>
                            <td>Opening Balance</td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td class="text-right">
                                <?php
                                if ($TotalSaldoAwalCek >= 0) {
                                    echo $TotalSaldoAwalCekPositive;
                                } else {
                                    echo '-';
                                }
                                ?>
                            </td>
                            <td class="text-right">
                                <?php
                                if ($TotalSaldoAwalCek < 0) {
                                    echo $TotalSaldoAwalCekPositive;
                                } else {
                                    echo '-';
                                }
                                ?>
                            </td>
                            <td class="text-right"></td>
                        </tr>



                        <?php
                        //========> MENGAMBOL DETAIL TRANSAIKSI




                        ?>
                        <tr>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                        </tr>

                    </tbody>
                </table>
            </div>
        </div>
    </div>












<?php
    echo 'TglAwalFilter = ' . $TglAwalFilter . '<br>';
    echo 'TglAkhirFilter = ' . $TglAkhirFilter . '<br>';
    echo 'MixBankFilter = ' . $MixBankFilter . '<br>';

    echo 'SA_Debit = ' . $SA_Debit . '<br>';
    echo 'SA_Credit = ' . $SA_Credit . '<br>';
    echo 'TotalSaldoAwalCekPositive = ' . $TotalSaldoAwalCekPositive . '<br>';
}
