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

        include('../../../../../../../Connection/DbaConnection.php');
        include('../../../../../../../Library/inc.session.php');
        include('../../../../../../../Function/DateToIndo.php');
        include('../../../../../../../Function/TglMysql_Vuk.php');
        include('../../../../../../../Function/Enkripsi/function.php');
        include('../../../../../../../Function/DatePendek.php');

        $IdTrRapHd = mysqli_real_escape_string($koneksi, trim($_POST['IdTrRapHd'])); 

        //echo 'IdTrRapHd = '.$IdTrRapHd.'<br>';

        ?>
            <div class="form-group">
                <label class="small">Account</label>
                    <select class="form-control select2"  id="KdMsCoaProjectDt" required>  
                        <option value="" disabled selected>Pilih</option>
                        <?php
                            $q1 = mysqli_query($koneksi,"SELECT
                                                            tr_project_rap_dt.KdMsCoaProjectDt,
                                                            ms_coa_project_dt.NmMsCoaProjectDt
                                                        FROM
                                                            tr_project_rap_dt,
                                                            ms_coa_project_dt
                                                        WHERE
                                                            tr_project_rap_dt.IdTrRapHd = '".$IdTrRapHd."' AND
                                                            tr_project_rap_dt.KdMsCoaProjectDt = ms_coa_project_dt.KdMsCoaProjectDt AND
                                                            tr_project_rap_dt.StatusRapDetail = 'y' AND
                                                            ms_coa_project_dt.KdMsCoaProjectHd = 4    
                                                        GROUP BY
                                                            tr_project_rap_dt.KdMsCoaProjectDt
                                                        ");
                                                
                            while($data_q1 = mysqli_fetch_array($q1)){
                                $KdMsCoaProjectDt = $data_q1['KdMsCoaProjectDt'];
                                $NmMsCoaProjectDt = $data_q1['NmMsCoaProjectDt'];

                                echo "<option value=".$KdMsCoaProjectDt.">".$KdMsCoaProjectDt.' - '.$NmMsCoaProjectDt."</option>";
                            }
                        ?>
                   </select>
            </div>



        <?php
    ?>
    <script>
        $(function() {
            $('.select2').select2({
            })
        })
    </script>
</div>
