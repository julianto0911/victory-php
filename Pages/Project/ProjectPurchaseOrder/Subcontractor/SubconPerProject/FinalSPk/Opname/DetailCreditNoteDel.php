<?php session_start(); ?>
<div id='DetailCreditNoteDelDiv'>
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
        $IdSpkUpahHd_DefaultFormPostDetailPekerjaan = mysqli_real_escape_string($koneksi, trim($_POST['IdSpkUpahHd_DefaultFormPostDetailPekerjaan'])); 
        $IdOpnameUpahHd_FormPostDetailPekerjaan = mysqli_real_escape_string($koneksi, trim($_POST['IdOpnameUpahHd_FormPostDetailPekerjaan'])); 
        $IdProjectDefault_DefaultFormPost = mysqli_real_escape_string($koneksi, trim($_POST['IdProjectDefault_DefaultFormPost'])); 

        

        ?>
            <div class="card border border-warning ">
                <div class="card-body bg-black">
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
                                                                IdSubkonCnDt,
                                                                TglSubkonCnDt,
                                                                KetSubkonCnDt,
                                                                TotalSubkonCnDt
                                                            FROM
                                                                tr_subkon_cn_dt
                                                            WHERE
                                                                IdSpkSubkonHd = '".$IdSpkUpahHd_DefaultFormPostDetailPekerjaan."' AND
                                                                StatusSubkonCnDt = 'c' AND
                                                                OpnamePotong= '".$IdOpnameUpahHd_FormPostDetailPekerjaan."'
                                                            ");
                                while($data_q1 = mysqli_fetch_array($q1)){
                                    $IdUpahCnDt = $data_q1['IdSubkonCnDt'];
                                    $TglUpahCnDt = $data_q1['TglSubkonCnDt'];
                                    $KetUpahCnDt = $data_q1['KetSubkonCnDt'];
                                    $TotalUpahCnDt = $data_q1['TotalSubkonCnDt'];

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
                                <th colspan="3">Total Hutang Subkon</th>
                                <th class="text-right"><?php echo number_format($gt,0,',','.'); ?></th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        <?php
    }
?>
</div>