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
    

    $IdTrUpload_FormAddPay = mysqli_real_escape_string($koneksi, trim($_POST['IdTrUpload_FormAddPay'])); 
    $IdSpkUpahHd_FormAddPayDetail = mysqli_real_escape_string($koneksi, trim($_POST['IdSpkUpahHd_FormAddPayDetail'])); 
    $IdProject_FormAddPayDetail = mysqli_real_escape_string($koneksi, trim($_POST['IdProject_FormAddPayDetail'])); 
    $DocToPay_FormAddPayDetail  = mysqli_real_escape_string($koneksi, trim($_POST['DocToPay_FormAddPayDetail'])); 
    $IdTaskHd_FormAddPay  = mysqli_real_escape_string($koneksi, trim($_POST['IdTaskHd_FormAddPay'])); 


    //echo 'IdTaskHd_FormAddPay = '.$IdTaskHd_FormAddPay;

    //menga,mbil foto dan lokasi tr_transaksi_upload
    $q104 = mysqli_query($koneksi,"SELECT
                                        NmFile,
                                        FileLokasi
                                    FROM
                                        tr_transaksi_upload
                                    WHERE
                                        IdTrUpload = '".$IdTrUpload_FormAddPay."'
                                ");
    $data_q104 = mysqli_fetch_assoc($q104);
    $NmFile = $data_q104['NmFile'];
    $FileLokasi = $data_q104['FileLokasi'];

    $FileExt = pathinfo($NmFile, PATHINFO_EXTENSION);


    //mengambil tanggal task
    $q1042 = mysqli_query($koneksi,"SELECT
                                        InputDate as TglTask
                                    from
                                        tr_task_hd
                                    WHERE
                                        IdTaskHd  = '".$IdTaskHd_FormAddPay."'
                                ");
    $data_q1042 = mysqli_fetch_assoc($q1042);
    $TglTask = $data_q1042['TglTask'];
    $TglSchInv =  date('Y-m-d',strtotime($DocToPay_FormAddPayDetail.' day',strtotime($TglTask)));

   

    //echo 'TglTask = '.$TglTask.'<br>';
    //echo 'DocToPay_FormAddPayDetail = '.$DocToPay_FormAddPayDetail.'<br>';
    //echo 'TglSchInv = '.$TglSchInv.'<br>';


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
                            <label class="text-muted">Inv No</label>
                            <input type="text" id="InvNo_FormPay" class="form-control form-control-sm">
                        </div>
                    </div>
                    <div class="col-sm">
                        <div class="form-group">
                            <label class="text-muted">Inv Date</label>
                                <div class="input-group date" id="InvDate" data-target-input="nearest" >
                                    <input type="text" class="form-control datepicker-input form-control-sm" data-target="#InvDate" id="InvDate_FormPay" placeholder="Tanggal Invoice"/>
                                    <div class="input-group-append" data-target="#InvDate" data-toggle="datetimepicker">
                                        <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                    </div>
                                </div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-sm">
                        <div class="form-group">
                            <label class="text-muted">Inv Due Date</label>
                                <div class="input-group date" id="InvDueDate" data-target-input="nearest" >
                                    <input type="text" class="form-control datepicker-input form-control-sm" data-target="#InvDueDate" id="InvDueDate_FormPay" placeholder="Tanggal Jatuh Tempo Inv"/>
                                    <div class="input-group-append" data-target="#InvDueDate" data-toggle="datetimepicker">
                                        <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                    </div>
                                </div>
                        </div>
                    </div>
                    <div class="col-sm">
                        <div class="form-group">
                            <label class="text-muted">Payment Schedule (task + <?php echo $DocToPay_FormAddPayDetail.' hari ).'; ?></label>
                                <div class="input-group date" id="DatePaySchedule" data-target-input="nearest" >
                                    <input type="text" class="form-control datepicker-input form-control-sm" data-target="#DatePaySchedule" id="DatePaySchedule_FormPay" placeholder="Tanggal rencana bayar" value="<?php echo DatePendek($TglSchInv); ?>"/>
                                    <div class="input-group-append" data-target="#DatePaySchedule" data-toggle="datetimepicker">
                                        <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                    </div>
                                </div>
                        </div>
                    </div>
                </div>

                <br>

                <div class="row">
                    <div class="col-sm text-center">
                        <div class="form-group">
                            <label class="text-muted">Please select your down payment term ( this value was set on the vendor comparasion )</label>
                            <select class="form-control form-control-sm text-center"  id="IdPayTerm_FormAddPay" required>  
                                <option value="" selected disabled>Choose One</option>
                                    <?php
                                        $q1041 = mysqli_query($koneksi, "SELECT 
                                                                            IdPayTerm, 
                                                                            PersenPay,
                                                                            NmTerm
                                                                        FROM 
                                                                            tr_subkon_pay_term
                                                                        WHERE
                                                                            IdSpkSubkonHd = '".$IdSpkUpahHd_FormAddPayDetail."' AND
                                                                            TypePay = 'a'
                                                                    ");

                                            while ($data_q1041 = mysqli_fetch_array($q1041)) {
                                                $IdPayTerm = $data_q1041['IdPayTerm'];
                                                $PersenPay = $data_q1041['PersenPay'];
                                                $NmTerm = $data_q1041['NmTerm'];
                                                ?>
                                                    <option value='<?php echo $IdPayTerm; ?>,<?php echo $PersenPay; ?>' ><?php echo $NmTerm.' - '.$PersenPay.' %'; ?></option>
                                                <?php
                                            }
                                    ?>
                            </select>
                        </div>
                    </div>
                </div>

                <span id="DetailNilaiInvAkhir"></span> 
                <img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" height='30px' width='60px' id="loaderIcon-DetailNilaiInvAkhir" style="display:none" />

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
