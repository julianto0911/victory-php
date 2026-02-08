<?php session_start(); ?>
<div id="DetailController_Div">  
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
    

    $KeluarMasuk_FormAdd = mysqli_real_escape_string($koneksi, trim($_POST['KeluarMasuk_FormAdd'])); 


        if($KeluarMasuk_FormAdd == 'o'){
            ?>
                <div class="card border border-danger">
            <?php
        }
        else {
            ?>
                <div class="card border border-success">
            <?php
        }
        ?>

        
            <div class="card-body">
                <div class="row">
                    <div class="col-sm">
                            <?php 
                                if($KeluarMasuk_FormAdd == 'i'){
                                    ?>
                                        <label class="text-success">Masuk Ke</label>
                                    <?php
                                }
                                else {
                                    ?>
                                        <label class="text-danger">Keluar Dari</label>
                                    <?php
                                }
                            ?>
                        
                            <select class="form-control form-control-sm"  id="TypeCashBank_FormAdd" required>  
                                <option value="" selected disabled>Pilih</option>
                                <option value="kas">Cash</option>
                                <option value="bank">Bank</option>  
                            </select>
                    </div>
                </div>   
               
                <span id="DetailCashBank"></span> 
                <img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" height='30px' width='60px' id="loaderIcon-DetailCashBank" style="display:none" />

            </div>
        </div>


<!-- JenisTrans_FormAdd -->
    <script type="text/javascript">
        $(document).ready(function() {
            $('#TypeCashBank_FormAdd').change(function() {

                var TypeCashBank_FormAdd = $('#TypeCashBank_FormAdd').val();

                $("#loaderIcon-DetailCashBank").show();

                    $.ajax({
                        type: 'POST',
                        url: 'Pages/Finance/CashBankTask/Manual/DetailCashBank.php',
                        data: 'TypeCashBank_FormAdd=' + TypeCashBank_FormAdd,
                        success: function(data) {

                            $("#DetailCashBank").html(data);
                            $("#loaderIcon-DetailCashBank").hide();
                        }
                });
            });
        });
    </script>
</div>



