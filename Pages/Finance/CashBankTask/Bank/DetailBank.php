<?php session_start(); ?>
<div id="DetailBankDiv">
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
    

    $NilaiValidasi = mysqli_real_escape_string($koneksi, trim($_POST['NilaiValidasi'])); 


    if($NilaiValidasi == 1){
        $IdTrCashBankHd_FormPostBank = mysqli_real_escape_string($koneksi, trim($_POST['IdTrCashBankHd_FormPostBank'])); 


        ?>
            <br>
            
            <div class="row">
                <div class="col-sm">
                    <table class="table table-sm table-hover">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Description</th>
                                <th class="text-right">Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                                $no=1;
                                $q1 = mysqli_query($koneksi,"SELECT
                                                                tr_cashbank_dt.TotalDt,
                                                                ms_cashbank.NmMsCashBank,
                                                                tr_cashbank_dt.KetDt,
                                                                tr_cashbank_dt.NoRefDt
                                                            FROM
                                                                tr_cashbank_dt,
                                                                ms_cashbank
                                                            WHERE
                                                                tr_cashbank_dt.IdTrCashBankHd = '".$IdTrCashBankHd_FormPostBank."' AND
                                                                ms_cashbank.IdMsCashBank = tr_cashbank_dt.IdMsCashBank
                                                            ");
                                while($data_q1 = mysqli_fetch_array($q1)){
                                    $NmMsCashBank = $data_q1['NmMsCashBank'];
                                    $KetDt = $data_q1['KetDt'];
                                    $NoRefDt = $data_q1['NoRefDt'];
                                    $TotalDt = $data_q1['TotalDt'];

                                    ?>
                                        <tr>
                                            <td><?php echo $no; ?></td>
                                            <td>
                                                <?php echo $NmMsCashBank; ?><br>
                                                <?php echo $NoRefDt; ?>
                                            </td>
                                            <td class="text-right"><?php echo number_format($TotalDt,0,',','.'); ?></td>
                                        </tr>
                                    <?php
                                    $no++;
                                }
                            ?>
                        </tbody>
                        <tfoot>
                            <tr>
                                <th></th>
                                <th>TOTAL PENGELUARAN BANK</th>
                                <th class="text-right"><?php echo number_format($TotalDt,0,',','.'); ?></th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>

            <br>
           
            <div class="form-check">
                <input type="checkbox" class="form-check-input" id="CheckDulu_Reject" value="true" required>
                    <label class="form-check-label" for="CheckDulu_Reject">
                        <i class="fa-solid fa-triangle-exclamation text-warning"></i> <quote class="text-warning"> Check disini untuk reject, Transaksi yang ditolak akan kembali ke outstanding Transaction.</quote>
                    </label>
            </div>
                
            <div class="form-check">
                <input type="checkbox" class="form-check-input" id="CheckDulu_Posting" value="true" required>
                    <label class="form-check-label" for="CheckDulu_Posting">
                        <i class="fa-solid fa-triangle-exclamation text-fuchsia"></i> <quote class="text-fuchsia"> Check disini untuk posting, Transaksi yang sudah diposting akan menuju approval.</quote>
                    </label>
            </div>

        <?php
    }
?>
</div>