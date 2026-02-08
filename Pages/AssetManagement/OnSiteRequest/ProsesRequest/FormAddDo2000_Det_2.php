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

include('../../../../Connection/DbaConnection.php');
include('../../../../Library/inc.session.php');
include('../../../../Function/DateToIndo.php');
include('../../../../Function/TglMysql_Vuk.php');
include('../../../../Function/Enkripsi/function.php');
include('../../../../Function/DatePendek.php');

date_default_timezone_set('Asia/Jakarta');


$IdBarang = trim($_POST['IdBarang']);
$IdProjectDefaultForm_1 = trim($_POST['IdProjectDefaultForm_1']);

//echo 'IdProjectDefaultForm_1 = '.$IdProjectDefaultForm_1;



if ($IdBarang == 'null') {
    echo '<i class="fa-solid fa-triangle-exclamation text-warning"></i> <i class = "text-warning">Please choose Product first !</i>';
} else {
    $q4 =  mysqli_query($koneksi, "SELECT
                                        SUM(rpt_stockcard.Qty) AS Qoh,
                                        rpt_stockcard.IdProject AS IdProjectBarang,
                                        tr_project.NmProject AS NmProjectBarang
                                    FROM
                                        rpt_stockcard
                                        JOIN tr_project ON rpt_stockcard.IdProject = tr_project.IdProject
                                    WHERE
                                        rpt_stockcard.IdBarang = '" . $IdBarang . "' 
                                    GROUP BY
                                        rpt_stockcard.IdProject
                                    ");



    echo '
        <div class="form-group row">
            <label for="IdBarang_FormAddDo2000" class="col-sm col-form-label text-muted">Stock Available</label>
            <div class="col-sm-8">
                <table class="table table-sm table-hover">
                    <thead>
                        <tr>
                            <th>Location</th>
                            <th class="text-right">Qty On Hand</th>
                        </tr>
                    </thead>
                    <tbody>

        ';


    while ($data_q4 = mysqli_fetch_array($q4)) {
        $Qoh_Dba = $data_q4['Qoh'];
        $IdProjectBarang = $data_q4['IdProjectBarang'];
        $NmProjectBarang = $data_q4['NmProjectBarang'];

        //barang belunm ada di database
        if ($Qoh_Dba == '') {
            $Qoh = 0;
        } else {
            $Qoh = $Qoh_Dba;
        }

        if ($Qoh > 0) {

            echo '  
                        <tr>
                            <td>' . $IdProjectBarang . ' - ' . $NmProjectBarang . '</td>
                            <td class="text-right">' . number_format($Qoh_Dba, 2) . '</td>
                        </tr>
                ';
        }
    }

    echo '</tbody>';
    echo '</table>';
    echo '</div>';
    echo '</div>';



?>
    <div class="form-group row">
        <label for="QtyReq_FormAddDo2000" class="col-sm col-form-label text-muted">Qty DO</label>
        <div class="col-sm-8">
            <input type="number" class="form-control text-right form-control-sm" id='QtyReq_FormAddDo2000' placeholder="" spellcheck="false">
        </div>
    </div>

    <!-- remove arrow @ input text -->
    <style>
        input::-webkit-outer-spin-button,
        input::-webkit-inner-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }
    </style>

<?php
}
