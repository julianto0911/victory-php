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


$IdTrRapHd_FormAdd3 = mysqli_real_escape_string($koneksi, trim($_POST['IdTrRapHd_FormAdd2']));
$IdProject_FormAdd3 = mysqli_real_escape_string($koneksi, trim($_POST['IdProject_FormAdd2']));
$KdMsCoaProjectHd_Tujuan_FormAdd3 = mysqli_real_escape_string($koneksi, trim($_POST['KdMsCoaProjectHd_Tujuan_FormAdd2']));

?>

<div class="row">
    <div class="col-sm">
        <select class="form-control form-control-sm select2" id="KdMsCoaProjectDt_Tujuan_FormAdd" required>
            <option value="" selected disabled>Account Detail</option>
            <?php
            $q4t = mysqli_query($koneksi, "SELECT
                                                                ms_coa_project_dt.KdMsCoaProjectDt,
                                                                ms_coa_project_dt.NmMsCoaProjectDt
                                                            FROM
                                                                ms_coa_project_dt,
                                                                ms_coa_project_hd
                                                            WHERE
                                                                ms_coa_project_dt.KdMsCoaProjectHd = ms_coa_project_hd.KdMsCoaProjectHd AND
                                                                ms_coa_project_hd.KdMsCoaProjectHd = '" . $KdMsCoaProjectHd_Tujuan_FormAdd3 . "' 
                                                            group by
                                                                ms_coa_project_dt.KdMsCoaProjectDt
                                                        ");
            while ($data_q4t = mysqli_fetch_array($q4t)) {
                $KdMsCoaProjectDt = $data_q4t['KdMsCoaProjectDt'];
                $NmMsCoaProjectDt = $data_q4t['NmMsCoaProjectDt'];

                //cek dulu dalamya
                $q5t =  mysqli_query($koneksi, "SELECT
                                                        tr_project_rap_dt.KdMsCoaProjectDt,
                                                        ms_coa_project_dt.NmMsCoaProjectDt
                                                    FROM
                                                        tr_project_rap_dt,
                                                        ms_coa_project_dt,
                                                        ms_coa_project_hd
                                                    WHERE
                                                        tr_project_rap_dt.IdTrRapHd = '" . $IdTrRapHd_FormAdd3 . "' AND
                                                        tr_project_rap_dt.KdMsCoaProjectDt = ms_coa_project_dt.KdMsCoaProjectDt AND
                                                        ms_coa_project_dt.KdMsCoaProjectHd = ms_coa_project_hd.KdMsCoaProjectHd AND
                                                        ms_coa_project_hd.KdMsCoaProjectHd = '" . $KdMsCoaProjectHd_Tujuan_FormAdd3 . "' AND
                                                        tr_project_rap_dt.KdMsCoaProjectDt = '" . $NmMsCoaProjectDt . "'
                                                    group by
                                                        tr_project_rap_dt.KdMsCoaProjectDt
                                                ");


                echo "<option value=" . $KdMsCoaProjectDt . ">" . $KdMsCoaProjectDt . ' - ' . $NmMsCoaProjectDt . "</option>";
            }
            ?>
        </select>
    </div>
</div>

<span id="DetailRap4_tujuan"></span>
<img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" height='30px' width='60px' id="loaderIcon-DetailRap4_tujuan" style="display:none" />


<input type="text" id="IdTrRapHd_FormAdd3" value="<?php echo $IdTrRapHd_FormAdd3; ?>" hidden>
<input type="text" id="IdProject_FormAdd3" value="<?php echo $IdProject_FormAdd3; ?>" hidden>
<input type="text" id="KdMsCoaProjectHd_Tujuan_FormAdd3" value="<?php echo $KdMsCoaProjectHd_Tujuan_FormAdd3; ?>" hidden>

<?php
?>

<!-- select2 -->
<script>
    $(function() {
        $('.select2').select2({})
    })
</script>

<!-- to detail tujuan 4 -->
<script type="text/javascript">
    $(document).ready(function() {
        $('#KdMsCoaProjectDt_Tujuan_FormAdd').change(function() {

            var KdMsCoaProjectDt_Tujuan_FormAdd3 = $('#KdMsCoaProjectDt_Tujuan_FormAdd').val();
            var IdTrRapHd_FormAdd3 = $('#IdTrRapHd_FormAdd3').val();
            var IdProject_FormAdd3 = $('#IdProject_FormAdd3').val();
            var KdMsCoaProjectHd_Tujuan_FormAdd3 = $('#KdMsCoaProjectHd_Tujuan_FormAdd3').val();

            $("#loaderIcon-DetailRap4_tujuan").show();

            $.ajax({
                type: 'POST',
                url: 'Pages/Project/ProjectRap/RapKonversi/DetailRap4_tujuan.php',
                data: 'KdMsCoaProjectHd_Tujuan_FormAdd3=' + KdMsCoaProjectHd_Tujuan_FormAdd3 + '&IdTrRapHd_FormAdd3=' + IdTrRapHd_FormAdd3 + '&IdProject_FormAdd3=' + IdProject_FormAdd3 + '&KdMsCoaProjectDt_Tujuan_FormAdd3=' + KdMsCoaProjectDt_Tujuan_FormAdd3,
                success: function(data) {

                    $("#DetailRap4_tujuan").html(data);
                    $("#loaderIcon-DetailRap4_tujuan").hide();
                }
            });
        });
    });
</script>