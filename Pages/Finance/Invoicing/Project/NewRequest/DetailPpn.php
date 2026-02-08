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

    include('../../../../../Connection/DbaConnection.php');
    include('../../../../../Library/inc.session.php');
    include('../../../../../Function/DateToIndo.php');
    include('../../../../../Function/Enkripsi/function.php');
            
    date_default_timezone_set('Asia/Jakarta');
    

    $IdTax_Ppn_FormProses = mysqli_real_escape_string($koneksi, trim($_POST['IdTax_Ppn_FormProses']));

    echo "<option value=''>Pilih Tarif</option>";
    echo "<option value='0'>0%</option>";

    $query = "SELECT
                    NilaiTax AS NilaiTaxPph
                FROM
                    ms_tax
                WHERE
                    IdTax = ? AND
                    StatusTax = 'y'
                ";
                
    $dewan1 = $koneksi->prepare($query);
	$dewan1->bind_param("i", $IdTax_Ppn_FormProses);
	$dewan1->execute();
	$res1 = $dewan1->get_result();
	while ($row = $res1->fetch_assoc()) {
		echo "<option value='" . $row['NilaiTaxPph'] . "'>" . $row['NilaiTaxPph'] . " % </option>";
	}

?>
