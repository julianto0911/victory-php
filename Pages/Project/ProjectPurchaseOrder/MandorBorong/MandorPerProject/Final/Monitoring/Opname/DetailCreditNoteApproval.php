<?php session_start(); ?>
<div id="DetailCreditNoteApprovalDiv">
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

    include('../../../../../../../../../Connection/DbaConnection.php');
    include('../../../../../../../../../Library/inc.session.php');
    include('../../../../../../../../../Function/DateToIndo.php');
    include('../../../../../../../../../Function/TglMysql_Vuk.php');
    include('../../../../../../../../../Function/Enkripsi/function.php');
    
            
    date_default_timezone_set('Asia/Jakarta');
    

    $NilaiValidasi = trim($_POST['NilaiValidasi']);

    if($NilaiValidasi == 1){
        $IdSpkUpahHd_DefaultFormPostDetailPekerjaan = mysqli_real_escape_string($koneksi, trim($_POST['IdSpkUpahHd_DefaultFormPostDetailPekerjaan'])); 
        $IdOpnameUpahHd_FormPostDetailPekerjaan = mysqli_real_escape_string($koneksi, trim($_POST['IdOpnameUpahHd_FormPostDetailPekerjaan'])); 


        ?>
            <table  class="table table-striped table-hover" style="width: 100%;">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Tanggal</th>
                        <th>Keterangan</th>
                        <th class="text-right">Total</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                        $No_delCn = 1;
                        $gt = 0;
                        $q1 = mysqli_query($koneksi,"SELECT
                                                        IdUpahCnDt,
                                                        TglUpahCnDt,
                                                        KetUpahCnDt,
                                                        TotalUpahCnDt
                                                    FROM
                                                        tr_upah_cn_dt
                                                    WHERE
                                                        IdSpkUpahHd = '".$IdSpkUpahHd_DefaultFormPostDetailPekerjaan."' AND
                                                        StatusUpahCnDt= 'c' AND
                                                        OpnamePotong= '".$IdOpnameUpahHd_FormPostDetailPekerjaan."'
                                                    ");
                        while($data_q1 = mysqli_fetch_array($q1)){
                            $IdUpahCnDt = $data_q1['IdUpahCnDt'];
                            $TglUpahCnDt = $data_q1['TglUpahCnDt'];
                            $KetUpahCnDt = $data_q1['KetUpahCnDt'];
                            $TotalUpahCnDt = $data_q1['TotalUpahCnDt'];

                            $gt = $gt+$TotalUpahCnDt;

                            ?>
                                <tr>
                                    <td><?php echo $IdUpahCnDt; ?></td>
                                    <td><?php echo datetoindo($TglUpahCnDt); ?></td>
                                    <td><?php echo $KetUpahCnDt; ?></td>
                                    <td class="text-right"><?php echo number_format($TotalUpahCnDt,0,',','.'); ?></td>
                                </tr>

                                <input type="number" id="IdUpahCnDt_DelCn-<?php echo $No_delCn; ?>" value="<?php echo $IdUpahCnDt; ?>" hidden>

                            <?php
                            $No_delCn++;
                        }
                    ?>

                    <input type="number" id="JumlahData_DelCn" value="<?php echo $No_delCn-1; ?>" hidden>
                    <input type="number" id="GrandTotalHutangMandor_FormPost" value="<?php echo $gt; ?>" hidden>

                </tbody>
                <tfoot>
                    <tr>
                        <th colspan="3">Total Hutang Mandor</th>
                        <th class="text-right"><?php echo number_format($gt,0,',','.'); ?></th>
                    </tr>
                </tfoot>
            </table>

            
        <?php
    }
?>
</div>
