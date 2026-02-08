<?php session_start(); ?>
<div id="CashBankDetail_Div">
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
    include('../../../../../../../../Function/CompressImage.php');
            
    date_default_timezone_set('Asia/Jakarta');
    

    $CashBank_FormSps = mysqli_real_escape_string($koneksi, trim($_POST['CashBank_FormSps'])); 
    $IdProjectDefault_FormSps = mysqli_real_escape_string($koneksi, trim($_POST['IdProjectDefault_FormSps'])); 
    
    //echo 'CashBank_FormSps = '.$CashBank_FormSps.'<br>';
    //echo 'IdProjectDefault_FormSps = '.$IdProjectDefault_FormSps.'<br>';
    

    ?>
    <div class="card">
        <div class="card-body border border-success">

            <div class="row">
                <div class="col-sm ">
                    <div class="form-group text-center">
                        <select class="form-control form-control-sm select2 "  id="IdMasukDana_FormSps" required>  
                            <option value="" hidden selected disabled>Pilih <?php echo $CashBank_FormSps; ?></option>

                            <?php
                                
                                
                                if($CashBank_FormSps == 'kas'){
                                    $q1 = mysqli_query($koneksi,"SELECT
                                                                    IdMsKas,
                                                                    NmMsKas
                                                                FROM
                                                                    ms_kas
                                                                WHERE
                                                                    StatusMsKas = 'y' AND
                                                                    IdProject = '".$IdProjectDefault_FormSps."'
                                                                ");
                                
                                    while ($data_q1 = mysqli_fetch_array($q1)) {
                                        $IdMsKas = $data_q1['IdMsKas'];
                                        $NmMsKas = $data_q1['NmMsKas'];

                                        echo "<option value=" . $IdMsKas . ">" .$NmMsKas."</option>";
                                    }
                                }
                                else if($CashBank_FormSps == 'bank'){
                                    $q1 = mysqli_query($koneksi,"SELECT
                                                                    IdMsBank,
                                                                    NmMsBank,
                                                                    NoRekening,
                                                                    KetMsBank
                                                                FROM
                                                                    ms_bank
                                                                WHERE
                                                                    StatusMsBank = 'y'
                                                                ");
                                    while ($data_q1 = mysqli_fetch_array($q1)) {
                                        $IdMsBank = $data_q1['IdMsBank'];
                                        $NmMsBank = $data_q1['NmMsBank'];
                                        $NoRekening = $data_q1['NoRekening'];
                                        $KetMsBank = $data_q1['KetMsBank'];

                                        echo "<option value=" . $IdMsBank . ">" .$NmMsBank." #".$NoRekening." - ".$KetMsBank."</option>";
                                    }
                                }
                            ?>
                        </select>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-sm">
                    Nomor Referensi
                </div>
                <div class="col-sm">
                    <div class="form-group">
                        <input type="text" id="NoRefCashBank_FormSps" class="form-control form-control-sm" placeholder="Referensi Bank/No Voucher">
                    </div> 
                </div>
            </div>
            
            <div class="row">
                <div class="col-sm">
                    Biaya Bank
                </div>
                <div class="col-sm">
                    <div class="form-group">
                        <input type="text" id="BiayaBank_FormSps" class="form-control form-control-sm" placeholder="Biaya Bank">
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<!-- select2 -->
    <script>
        $(function() {
            $('.select2').select2({
            })
        })
    </script>



    



    