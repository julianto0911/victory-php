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

    $IdProjectAccess = $_SESSION['IdProjectAccess'];
    $MyIdDivision = $_SESSION['MyIdDivision'];
    $IdUserLevel = $_SESSION['IdUserLevel'];
    $MyIdJabatan  = $IdUserLevel;

    include('../../../../../../../../../Connection/DbaConnection.php');
    include('../../../../../../../../../Library/inc.session.php');
    include('../../../../../../../../../Function/DateToIndo.php');
    include('../../../../../../../../../Function/TglMysql_Vuk.php');
    include('../../../../../../../../../Function/Enkripsi/function.php');
    include('../../../../../../../../../Function/DatePendek.php');
    include('../../../../../../../../../Function/CompressImage.php');
            
    date_default_timezone_set('Asia/Jakarta');
    

    $IdTrUploadTax_FormAddPay = mysqli_real_escape_string($koneksi, trim($_POST['IdTrUploadTax_FormAddPay'])); 
    $IdSpkUpahHd_FormAddPayDetail = mysqli_real_escape_string($koneksi, trim($_POST['IdSpkUpahHd_FormAddPayDetail'])); 
    $IdProject_FormAddPayDetail = mysqli_real_escape_string($koneksi, trim($_POST['IdProject_FormAddPayDetail'])); 
    $DocToPay_FormAddPayDetail  = mysqli_real_escape_string($koneksi, trim($_POST['DocToPay_FormAddPayDetail'])); 
    $IdTaskHd_FormAddPay  = mysqli_real_escape_string($koneksi, trim($_POST['IdTaskHd_FormAddPay'])); 


    //menga,mbil foto dan lokasi tr_transaksi_upload
    $q104 = mysqli_query($koneksi,"SELECT
                                        NmFile,
                                        FileLokasi
                                    FROM
                                        tr_transaksi_upload
                                    WHERE
                                        IdTrUpload = '".$IdTrUploadTax_FormAddPay."' 
                                ");
    $data_q104 = mysqli_fetch_assoc($q104);
    $NmFile = $data_q104['NmFile'];
    $FileLokasi = $data_q104['FileLokasi'];

    $FileExt = pathinfo($NmFile, PATHINFO_EXTENSION);



    ?>
        <div class="row">
            <div class="col-sm">
                <?php
                    if ($FileExt == 'pdf') {
                        ?>
                            <embed type="application/pdf" src="<?php echo $FileLokasi; ?>/<?php echo $NmFile; ?>" class="col-sm" height="500px"></embed>
                        <?php
                    } 
                    else {
                        ?>
                            <img src="<?php echo $FileLokasi; ?>/<?php echo $NmFile; ?>" width="100%">
                        <?php
                    }
                ?>
            </div>
        </div>

        <br>

        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col-sm">
                        <div class="form-group">
                            <label class="text-muted text-sm">No Faktur Pajak</label>
                            <input type="text" class="form-control form-control-sm" id="NoFp_FormAddPay" data-inputmask='"mask": "999.999-99.99999999"' data-mask>
                        </div>
                    </div>
                
                    <div class="col-sm">
                        <div class="form-group">
                            <label class="text-muted text-sm">Tanggal Faktur Pajak</label>
                            <div class="input-group date" id="TglFp" data-target-input="nearest" >
                                <input type="text" class="form-control datepicker-input form-control-sm" data-target="#TglFp" id="TglFp_FormAddPay" placeholder="Date"/>
                                <div class="input-group-append" data-target="#TglFp" data-toggle="datetimepicker">
                                    <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
            </div>
        </div>

        
<input type="text" id="IdTrUpload_FormAddPay" value="<?php echo $IdTrUpload_FormAddPay ?>" hidden>
<input type="text" id="IdSpkUpahHd_FormAddPayDetail" value="<?php echo $IdSpkUpahHd_FormAddPayDetail ?>" hidden>
<input type="text" id="IdProject_FormAddPayDetail" value="<?php echo $IdProject_FormAddPayDetail ?>" hidden>
<input type="text" id="DocToPay_FormAddPayDetail" value="<?php echo $DocToPay_FormAddPayDetail ?>" hidden>



<!-- date -->
    <script src="../../../../../../../<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/jquery/jquery.min.js"></script>
    <script src="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/moment/moment.min.js"></script>
    <script src="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/tempusdominus-bootstrap-4/js/tempusdominus-bootstrap-4.min.js"></script>
    <link rel="stylesheet" href="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/tempusdominus-bootstrap-4/css/tempusdominus-bootstrap-4.min.css">

    <script src="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/moment/moment.min.js"></script>
    <script src="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/inputmask/jquery.inputmask.min.js"></script>
    <script>
        $('[data-mask]').inputmask()
    </script>



    <script>
        $('#InvDate').datetimepicker({
            format: 'DD-MM-YYYY',
            autoclose: true,
            todayHighlight: true
        });
        $('#InvDueDate').datetimepicker({
            format: 'DD-MM-YYYY',
            autoclose: true,
            todayHighlight: true
        });
        $('#DatePaySchedule').datetimepicker({
            format: 'DD-MM-YYYY',
            autoclose: true,
            todayHighlight: true
        });
        $('#TglFp').datetimepicker({
            format: 'DD-MM-YYYY',
            autoclose: true,
            todayHighlight: true
        });
    </script>

    
<!-- Detail Nilai Invoice -->
    <script type="text/javascript">
        $(document).ready(function() {
            $('#IdPayTerm_FormAddPay').change(function() {

                var IdPayTerm_FormAddPay = $('#IdPayTerm_FormAddPay').val();
                var IdTrUpload_FormAddPay  = $('#IdTrUpload_FormAddPay').val();
                var IdSpkUpahHd_FormAddPayDetail  = $('#IdSpkUpahHd_FormAddPayDetail').val();
                var IdProject_FormAddPayDetail  = $('#IdProject_FormAddPayDetail').val();
                var DocToPay_FormAddPayDetail = $('#DocToPay_FormAddPayDetail').val();

                $("#loaderIcon-DetailNilaiInvAkhir").show();

                $.ajax({
                    type: 'POST',
                    url: 'Pages/Project/ProjectPurchaseOrder/Subcontractor/SubconPerProject/FinalSPk/Monitoring/Finance/UangMuka/DetailNilaiInv.php',
                    data: 'IdTrUpload_FormAddPay=' + IdTrUpload_FormAddPay + '&IdSpkUpahHd_FormAddPayDetail=' + IdSpkUpahHd_FormAddPayDetail + '&IdProject_FormAddPayDetail=' + IdProject_FormAddPayDetail + '&DocToPay_FormAddPayDetail=' + DocToPay_FormAddPayDetail  + '&IdPayTerm_FormAddPay=' + IdPayTerm_FormAddPay,
                    success: function(data) {

                        $("#DetailNilaiInvAkhir").html(data);
                        $("#loaderIcon-DetailNilaiInvAkhir").hide();
                    }
                });
            });
        });
    </script>
