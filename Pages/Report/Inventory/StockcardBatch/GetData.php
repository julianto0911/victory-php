<?php
ini_set('session.cookie_lifetime', 0);
session_start();
date_default_timezone_set('Asia/Jakarta');


// Ambil session user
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
$MyIdJabatan  = $IdUserLevel;

include('../../../../Connection/DbaConnection.php');
include('../../../../Library/inc.session.php');
include('../../../../Function/DateToIndo.php');
include('../../../../Function/TglMysql_Vuk.php');
include('../../../../Function/Enkripsi/function.php');
include('../../../../Function/DatePendek.php');
include('../../../../Function/DateTigaDigit.php');
include('../../../../Function/MixFuncAll.php');

// Ambil tanggal filter
$TglFilter = TglMysql_Vuk(mysqli_real_escape_string($koneksi, trim($_POST['c_TglFilter'])));
$IdProjectFilter = mysqli_real_escape_string($koneksi, trim($_POST['c_IdProjectFilter_Form']));
$IdBarang = mysqli_real_escape_string($koneksi, trim($_POST['c_IdBarang']));

if ($TglFilter != '--' && $IdProjectFilter && $IdBarang) {

    /*
    function fmtQty($qty) {
        if ($qty == 0 || $qty == null) return '-';
    
        $formatted = number_format($qty, 4);
        // Pisahkan bagian sebelum dan sesudah koma
        [$intPart, $decimalPart] = explode('.', $formatted);
    
        //return $intPart . '.<span style="font-size: 0.75em;">' . $decimalPart . '</span>';
        return $intPart . '.<span class="text-muted" style="font-size: 0.8em;">' . $decimalPart . '</span>';

    }
    */


    //=== Ambil semua IdOwner unik
    $q1 = mysqli_query($koneksi, "SELECT DISTINCT 
                                                rpt_stockcard.IdOwner,
                                                tr_project.NmProject AS NmOwner,
                                                rpt_stockcard.IdProject AS IdLocation
                                            FROM 
                                                rpt_stockcard
                                                JOIN tr_project ON rpt_stockcard.IdOwner = tr_project.IdProject
                                            WHERE
                                                rpt_stockcard.IdProject = '$IdProjectFilter' AND
                                                rpt_stockcard.IdBarang = '$IdBarang' AND
                                                rpt_stockcard.TglRecord <= '$TglFilter'
                                            ORDER BY
                                                rpt_stockcard.IdOwner
                                        ");

    $ada_q1 = mysqli_num_rows($q1);

    if ($ada_q1 == 0) {
        echo '<script>$("#loaderIcon-Broker").hide();</script>';
        echo 'No Data recorded';
    } else {

?>
        <nav class="w-100">
            <div class="col-sm">
                <nav class="w-100">
                    <div class="nav nav-tabs" id="product-tab" role="tablist">
                        <?php

                        //=== Loop hasil dan buat tab
                        $first = true;
                        while ($data_q1 = mysqli_fetch_assoc($q1)) {
                            $IdOwner = htmlspecialchars($data_q1['IdOwner']); // sanitasi output HTML
                            $NmOwner = htmlspecialchars($data_q1['NmOwner']);
                            $IdLocation = htmlspecialchars($data_q1['IdLocation']);

                            $active = $first ? 'active' : '';
                            $aria = $first ? 'true' : 'false';

                            if ($IdOwner == $IdLocation) {
                                $TandaDefault = '<i class="fa-solid fa-location-dot fa-beat text-success"></i>';
                            } else {
                                $TandaDefault = '';
                            }

                            echo "<a class='nav-item nav-link tab-yellow text-uppercase $active' 
                            id='tab_{$IdOwner}_id' 
                            data-toggle='tab' 
                            href='#tab_{$IdOwner}' 
                            role='tab' 
                            aria-controls='tab_{$IdOwner}_aria' 
                            aria-selected='{$aria}'>{$TandaDefault} {$IdOwner} - {$NmOwner}</a>";

                            $first = false; // hanya tab pertama yang aktif
                        }

                        ?>
                    </div>
                </nav>

                <div class="card">
                    <div class="tab-content p-3" id="nav-tabContent">
                        <?php
                        // Kembalikan pointer hasil query ke awal
                        mysqli_data_seek($q1, 0);

                        $first = true;
                        while ($data_q1 = mysqli_fetch_assoc($q1)) {
                            $IdOwner = htmlspecialchars($data_q1['IdOwner']);
                            $show = $first ? 'show active' : '';


                        ?>

                            <div class='tab-pane fade <?php echo $show; ?>' id='tab_<?php echo $IdOwner; ?>' role='tabpanel' aria-labelledby='tab_<?php echo $IdOwner; ?>_id'>
                                <?php include 'GetData_Detail.php'; ?>
                            </div>

                        <?php
                            $first = false;
                        }
                        ?>

                    </div>
                </div>
            </div>
        </nav>
<?php
    }
}
