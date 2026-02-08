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
    

    $TypeCashBank_FormAdd = mysqli_real_escape_string($koneksi, trim($_POST['TypeCashBank_FormAdd'])); 

    if($TypeCashBank_FormAdd == 'kas'){
        ?>
        <br>
            <div class="row">
                <div class="col-sm">
                    <div class="form-group">
                        <select class="form-control select2"  id="IdMasukDana_FormAdd" required>  
                            <option value="" hidden selected disabled>Pilih Pos Cash</option>
                                <?php
                                    $q1 = mysqli_query($koneksi, "SELECT IdMsKas, NmMsKas, KetMsKas FROM ms_kas WHERE StatusMsKas = 'y' ORDER BY KetMsKas");
                                        
                                        while ($data_q1 = mysqli_fetch_array($q1)) {
                                            $IdMsKas = $data_q1['IdMsKas'];
                                            $NmMsKas = $data_q1['NmMsKas'];
                                            $KetMsKas  = $data_q1['KetMsKas'];
                                            
                                            echo "<option value=" . $IdMsKas . ">".$NmMsKas.' | '.$KetMsKas. "</option>";
                                        }
                                ?>
                        </select>
                    </div>
                </div>
            </div>   
        <?php
    }
    else if($TypeCashBank_FormAdd == 'bank'){
        ?>
        <br>
            <div class="row">
                <div class="col-sm">
                    <div class="form-group">
                        <select class="form-control select2"  id="IdMasukDana_FormAdd" required>  
                            <option value="" hidden selected disabled>Pilih Bank</option>
                                <?php
                                    $q1 = mysqli_query($koneksi, "SELECT IdMsBank, NoRekening, NmMsBank, KetMsBank FROM ms_bank WHERE StatusMsBank = 'y' ORDER BY KetMsBank");
                                        
                                        while ($data_q1 = mysqli_fetch_array($q1)) {
                                            $IdMsBank = $data_q1['IdMsBank'];
                                            $KetMsBank = $data_q1['KetMsBank'];
                                            $NoRekening  = $data_q1['NoRekening'];
                                            
                                            echo "<option value=" . $IdMsBank . ">".$NoRekening.' | '.$KetMsBank. "</option>";
                                        }
                                ?>
                        </select>
                    </div>
                </div>
            </div>   
        <?php
    }
?>

<div class="row">
    <div class="col-sm">
        <div class="form-group">
            <textarea class="form-control form-control-sm" placeholder="Keterangan ( Optional )" rows="3" spellcheck="false" id="KetHd_FormAdd"></textarea>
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