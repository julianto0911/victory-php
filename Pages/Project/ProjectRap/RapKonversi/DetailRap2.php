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
    

    $IdTrRapHd_FormAdd = mysqli_real_escape_string($koneksi, trim($_POST['IdTrRapHd_FormAdd'])); 
    $IdProject_FormAdd1 = mysqli_real_escape_string($koneksi, trim($_POST['IdProject_FormAdd1'])); 

    ?>
        <br>
        <div class="row">
            <div class="col-sm">
                <div class="card card-danger">
                    <div class="card-header" style="padding: 0.3rem;">
                        BUDGET ASAL
                    </div>
                    <div class="card-body border border-danger">
                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <select class="form-control form-control-sm" id="KdMsCoaProjectHd_FormAdd" required>  
                                        <option value="" selected disabled>Account Header</option>
                                            <?php
                                                $q3 = mysqli_query($koneksi,"SELECT
                                                                                KdMsCoaProjectHd,
                                                                                NmMsCoaProjectHd
                                                                            FROM
                                                                                ms_coa_project_hd
                                                                            ORDER BY
                                                                                KdMsCoaProjectHd
                                                                            ");

                                                while ($data_q3 = mysqli_fetch_array($q3)) {
                                                    $KdMsCoaProjectHd = $data_q3['KdMsCoaProjectHd'];
                                                    $NmMsCoaProjectHd = $data_q3['NmMsCoaProjectHd'];

                                                    echo "<option value=" . $KdMsCoaProjectHd . ">" .$NmMsCoaProjectHd."</option>";
                                                }
                                            ?>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <input type="text" id="IdTrRapHd_FormAdd2" value="<?php echo $IdTrRapHd_FormAdd; ?>" hidden>
                        <input type="text" id="IdProject_FormAdd2" value="<?php echo $IdProject_FormAdd1; ?>" hidden>

                        <span id="DetailRap3"></span> 
                        <img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" height='30px' width='60px' id="loaderIcon-DetailRap3" style="display:none" />
                 


                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-sm text-center">
                <div class="form-group">
                    <i class="fa-solid fa-square-caret-down fa-3x text-warning"></i>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-sm">
                <div class="card card-success">
                    <div class="card-header" style="padding: 0.3rem;">
                        BUDGET TUJUAN
                    </div>
                    <div class="card-body border border-success">
                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <select class="form-control form-control-sm" id="KdMsCoaProjectHd_Tujuan_FormAdd" required>  
                                        <option value="" selected disabled>Account Header</option>
                                            <?php
                                                $q3t = mysqli_query($koneksi,"SELECT
                                                                                KdMsCoaProjectHd,
                                                                                NmMsCoaProjectHd
                                                                            FROM
                                                                                ms_coa_project_hd
                                                                            ORDER BY
                                                                                KdMsCoaProjectHd
                                                                            ");

                                                while ($data_q3t = mysqli_fetch_array($q3t)) {
                                                    $KdMsCoaProjectHd_3t = $data_q3t['KdMsCoaProjectHd'];
                                                    $NmMsCoaProjectHd_3t = $data_q3t['NmMsCoaProjectHd'];

                                                    echo "<option value=" . $KdMsCoaProjectHd_3t . ">" .$NmMsCoaProjectHd_3t."</option>";
                                                }
                                            ?>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <span id="DetailRap3_tujuan"></span> 
                        <img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" height='30px' width='60px' id="loaderIcon-DetailRap3_tujuan" style="display:none" />

                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-sm">
                <label class="text-muted small">Keterangan</label>
                <textarea class="form-control form-control-sm" id="KetKonversi_FormAdd" rows="4" placeholder="optional" spellcheck="false"></textarea>
            </div>
        </div>

    <?php
?>


<!-- to detail 3 asal -->
    <script type="text/javascript">
        $(document).ready(function() {
            $('#KdMsCoaProjectHd_FormAdd').change(function() {

                var KdMsCoaProjectHd_FormAdd = $('#KdMsCoaProjectHd_FormAdd').val();
                var IdTrRapHd_FormAdd2 = $('#IdTrRapHd_FormAdd2').val();
                var IdProject_FormAdd2 = $('#IdProject_FormAdd2').val();

                $("#loaderIcon-DetailRap3").show();

                    $.ajax({
                        type: 'POST',
                        url: 'Pages/Project/ProjectRap/RapKonversi/DetailRap3.php',
                        data: 'IdTrRapHd_FormAdd2=' + IdTrRapHd_FormAdd2 + '&IdProject_FormAdd2=' + IdProject_FormAdd2 + '&KdMsCoaProjectHd_FormAdd=' + KdMsCoaProjectHd_FormAdd,
                        success: function(data) {

                        $("#DetailRap3").html(data);
                        $("#loaderIcon-DetailRap3").hide();
                    }
                });
            });
        });
    </script>

<!-- to detail 3 tujuan -->
    <script type="text/javascript">
        $(document).ready(function() {
            $('#KdMsCoaProjectHd_Tujuan_FormAdd').change(function() {

                var KdMsCoaProjectHd_Tujuan_FormAdd2 = $('#KdMsCoaProjectHd_Tujuan_FormAdd').val();
                var IdTrRapHd_FormAdd2 = $('#IdTrRapHd_FormAdd2').val();
                var IdProject_FormAdd2 = $('#IdProject_FormAdd2').val();

                $("#loaderIcon-DetailRap3_tujuan").show();

                    $.ajax({
                        type: 'POST',
                        url: 'Pages/Project/ProjectRap/RapKonversi/DetailRap3_tujuan.php',
                        data: 'IdTrRapHd_FormAdd2=' + IdTrRapHd_FormAdd2 + '&IdProject_FormAdd2=' + IdProject_FormAdd2 + '&KdMsCoaProjectHd_Tujuan_FormAdd2=' + KdMsCoaProjectHd_Tujuan_FormAdd2,
                        success: function(data) {

                        $("#DetailRap3_tujuan").html(data);
                        $("#loaderIcon-DetailRap3_tujuan").hide();
                    }
                });
            });
        });
    </script>
