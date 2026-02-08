<?php session_start(); ?>
<div id="DetailRap_div">
    <?php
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
    

    $IdProject_FormAdd = mysqli_real_escape_string($koneksi, trim($_POST['IdProject_FormAdd'])); 
    
    //mengambil rap dengan status 'd' --> sudah di approve
    $q1 = mysqli_query($koneksi,"SELECT
                                    IdTrRapHd
                                FROM
                                    tr_project_rap_hd
                                WHERE
                                    IdProject = '".$IdProject_FormAdd."' AND
                                    StatusTrRapHd = 'd'
                                ");
    $ada_q1 = mysqli_num_rows($q1);

    if($ada_q1 >0){
        ?>
            <div class="row">
                <div class="col-sm">
                    <label class="text-muted small">RAP No</label>
                    <select class="form-control form-control-sm " id="IdTrRapHd_FormAdd" required>  
                        <option value="" selected disabled>Select Document No</option>
                            <?php
                                while ($data_q1 = mysqli_fetch_array($q1)) {
                                    $IdTrRapHd = $data_q1['IdTrRapHd'];
                                    echo "<option value=" . $IdTrRapHd . ">" .$IdTrRapHd."</option>";
                                }
                            ?>
                    </select>
                </div>
            </div>

            <input type="text" id="IdProject_FormAdd1" value="<?php echo $IdProject_FormAdd; ?>" hidden>

            <span id="DetailRap2"></span> 
            <img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" height='30px' width='60px' id="loaderIcon-DetailRap2" style="display:none" />

            

        <?php
    }
    else {
        echo '<i class="fa-solid fa-triangle-exclamation text-warning"></i> <quote class="text-warning">Tidak ada data RAP yang tersedia untuk project yang dipilih !</quote>';
    }

?>

<!-- to detail 2 -->
    <script type="text/javascript">
        $(document).ready(function() {
            $('#IdTrRapHd_FormAdd').change(function() {

                var IdTrRapHd_FormAdd = $('#IdTrRapHd_FormAdd').val();
                var IdProject_FormAdd1 = $('#IdProject_FormAdd1').val();

                $("#loaderIcon-DetailRap2").show();

                    $.ajax({
                        type: 'POST',
                        url: 'Pages/Project/ProjectRap/RapKonversi/DetailRap2.php',
                        data: 'IdTrRapHd_FormAdd=' + IdTrRapHd_FormAdd + '&IdProject_FormAdd1=' + IdProject_FormAdd1,
                        success: function(data) {

                        $("#DetailRap2").html(data);
                        $("#loaderIcon-DetailRap2").hide();
                    }
                });
            });
        });
    </script>

</div>