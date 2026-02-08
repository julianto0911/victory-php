<?php session_start(); ?>
<div id='DetailCn_div'>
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

    include('../../../../../../../Connection/DbaConnection.php');
    include('../../../../../../../Library/inc.session.php');
    include('../../../../../../../Function/DateToIndo.php');
    include('../../../../../../../Function/TglMysql_Vuk.php');
    include('../../../../../../../Function/Enkripsi/function.php');
    include('../../../../../../../Function/DatePendek.php');
    include('../../../../../../../Function/CompressImage.php');
    
            
    date_default_timezone_set('Asia/Jakarta');
    

    $NilaiValidasi = trim($_POST['NilaiValidasi']);
    
    if($NilaiValidasi == 1){
        $IdProjectDefault_FormAdd = mysqli_real_escape_string($koneksi, trim($_POST['IdProjectDefault_FormAdd'])); 
        $IdSpkSubkonHdDefault_FormAdd = mysqli_real_escape_string($koneksi, trim($_POST['IdSpkSubkonHdDefault_FormAdd'])); 

        //mengambil data CN
        $q1 = mysqli_query($koneksi,"SELECT
                                        IdSubkonCnDt,
                                        TglSubkonCnDt,
                                        KetSubkonCnDt,
                                        TotalSubkonCnDt,
                                        FotoBuktiSubkonCnDt
                                    FROM
                                        tr_subkon_cn_dt
                                    WHERE
                                        IdSpkSubkonHd = '".$IdSpkSubkonHdDefault_FormAdd."' AND
                                        StatusSubkonCnDt = 'b'
                                    ");
        

            ?>
                <div class="card border border-warning">
                    <div class="card-body">
                        <table  class="table table-striped table-hover" style="width: 100%;">
                            <thead>
                                <tr>
                                    <th>Pilih</th>
                                    <th>ID</th>
                                    <th>Tanggal</th>
                                    <th>Keterangan</th>
                                    <th class="text-right">Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                    $NoCnAdd = 1;
                                    $GrandTotalCn = 0;
                                    while($data_q1 = mysqli_fetch_array($q1)){
                                        $IdSubkonCnDt = $data_q1['IdSubkonCnDt'];
                                        $TglSubkonCnDt = $data_q1['TglSubkonCnDt'];
                                        $KetSubkonCnDt = $data_q1['KetSubkonCnDt'];
                                        $TotalSubkonCnDt = $data_q1['TotalSubkonCnDt'];
                                        $FotoBuktiSubkonCnDt = $data_q1['FotoBuktiSubkonCnDt'];

                                        $GrandTotalCn = $GrandTotalCn+$TotalSubkonCnDt;

                                        ?>

                                            <tr>
                                                <td>
                                                    <div class="custom-control custom-checkbox">
                                                        <input class="custom-control-input custom-control-input-warning" type="checkbox" id="IdUpahCnDt_FormAdd-<?php echo $NoCnAdd; ?>" checked value="<?php echo $IdSubkonCnDt; ?>">
                                                        <label for="IdUpahCnDt_FormAdd-<?php echo $NoCnAdd; ?>" class="custom-control-label"></label>
                                                    </div>
                                                </td>
                                                <td><?php echo $IdSubkonCnDt; ?></td>
                                                <td><?php echo datetoindo($TglSubkonCnDt); ?></td>
                                                <td><?php echo $KetSubkonCnDt; ?></td>
                                                <td class="text-right"><?php echo number_format($TotalSubkonCnDt,0,',','.'); ?></td>
                                            </tr>
                                        <?php
                                        $NoCnAdd++;
                                    }
                                ?>
                            </tbody>
                            <tfoot>
                                <tr>
                                    <th colspan="4">Total Potongan Subkontraktor</th>
                                    <th class="text-right"><?php echo number_format($GrandTotalCn,0,',','.'); ?></th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>

                <input type="number" id="JumlahDataCreditNote_FormAdd" value="<?php echo $NoCnAdd-1; ?>" hidden readonly>
                <input type="number" id="GrandTotalCn_FormAdd" value="<?php echo $GrandTotalCn; ?>"  hidden readonly>


            <?php


    }
?>
</div>