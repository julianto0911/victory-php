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
    

    $IdTrRapHd_FormAdd2 = mysqli_real_escape_string($koneksi, trim($_POST['IdTrRapHd_FormAdd2'])); 
    $IdProject_FormAdd2 = mysqli_real_escape_string($koneksi, trim($_POST['IdProject_FormAdd2'])); 
    $KdMsCoaProjectHd_FormAdd = mysqli_real_escape_string($koneksi, trim($_POST['KdMsCoaProjectHd_FormAdd'])); 

    //mengambil detail budget
    ?>

        <div class="row">
            <div class="col-sm">
                <select class="form-control form-control-sm select2" id="KdMsCoaProjectDt_FormAdd" required>  
                    <option value="" selected disabled>Account Detail</option>
                        <?php
                            $q4 = mysqli_query($koneksi,"SELECT
                                                                tr_project_rap_dt.KdMsCoaProjectDt,
                                                                ms_coa_project_dt.NmMsCoaProjectDt
                                                            FROM
                                                                tr_project_rap_dt,
                                                                ms_coa_project_dt,
                                                                ms_coa_project_hd
                                                            WHERE
                                                                tr_project_rap_dt.IdTrRapHd = '".$IdTrRapHd_FormAdd2."' AND
                                                                tr_project_rap_dt.KdMsCoaProjectDt = ms_coa_project_dt.KdMsCoaProjectDt AND
                                                                ms_coa_project_dt.KdMsCoaProjectHd = ms_coa_project_hd.KdMsCoaProjectHd AND
                                                                ms_coa_project_hd.KdMsCoaProjectHd = '".$KdMsCoaProjectHd_FormAdd."' 
                                                            group by
                                                                tr_project_rap_dt.KdMsCoaProjectDt
                                                        ");

                            while ($data_q4 = mysqli_fetch_array($q4)) {
                                $KdMsCoaProjectDt = $data_q4['KdMsCoaProjectDt'];
                                $NmMsCoaProjectDt = $data_q4['NmMsCoaProjectDt'];

                                echo "<option value=" . $KdMsCoaProjectDt . ">" .$KdMsCoaProjectDt.' - '.$NmMsCoaProjectDt."</option>";
                            }
                        ?>
                </select>
            </div>
        </div>

        <input type="text" id="IdTrRapHd_FormAdd3" value="<?php echo $IdTrRapHd_FormAdd2; ?>" hidden>
        <input type="text" id="IdProject_FormAdd3" value="<?php echo $IdProject_FormAdd2; ?>" hidden>
        <input type="text" id="KdMsCoaProjectHd_FormAdd3" value="<?php echo $KdMsCoaProjectHd_FormAdd; ?>" hidden>
        
        

        <span id="DetailRap4"></span> 
        <img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" height='30px' width='60px' id="loaderIcon-DetailRap4" style="display:none" />

    <?php

?>
<!-- select2 -->
    <script>
        $(function() {
            $('.select2').select2({
            })
        })
    </script>

<!-- to detail 4 -->
    <script type="text/javascript">
        $(document).ready(function() {
            $('#KdMsCoaProjectDt_FormAdd').change(function() {

                var KdMsCoaProjectDt_FormAdd3 = $('#KdMsCoaProjectDt_FormAdd').val();
                var IdTrRapHd_FormAdd3 = $('#IdTrRapHd_FormAdd3').val();
                var IdProject_FormAdd3 = $('#IdProject_FormAdd3').val();
                var KdMsCoaProjectHd_FormAdd3 = $('#KdMsCoaProjectHd_FormAdd3').val();

                $("#loaderIcon-DetailRap4").show();

                    $.ajax({
                        type: 'POST',
                        url: 'Pages/Project/ProjectRap/RapKonversi/DetailRap4.php',
                        data: 'KdMsCoaProjectHd_FormAdd3=' + KdMsCoaProjectHd_FormAdd3 + '&IdTrRapHd_FormAdd3=' + IdTrRapHd_FormAdd3 + '&IdProject_FormAdd3=' + IdProject_FormAdd3 + '&KdMsCoaProjectDt_FormAdd3=' + KdMsCoaProjectDt_FormAdd3,
                        success: function(data) {

                        $("#DetailRap4").html(data);
                        $("#loaderIcon-DetailRap4").hide();
                    }
                });
            });
        });
    </script>