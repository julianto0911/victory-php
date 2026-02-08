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
    

    $IdProject = mysqli_real_escape_string($koneksi, trim($_POST['IdProject']));

    echo "<option value=''> Choose Rap Document </option>";

    $query = "SELECT
                    IdTrRapHd,
                    KetTrRapHd
                FROM
                    tr_project_rap_hd
                WHERE
                    IdProject = ? AND
                    StatusTrRapHd = 'd'
                ";

    $dewan1 = $koneksi->prepare($query);
	$dewan1->bind_param("i", $IdProject);
	$dewan1->execute();
	$res1 = $dewan1->get_result();
	while ($row = $res1->fetch_assoc()) {
		echo "<option value='" . $row['IdTrRapHd'] . "'>" .$row['IdTrRapHd']." - ".$row['KetTrRapHd']."</option>";
	}

?>