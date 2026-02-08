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
include('../../../../Function/CompressImage.php');


date_default_timezone_set('Asia/Jakarta');


//default
$IdPpn = mysqli_real_escape_string($koneksi, trim($_POST['IdPpn']));
$Gt_Dpp = mysqli_real_escape_string($koneksi, trim($_POST['Gt_Dpp']));



$qPpn = mysqli_query($koneksi, "SELECT
                                        KetTax AS KetPpn,
                                        NilaiTax AS PersenPpn,
                                        KoefDpp AS KoefDppPpn
                                    FROM
                                        ms_tax
                                    WHERE
                                        ms_tax.IdTax = '" . $IdPpn . "'
                                    ");
$data_qPpn = mysqli_fetch_array($qPpn);
$KetPpn = $data_qPpn['KetPpn'];
$PersenPpn = $data_qPpn['PersenPpn'];
$KoefDppPpn = $data_qPpn['KoefDppPpn'];

$NilaiPpn = round(($Gt_Dpp * $PersenPpn) / 100);

$DppNilaiLainCek =  ($Gt_Dpp * $KoefDppPpn);
$PersenPpnNew = filter_var($KetPpn, FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION) / 100;
$NilaiPpnNew = $DppNilaiLainCek * $PersenPpnNew;
$SelisihPpnNew = $NilaiPpn - $NilaiPpnNew;
$PembulatanDppLain = $SelisihPpnNew / $PersenPpnNew;
$DppNilaiLain = round($DppNilaiLainCek + $PembulatanDppLain);

$DppNilaiLain2 = round($Gt_Dpp * $KoefDppPpn);


/*
echo '<br>';
echo '$Gt_Dpp = '.$Gt_Dpp.'<br>';
echo '$DppNilaiLainCek = '.$DppNilaiLainCek.'<br>';
echo '$PersenPpnNew = '.$PersenPpnNew.'<br>';
echo '$NilaiPpnNew = '.$NilaiPpnNew.'<br>';
echo '$SelisihPpnNew = '.$SelisihPpnNew.'<br>';
echo '$PembulatanDppLain = '.$PembulatanDppLain.'<br>';
echo '$DppNilaiLain = '.$DppNilaiLain.'<br>';
echo '<br>';



echo 'IdPpn = ' . $IdPpn . '<br>';
echo 'Gt_Dpp = ' . $Gt_Dpp . '<br>';

echo '<br>';

echo 'KetPpn = ' . $KetPpn . '<br>';
echo 'PersenPpn = ' . $PersenPpn . '<br>';
echo 'KoefDppPpn = ' . $KoefDppPpn . '<br>';
*/
?>

<?php echo number_format($DppNilaiLain2, 2, ',', '.'); ?>

<input type="number" id="DppNilaiLain" value="<?php echo $DppNilaiLain2; ?>" name="DppNilaiLain" readonly hidden>

<!-- sembunyikan file cek foto -->
<script type="text/javascript">
    $(document).ready(function() {
        //menampilkan data saat load
        $("#DppLainDiv").hide();
    })
</script>