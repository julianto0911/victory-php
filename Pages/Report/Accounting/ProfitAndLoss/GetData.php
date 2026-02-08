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


$TglAkhirFilterCek = (mysqli_real_escape_string($koneksi, trim($_POST['c_TglAkhirFilter'])));
$Pecah2 = explode("-", $TglAkhirFilterCek);
$TglAkhirFilter = $Pecah2[1] . '-' . $Pecah2[0];

$TglAkhir = date('Y-m-t', strtotime("$TglAkhirFilter-01"));

$IdProjectFilterCek = mysqli_real_escape_string($koneksi, trim($_POST['c_IdProjectFilter']));

$Pecah100 = explode(",",$IdProjectFilterCek);
$IdProjectFilter = $Pecah100[0];
$NmProjectFilter = $Pecah100[1];


if ($TglAkhirFilterCek != '' and $IdProjectFilter != '') {
    //echo 'TglAkhirFilterCek = ' . $TglAkhirFilterCek . '<br>';
    //echo 'IdProjectFilter = ' . $IdProjectFilter . '<br>';
    //echo 'NmProjectFilter = ' . $NmProjectFilter . '<br>';

?>

    <script>
        $("#loaderIcon-Broker").show();
    </script>

    <div id="ResultId">
        <div class="card">
            <div class="card-body">
                <table class="table table-sm table-hover" style="width: 100%;" id="PLTableid">
                    <thead>
                        <tr>
                            <th class="col-sm-6">PROFIT & LOSS STATEMENT Per <?php echo datetoindo($TglAkhir); ?> For <?php echo $NmProjectFilter; ?></th>
                            <th class="col-sm-2"></th>
                            <th class="col-sm-2"></th>
                            <th class="col-sm-2"></th>
                        </tr>
                    </thead>

                    <tbody>
                        <!------------------- REVENUE ------------------>
                        <?php
                        $q10 = mysqli_query($koneksi, "SELECT
                                                                KdCoa2Group AS KdCoa2Group_Rev,
                                                                NmCoa2Group AS NmCoa2Group_Rev
                                                            FROM
                                                                mscoa2_group
                                                            WHERE
                                                                mscoa2_group.KdCoa1Group = '4'
                                                        ");
                        while ($data_q10 = mysqli_fetch_assoc($q10)) {
                            $KdCoa2Group_Rev = $data_q10['KdCoa2Group_Rev'];
                            $NmCoa2Group_Rev = $data_q10['NmCoa2Group_Rev'];

                            echo '<tr>';
                            echo '<td>' . $KdCoa2Group_Rev . ' - ' . strtoupper($NmCoa2Group_Rev) . '</td>';
                            echo '<td></td>';
                            echo '<td></td>';
                            echo '<td></td>';
                            echo '</tr>';

                            $Gt_Rev = 0;
                            $q11 = mysqli_query($koneksi, "SELECT
                                                                    KdCoaDetail AS KdCoaDetail_Rev,
                                                                    NmCoaDetail AS NmCoaDetail_Rev
                                                                    FROM
                                                                    mscoa4_detail
                                                                    where
                                                                    mscoa4_detail.StatusCoaDetail = 'y' AND
                                                                    KdCoa2Group = '$KdCoa2Group_Rev'
                                                                ");

                            while ($data_q11 = mysqli_fetch_assoc($q11)) {
                                $KdCoaDetail_Rev = $data_q11['KdCoaDetail_Rev'];
                                $NmCoaDetail_Rev = $data_q11['NmCoaDetail_Rev'];

                                //mengambil nilai
                                $q12 = mysqli_query($koneksi, "SELECT
                                                                        SUM(tr_gl_dt.NilaiDt) AS Nilai_Rev
                                                                        FROM
                                                                        tr_gl_dt,
                                                                        tr_gl_hd
                                                                        WHERE
                                                                        tr_gl_hd.IdGlHd = tr_gl_dt.IdGlHd AND
                                                                        tr_gl_dt.IdProject like '$IdProjectFilter' AND
                                                                        tr_gl_hd.TglGlHd <= '$TglAkhir' AND
                                                                        tr_gl_dt.KdCoaDetail='$KdCoaDetail_Rev' ");
                                $data_q12 = mysqli_fetch_assoc($q12);
                                $Nilai_Rev = $data_q12['Nilai_Rev'];

                                $Gt_Rev = $Gt_Rev + $Nilai_Rev;

                                echo '<tr>';
                                echo '<td> &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; '  . $KdCoaDetail_Rev . '-' . $NmCoaDetail_Rev . '</td>';
                                echo '<td class=" text-right">' . number_format($Nilai_Rev, 2, ',', '.') . '</td>';
                                echo '<td></td>';
                                echo '<td></td>';
                                echo '</tr>';
                            }

                            echo '<tr>';
                            echo '<td> &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;  Total ' . $NmCoa2Group_Rev . '</td>';
                            echo '<td></td>';
                            echo '<td class="text-right">' . number_format($Gt_Rev, 2, ',', '.') . '</td>';
                            echo ' <td></td>';
                            echo '</tr>';
                        }
                        ?>


                        <!------------------- COGS ------------------>
                        <?php
                        $q20 = mysqli_query($koneksi, "SELECT
                                                                KdCoa2Group AS KdCoa2Group_Cogs,
                                                                NmCoa2Group AS NmCoa2Group_Cogs
                                                            FROM
                                                                mscoa2_group
                                                            WHERE
                                                                mscoa2_group.KdCoa1Group = '5'
                                                        ");
                        while ($data_q20 = mysqli_fetch_assoc($q20)) {
                            $KdCoa2Group_Cogs = $data_q20['KdCoa2Group_Cogs'];
                            $NmCoa2Group_Cogs = $data_q20['NmCoa2Group_Cogs'];

                            echo '<tr>';
                            echo '<td>' . $KdCoa2Group_Cogs . ' - ' . strtoupper($NmCoa2Group_Cogs) . '</td>';
                            echo '<td></td>';
                            echo '<td></td>';
                            echo '<td></td>';
                            echo '</tr>';

                            $Gt_Cogs = 0;
                            $q21 = mysqli_query($koneksi, "SELECT
                                                                    KdCoaDetail AS KdCoaDetail_Cogs,
                                                                    NmCoaDetail AS NmCoaDetail_Cogs
                                                                    FROM
                                                                    mscoa4_detail
                                                                    where
                                                                    mscoa4_detail.StatusCoaDetail = 'y' AND
                                                                    KdCoa2Group = '$KdCoa2Group_Cogs'
                                                                ");

                            while ($data_q21 = mysqli_fetch_assoc($q21)) {
                                $KdCoaDetail_Cogs = $data_q21['KdCoaDetail_Cogs'];
                                $NmCoaDetail_Cogs = $data_q21['NmCoaDetail_Cogs'];

                                //mengambil nilai
                                $q22 = mysqli_query($koneksi, "SELECT
                                                                        SUM(tr_gl_dt.NilaiDt) AS Nilai_Cogs
                                                                        FROM
                                                                        tr_gl_dt,
                                                                        tr_gl_hd
                                                                        WHERE
                                                                        tr_gl_hd.IdGlHd = tr_gl_dt.IdGlHd AND
                                                                        tr_gl_dt.IdProject like '$IdProjectFilter' AND
                                                                        tr_gl_hd.TglGlHd <= '$TglAkhir' AND
                                                                        tr_gl_dt.KdCoaDetail='$KdCoaDetail_Cogs' ");
                                $data_q22 = mysqli_fetch_assoc($q22);
                                $Nilai_Cogs = $data_q22['Nilai_Cogs'];

                                $Gt_Cogs = $Gt_Cogs + $Nilai_Cogs;

                                echo '<tr>';
                                echo '<td> &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; '  . $KdCoaDetail_Cogs . '-' . $NmCoaDetail_Cogs . '</td>';
                                echo '<td class=" text-right">' . number_format($Nilai_Cogs, 2, ',', '.') . '</td>';
                                echo '<td></td>';
                                echo '<td></td>';
                                echo '</tr>';
                            }

                            echo '<tr>';
                            echo '<td> &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;  Total ' . $NmCoaDetail_Cogs . '</td>';
                            echo '<td></td>';
                            echo '<td class="text-right">' . number_format($Gt_Cogs, 2, ',', '.') . '</td>';
                            echo ' <td></td>';
                            echo '</tr>';
                        }
                        ?>


                        <!------------------- GROSS PROFIT ------------------>
                        <?php
                        $TotalGrossProfit = $Gt_Rev - $Gt_Cogs;

                        if ($TotalGrossProfit < 0) {
                            $ProfitLossKata = 'TOTAL GROSS LOSS';
                        } else {
                            $ProfitLossKata = 'TOTAL GROSS PROFIT';
                        }
                        ?>

                        <tr>
                            <td><?php echo $ProfitLossKata; ?></td>
                            <td></td>
                            <td></td>
                            <td class="text-right"><?php echo MinusKurung($TotalGrossProfit); ?></td>
                        </tr>

                        <tr>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                        </tr>
                        
                        
                        <!------------------- BEBAN USAHA  ------------------>
                        <?php
                        $Gt_Beban_All = 0;
                        $q30 = mysqli_query($koneksi, "SELECT
                                                                KdCoa2Group AS KdCoa2Group_Beban,
                                                                NmCoa2Group AS NmCoa2Group_Beban
                                                            FROM
                                                                mscoa2_group
                                                            WHERE
                                                                mscoa2_group.KdCoa1Group = '6'
                                                        ");
                        while ($data_q30 = mysqli_fetch_assoc($q30)) {
                            $KdCoa2Group_Beban = $data_q30['KdCoa2Group_Beban'];
                            $NmCoa2Group_Beban = $data_q30['NmCoa2Group_Beban'];
                            
                            //echo '$KdCoa2Group_Beban = '.$KdCoa2Group_Beban.'<br>';

                            echo '<tr>';
                            echo '<td>' . $KdCoa2Group_Beban . ' - ' . strtoupper($NmCoa2Group_Beban) . '</td>';
                            echo '<td></td>';
                            echo '<td></td>';
                            echo '<td></td>';
                            echo '</tr>';

                            $Gt_Beban_Satuan = 0;
                            $q31 = mysqli_query($koneksi, "SELECT
                                                                    KdCoaDetail AS KdCoaDetail_Beban,
                                                                    NmCoaDetail AS NmCoaDetail_Beban
                                                                    FROM
                                                                    mscoa4_detail
                                                                    where
                                                                    mscoa4_detail.StatusCoaDetail = 'y' AND
                                                                    KdCoa2Group = '$KdCoa2Group_Beban'
                                                                ");

                            while ($data_q31 = mysqli_fetch_assoc($q31)) {
                                $KdCoaDetail_Beban = $data_q31['KdCoaDetail_Beban'];
                                $NmCoaDetail_Beban = $data_q31['NmCoaDetail_Beban'];

                                //mengambil nilai
                                $q32 = mysqli_query($koneksi, "SELECT
                                                                            SUM(tr_gl_dt.NilaiDt) AS Nilai_Beban
                                                                            FROM
                                                                            tr_gl_dt,
                                                                            tr_gl_hd
                                                                            WHERE
                                                                            tr_gl_hd.IdGlHd = tr_gl_dt.IdGlHd AND
                                                                            tr_gl_dt.IdProject like '$IdProjectFilter' AND
                                                                            tr_gl_hd.TglGlHd <= '$TglAkhir' AND
                                                                            tr_gl_dt.KdCoaDetail='$KdCoaDetail_Beban' ");
                                $data_q32 = mysqli_fetch_assoc($q32);
                                $Nilai_Beban = $data_q32['Nilai_Beban'];

                                $Gt_Beban_Satuan = $Gt_Beban_Satuan + $Nilai_Beban;

                                echo '<tr>';
                                echo '<td> &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; '  . $KdCoaDetail_Beban . '-' . $NmCoaDetail_Beban . '</td>';
                                echo '<td class=" text-right">' . number_format($Nilai_Beban, 2, ',', '.') . '</td>';
                                echo '<td></td>';
                                echo '<td></td>';
                                echo '</tr>';
                            }

                            echo '<tr>';
                            echo '<td> &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;  Total ' . $NmCoa2Group_Beban . '</td>';
                            echo '<td></td>';
                            echo '<td class="text-right">' . number_format($Gt_Beban_Satuan, 2, ',', '.') . '</td>';
                            echo ' <td></td>';
                            echo '</tr>';

                            $Gt_Beban_All = $Gt_Beban_All + $Gt_Beban_Satuan;
                            $Gt_Beban_All_Tampil = (0 - $Gt_Beban_All);
                        }
                        ?>


                        <!------------------- TOTAL EXPENSES ------------------>
                        <tr>
                            <td>TOTAL EXPENSES</td>
                            <td></td>
                            <td></td>
                            <td class="text-right"><?php echo MinusKurung($Gt_Beban_All_Tampil); ?></td>
                        </tr>

                        <tr>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                        </tr>




                        <!------------------- LABA RUGI ORPEASI ------------------>
                        <?php
                        $LabaRugiOperasi = $TotalGrossProfit - $Gt_Beban_All;
                        if ($LabaRugiOperasi < 0) {
                            $LabaRugiOperasiKata = 'TOTAL OPERATING LOSS';
                        } else {
                            $LabaRugiOperasiKata = 'TOTAL OPERATING PROFIT';
                        }
                        ?>

                        <tr>
                            <td><?php echo $LabaRugiOperasiKata; ?></td>
                            <td></td>
                            <td></td>
                            <td class="text-right"><?php echo MinusKurung($LabaRugiOperasi); ?></td>
                        </tr>

                        <tr>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                        </tr>





                        <!------------------- OTHER INCOME ------------------>
                        <?php
                        $q40 = mysqli_query($koneksi, "SELECT
                                                                KdCoa2Group AS KdCoa2Group_Oi,
                                                                NmCoa2Group AS NmCoa2Group_Oi
                                                            FROM
                                                                mscoa2_group
                                                            WHERE
                                                                mscoa2_group.KdCoa1Group = '7'
                                                        ");
                        while ($data_q40 = mysqli_fetch_assoc($q40)) {
                            $KdCoa2Group_Oi = $data_q40['KdCoa2Group_Oi'];
                            $NmCoa2Group_Oi = $data_q40['NmCoa2Group_Oi'];

                            echo '<tr>';
                            echo '<td>' . $KdCoa2Group_Oi . ' - ' . strtoupper($NmCoa2Group_Oi) . '</td>';
                            echo '<td></td>';
                            echo '<td></td>';
                            echo '<td></td>';
                            echo '</tr>';

                            $Gt_Oi = 0;
                            $q41 = mysqli_query($koneksi, "SELECT
                                                                    KdCoaDetail AS KdCoaDetail_Oi,
                                                                    NmCoaDetail AS NmCoaDetail_Oi
                                                                    FROM
                                                                    mscoa4_detail
                                                                    where
                                                                    mscoa4_detail.StatusCoaDetail = 'y' AND
                                                                    KdCoa2Group = '$KdCoa2Group_Oi'
                                                                ");

                            while ($data_q41 = mysqli_fetch_assoc($q41)) {
                                $KdCoaDetail_Oi = $data_q41['KdCoaDetail_Oi'];
                                $NmCoaDetail_Oi = $data_q41['NmCoaDetail_Oi'];

                                //mengambil nilai
                                $q42 = mysqli_query($koneksi, "SELECT
                                                                        SUM(tr_gl_dt.NilaiDt) AS Nilai_Oi
                                                                        FROM
                                                                        tr_gl_dt,
                                                                        tr_gl_hd
                                                                        WHERE
                                                                        tr_gl_hd.IdGlHd = tr_gl_dt.IdGlHd AND
                                                                        tr_gl_dt.IdProject like '$IdProjectFilter' AND
                                                                        tr_gl_hd.TglGlHd <= '$TglAkhir' AND
                                                                        tr_gl_dt.KdCoaDetail='$KdCoaDetail_Oi' ");
                                $data_q42 = mysqli_fetch_assoc($q42);
                                $Nilai_Oi = $data_q42['Nilai_Oi'];

                                $Gt_Oi = $Gt_Oi + $Nilai_Oi;

                                echo '<tr>';
                                echo '<td> &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; '  . $KdCoaDetail_Oi . '-' . $NmCoaDetail_Oi . '</td>';
                                echo '<td class=" text-right">' . number_format($Nilai_Oi, 2, ',', '.') . '</td>';
                                echo '<td></td>';
                                echo '<td></td>';
                                echo '</tr>';
                            }

                            echo '<tr>';
                            echo '<td> &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;  Total ' . $NmCoaDetail_Oi . '</td>';
                            echo '<td></td>';
                            echo '<td class="text-right">' . number_format($Gt_Oi, 2, ',', '.') . '</td>';
                            echo ' <td></td>';
                            echo '</tr>';
                        }
                        ?>




                        <!------------------- OTHER expenses AND BEBAN PAJAK ------------------>
                        <?php
                        $q50 = mysqli_query($koneksi, "SELECT
                                                                KdCoa2Group AS KdCoa2Group_Oe,
                                                                NmCoa2Group AS NmCoa2Group_Oe
                                                            FROM
                                                                mscoa2_group
                                                            WHERE
                                                                mscoa2_group.KdCoa1Group = '8'
                                                        ");
                        while ($data_q50 = mysqli_fetch_assoc($q50)) {
                            $KdCoa2Group_Oe = $data_q50['KdCoa2Group_Oe'];
                            $NmCoa2Group_Oe = $data_q50['NmCoa2Group_Oe'];

                            echo '<tr>';
                            echo '<td>' . $KdCoa2Group_Oe . ' - ' . strtoupper($NmCoa2Group_Oe) . '</td>';
                            echo '<td></td>';
                            echo '<td></td>';
                            echo '<td></td>';
                            echo '</tr>';

                            $Gt_Oe = 0;
                            $q51 = mysqli_query($koneksi, "SELECT
                                                                    KdCoaDetail AS KdCoaDetail_Oe,
                                                                    NmCoaDetail AS NmCoaDetail_Oe
                                                                    FROM
                                                                    mscoa4_detail
                                                                    where
                                                                    mscoa4_detail.StatusCoaDetail = 'y' AND
                                                                    KdCoa2Group = '$KdCoa2Group_Oe'
                                                                ");

                            while ($data_q51 = mysqli_fetch_assoc($q51)) {
                                $KdCoaDetail_Oe = $data_q51['KdCoaDetail_Oe'];
                                $NmCoaDetail_Oe = $data_q51['NmCoaDetail_Oe'];

                                //mengambil nilai
                                $q52 = mysqli_query($koneksi, "SELECT
                                                                        SUM(tr_gl_dt.NilaiDt) AS Nilai_Oe
                                                                        FROM
                                                                        tr_gl_dt,
                                                                        tr_gl_hd
                                                                        WHERE
                                                                        tr_gl_hd.IdGlHd = tr_gl_dt.IdGlHd AND
                                                                        tr_gl_dt.IdProject like '$IdProjectFilter' AND
                                                                        tr_gl_hd.TglGlHd <= '$TglAkhir' AND
                                                                        tr_gl_dt.KdCoaDetail='$KdCoaDetail_Oe' ");
                                $data_q52 = mysqli_fetch_assoc($q52);
                                $Nilai_Oe = $data_q52['Nilai_Oe'];

                                $Gt_Oe = $Gt_Oe + $Nilai_Oe;

                                echo '<tr>';
                                echo '<td> &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; '  . $KdCoaDetail_Oe . '-' . $NmCoaDetail_Oe . '</td>';
                                echo '<td class=" text-right">' . number_format($Nilai_Oe, 2, ',', '.') . '</td>';
                                echo '<td></td>';
                                echo '<td></td>';
                                echo '</tr>';
                            }

                            echo '<tr>';
                            echo '<td> &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;  Total ' . $NmCoaDetail_Oe . '</td>';
                            echo '<td></td>';
                            echo '<td class="text-right">' . number_format($Gt_Oe, 2, ',', '.') . '</td>';
                            echo ' <td></td>';
                            echo '</tr>';
                        }
                        ?>




                        <!------------------- TOTAL OTHER INCOME VS ESPENSE ------------------>
                        <?php
                        $TotalOther = $Gt_Oi - $Gt_Oe;
                        ?>

                        <tr>
                            <td>TOTAL OTHER INCOME (EXPENSES)</td>
                            <td></td>
                            <td></td>
                            <td class="text-right"><?php echo MinusKurung($TotalOther); ?></td>
                        </tr>

                        <tr>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                        </tr>

                        <!------------------- TOTAL NET PROFIT/LOSS ------------------>
                        <?php
                        $TotalFinal = $LabaRugiOperasi + $TotalOther;
                        ?>

                        <tr class="text-bold bg-warning">
                            <td>NET PROFIT (LOSS)</td>
                            <td></td>
                            <td></td>
                            <td class="text-right"><?php echo MinusKurung($TotalFinal); ?></td>
                        </tr>
                        <tr>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                        </tr>
                    </tbody>
                </table>

                <!-- table properties complete -->
                <script>
                    $(function() {
                        $('#PLTableid').DataTable({
                            "paging": false,
                            "lengthChange": true,
                            "searching": false,
                            "ordering": false,
                            "info": false,
                            "autoWidth": true,
                            "responsive": true,
                            //"order": [1, "asc"],
                            "language": {
                                "decimal": ",",
                                "thousands": "."
                            },
                            "buttons": ["copy", "csv", "excel", "pdf", "print"]
                        }).buttons().container().appendTo('#PLTableid_wrapper .col-md-6:eq(0)');

                        $("#loaderIcon-Broker").hide();
                    });
                </script>
            </div>
        </div>
    </div>
<?php
}
