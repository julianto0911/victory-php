<?php session_start(); ?>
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

    $IdProjectAccess = $_SESSION['IdProjectAccess'];
    $MyIdDivision = $_SESSION['MyIdDivision'];
    $IdUserLevel = $_SESSION['IdUserLevel'];
    $MyIdJabatan  = $IdUserLevel;
    
    include('../../../../../../../../Connection/DbaConnection.php');
    include('../../../../../../../../Library/inc.session.php');
    include('../../../../../../../../Function/DateToIndo.php');
    include('../../../../../../../../Function/TglMysql_Vuk.php');
    include('../../../../../../../../Function/Enkripsi/function.php');
    include('../../../../../../../../Function/DatePendek.php');
    include('../../../../../../../../Function/NotifTelegramTest.php');
    
    
        $IdTermCondHd = trim($_POST['IdTermCondHd']);

        //mengambil detail term
        $NoTc = 0;
        $q1 = mysqli_query($koneksi,"SELECT 
                                        IdTermCondDt,
                                        NmTermCondDt
                                    FROM
                                        ms_term_condition_dt
                                    WHERE
                                        IdMsDoc = '".$IdTermCondHd."' AND
                                        StatusTermCondDt = 'y'  
                                    ");
        while($data_q1 = mysqli_fetch_array($q1)){
            $IdTermCondDt = $data_q1['IdTermCondDt'];
            $NmTermCondDt = $data_q1['NmTermCondDt'];

            //echo 'IdTermCondDt = '.$IdTermCondDt.'<br>';
            //echo 'NoTc = '.$NoTc.'<br>';

            ?>
               
                    <div class="custom-control custom-checkbox">
                        <input class="custom-control-input" type="checkbox" id="IdTermCondDt-<?php echo $NoTc; ?>" name="IdTermCondDt-<?php echo $NoTc; ?>" value="<?php echo $IdTermCondDt; ?>" checked>
                        <label for="IdTermCondDt-<?php echo $NoTc; ?>" class="custom-control-label text-muted">
                            <p>
                                <?php echo ucfirst(strtolower($NmTermCondDt)); ?>
                            </p>
                        </label>
                    </div>
                
            <?php

            $NoTc++;
      
        }


        
    
?>

<input type="number" id="JumlahDataTc" name="JumlahDataTc" value="<?php echo $NoTc; ?>" hidden readonly>