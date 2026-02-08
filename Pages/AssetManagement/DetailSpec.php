<?php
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

include('../../Connection/DbaConnection.php');
include('../../Library/inc.session.php');
include('../../Function/DateToIndo.php');
include('../../Function/TglMysql_Vuk.php');
include('../../Function/Enkripsi/function.php');
include('../../Function/DatePendek.php');


date_default_timezone_set('Asia/Jakarta');


//defayult
$NilaiValidasi = mysqli_real_escape_string($koneksi, trim($_POST['NilaiValidasi']));
$IdAsset = mysqli_real_escape_string($koneksi, trim($_POST['IdAsset']));



if ($NilaiValidasi == 1) {

    $q001 = mysqli_query($koneksi, "SELECT
                                        BrandName,
                                        Model,
                                        NoUnit,
                                        NoRangka,
                                        NoMesin,
                                        KetAssetSpec,
                                        NoPol,
                                        Nop
                                    FROM
                                        tr_asset_project_spec
                                    WHERE
                                        IdAssetProject = '$IdAsset'
                                    ");
    $data_q001 = mysqli_fetch_assoc($q001);
    $BrandName = $data_q001['BrandName'];
    $Model = $data_q001['Model'];

    $NoUnit = $data_q001['NoUnit'];
    $NoRangka = $data_q001['NoRangka'];
    $NoMesin = $data_q001['NoMesin'];
    $KetAssetSpec = $data_q001['KetAssetSpec'];

    $NoPol = $data_q001['NoPol'];
    $Nop = $data_q001['Nop'];

?>
    <div class="row">
        <div class="col-sm text-right">
            <table class="table table-sm table-hover no-border">
                <tbody>
                    <tr>
                        <td class="col-sm-9">Brand</td>
                        <td class="col-sm"><?php echo ucfirst(strtolower($BrandName)); ?></td>
                    </tr>
                    <tr>
                        <td class="col-sm-9">Model</td>
                        <td class="col-sm"><?php echo ucfirst(strtolower($Model)); ?></td>
                    </tr>
                    <tr>
                        <td class="col-sm-9">Unit No (VIN)</td>
                        <td class="col-sm"><?php echo strtoupper($NoUnit); ?></td>
                    </tr>
                    <tr>
                        <td class="col-sm-9">Chassis No</td>
                        <td class="col-sm"><?php echo strtoupper($NoRangka); ?></td>
                    </tr>
                    <tr>
                        <td class="col-sm-9">Engine No</td>
                        <td class="col-sm"><?php echo strtoupper($NoMesin); ?></td>
                    </tr>
                    <tr>
                        <td class="col-sm-9">Plate No</td>
                        <td class="col-sm"><?php echo strtoupper($NoPol); ?></td>
                    </tr>
                    <tr>
                        <td class="col-sm-9">Nomor Object Pajak</td>
                        <td class="col-sm"><?php echo strtoupper($Nop); ?></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
<?php
}
?>