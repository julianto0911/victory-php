<?php session_start(); ?>
<div id="Detail_SubmitReim_id">
    <?php
    //session_start();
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
    

    $NilaiValidasi = trim($_POST['NilaiValidasi']);

    if ($NilaiValidasi == 1) {
        $IdPrelimReqHd_Form = mysqli_real_escape_string($koneksi, trim($_POST['IdPrelimReqHd_Form']));
        $IdProjectDefault_Form = mysqli_real_escape_string($koneksi, trim($_POST['IdProjectDefault_Form']));
        $Tipe_Form = mysqli_real_escape_string($koneksi, trim($_POST['Tipe_Form']));
        $Keterangan_Form = mysqli_real_escape_string($koneksi, trim($_POST['Keterangan_Form']));

        //echo 'IdPrelimReqHd_FormDelReim = ' . $IdPrelimReqHd_FormDelReim . '<br>';
        //echo 'IdProjectDefault_FormDelReim = ' . $IdProjectDefault_FormDelReim . '<br>';
        //echo 'Tipe_FormDelReim = ' . $Tipe_FormDelReim . '<br>';

        //==== TOPUP
        if ($Tipe_Form == 1) {
            echo '<p><i class="fa-solid fa-circle-info"></i> <i>  Ini adalah transaksi permintaan top up petty cash</i></p>';
        } else if ($Tipe_Form == 2) {
            //dari reimbursement tr_prelim
            $No = 1;
            $q1 = mysqli_query($koneksi, "SELECT
                                                IdPrelimTgl,
                                                TglDoc,
                                                TotalRupiahPengajuan
                                            FROM
                                                tr_prelim
                                            WHERE
                                                IdProject = '" . $IdProjectDefault_Form . "' AND
                                                StatusTrPrelim in ('g','h') AND
                                                IdPrelimReqHd = '" . $IdPrelimReqHd_Form . "'
                                        ");


    ?>
            <table class="table table-hover table-sm">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>ID</th>
                        <th>Date</th>
                        <th class="text-right">Amount</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    while ($data_q1 = mysqli_fetch_assoc($q1)) {
                        $IdPrelimTgl = $data_q1['IdPrelimTgl'];
                        $TglDoc = $data_q1['TglDoc'];
                        $TotalRupiahPengajuan = $data_q1['TotalRupiahPengajuan'];
                    ?>
                        <tr>
                            <td><?php echo $No; ?></td>
                            <td><?php echo $IdPrelimTgl; ?></td>
                            <td><?php echo datetoindo($TglDoc); ?></td>
                            <td class="text-right"><?php echo number_format($TotalRupiahPengajuan, 0, ',', '.'); ?></td>
                        </tr>
                    <?php
                        $No++;
                    }
                    ?>
                </tbody>
            </table>


        <?php
        }
        ?>

        <input type="text" value="<?php echo $NilaiValidasi; ?>" id="NilaiValidasi_Form" hidden readonly>
    <?php
    }
    ?>
</div>