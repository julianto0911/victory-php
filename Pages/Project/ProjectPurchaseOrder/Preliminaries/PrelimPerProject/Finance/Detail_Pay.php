<?php session_start(); ?>
<div id="DetailPay_Div">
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

    include('../../../../../../Connection/DbaConnection.php');
    include('../../../../../../Library/inc.session.php');
    include('../../../../../../Function/DateToIndo.php');
    include('../../../../../../Function/TglMysql_Vuk.php');
    include('../../../../../../Function/Enkripsi/function.php');
    include('../../../../../../Function/DatePendek.php');
    include('../../../../../../Function/CompressImage.php');

    date_default_timezone_set('Asia/Jakarta');
    

    $TypePayment = mysqli_real_escape_string($koneksi, trim($_POST['TypePayment']));
    $IdProjectDefault_FormAddPay = mysqli_real_escape_string($koneksi, trim($_POST['IdProjectDefault_FormAddPay']));
    $IdTaskHd_FormAddPay = mysqli_real_escape_string($koneksi, trim($_POST['IdTaskHd_FormAddPay']));

    //echo 'TypePayment = ' . $TypePayment . '<br>';
    //echo 'IdProjectDefault_FormAddPay = ' . $IdProjectDefault_FormAddPay . '<br>';
    //echo 'IdTaskHd_FormAddPay = ' . $IdTaskHd_FormAddPay . '<br>';

    //TOPUP
    if ($TypePayment == 1) {
        //==== mengambil no transaksi dari tr_task_hd
        $q1 = mysqli_query($koneksi, "SELECT
                                        NoTransaksi
                                        FROM
                                        tr_task_hd
                                        WHERE
                                        IdTaskHd = '" . $IdTaskHd_FormAddPay . "' AND
                                        IdProject = '" . $IdProjectDefault_FormAddPay . "' AND
                                        StatusTaskHd = 'a' AND
                                        ManualTask = 'y' AND
                                        Keywords = 'TOPUP'
                                    ");
        $data_q1 = mysqli_fetch_assoc($q1);
        $adaQ1 = mysqli_num_rows($q1);
        $NoTransaksi = $data_q1['NoTransaksi'];

        //==== mengambil nilai besar 
        $q2 = mysqli_query($koneksi, "SELECT
                                        TotalReim
                                    FROM
                                        tr_prelim_request_hd
                                    WHERE
                                        IdPrelimReqHd  = '" . $NoTransaksi . "' AND
                                        IdProject = '" . $IdProjectDefault_FormAddPay . "' AND
                                        KdMsCoaProjectHd = 1 AND
                                        StatusPrelimReqHd = 'b' AND
                                        Tipe = 1
                                    ");
        $data_q2 = mysqli_fetch_assoc($q2);
        $TotalReim = $data_q2['TotalReim'];

        if ($adaQ1 == 0) {
            echo 'No Data';
        } else {
    ?>
            <div class="row">
                <div class="col-sm">
                    <div class="form-group">
                        <input type="text" class="form-control form-control-sm text-center" id="NoTransaksi_FormAddPay" value="<?php echo $NoTransaksi; ?>" readonly>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-sm">
                    <div class="form-group">
                        <input type="text" class="form-control text-center" id="JumlahTopup" placeholder="TopUp Amount" value="<?php echo number_format($TotalReim, 0, ',', '.'); ?>" readonly>
                    </div>
                </div>
                <div class="col-sm">
                    <div class="form-group">
                        <select class="form-control text-center" id="IdSumberDana" name="IdSumberDana" required>
                            <option value="" selected disabled>To</option>
                            <option value="cash">Cash</option>
                            <option value="bank">Bank</option>
                        </select>
                    </div>
                </div>
                <div class="col-sm">
                    <div class="form-group">
                        <select class="form-control text-center" name="IdSumberDanaDetail" id="IdSumberDanaDetail">
                            <option value="">To</option>
                        </select>
                    </div>
                </div>

                <input type="number" id="IdProjectDefault" value="<?php echo $IdProjectDefault_FormAddPay; ?>" hidden readonly>

                <!-- ajax chain combo pph-->
                <script type="text/javascript">
                    $("#IdSumberDana").change(function() {
                        var IdSumberDana = $("#IdSumberDana").val();
                        var IdProjectDefault = $("#IdProjectDefault").val();
                        $.ajax({
                            type: 'POST',
                            url: "Pages/Project/ProjectPurchaseOrder/Preliminaries/PrelimPerProject/Finance/Detail_SumberDana.php",
                            data: {
                                c_IdSumberDana: IdSumberDana,
                                c_IdProject: IdProjectDefault,
                            },
                            cache: false,
                            success: function(msg) {
                                $("#IdSumberDanaDetail").html(msg);
                            }
                        });
                    });
                </script>
            </div>
        <?php
        }
    }

    //REIMBURSEMENT
    else if ($TypePayment == 2) {
        $q1 = mysqli_query($koneksi, "SELECT
                                            NoTransaksi
                                        FROM
                                            tr_task_hd
                                        WHERE
                                            IdTaskHd = '" . $IdTaskHd_FormAddPay . "' AND
                                            IdProject = '" . $IdProjectDefault_FormAddPay . "' AND
                                            StatusTaskHd = 'a' AND
                                            ManualTask = 'y' AND
                                            Keywords = 'REIM'
                                    ");

        $data_q1 = mysqli_fetch_assoc($q1);
        $adaQ1 = mysqli_num_rows($q1);
        $NoTransaksi = $data_q1['NoTransaksi'];

        if ($adaQ1 == 0) {
            echo 'No Data';
        } else {
            //==== mengambil nilai besar 
            $q2 = mysqli_query($koneksi, "SELECT
                                                TotalReim
                                            FROM
                                                tr_prelim_request_hd
                                            WHERE
                                                IdPrelimReqHd  = '" . $NoTransaksi . "' AND
                                                IdProject = '" . $IdProjectDefault_FormAddPay . "' AND
                                                KdMsCoaProjectHd = 1 AND
                                                StatusPrelimReqHd = 'b' AND
                                                Tipe = 2
                                            ");
            $data_q2 = mysqli_fetch_assoc($q2);
            $TotalReim = $data_q2['TotalReim'];
        ?>
            <div class="row">
                <div class="col-sm">
                    <div class="form-group">
                        <input type="text" class="form-control form-control-sm text-center" id="NoTransaksi_FormAddPay" value="<?php echo $NoTransaksi; ?>" readonly>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-sm">
                    <table class="table table-sm table-hover">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>ID</th>
                                <th>Date</th>
                                <th class="text-right">Amount</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $no = 1;
                            $q3 = mysqli_query($koneksi, "SELECT
                                                            IdPrelimTgl,
                                                            TglDoc,
                                                            TotalRupiahPengajuan
                                                        FROM
                                                            tr_prelim
                                                        WHERE
                                                            IdProject = '" . $IdProjectDefault_FormAddPay . "' AND
                                                            StatusTrPrelim = 'g' AND
                                                            IdPrelimReqHd = '" . $NoTransaksi . "'
                                                    ");
                            while ($data_q3 = mysqli_fetch_assoc($q3)) {
                                $IdPrelimTgl = $data_q3['IdPrelimTgl'];
                                $TglDoc = $data_q3['TglDoc'];
                                $TotalRupiahPengajuan = $data_q3['TotalRupiahPengajuan'];
                            ?>
                                <tr>
                                    <td><?php echo $no; ?></td>
                                    <td><?php echo $IdPrelimTgl; ?></td>
                                    <td><?php echo DateToIndo($TglDoc); ?></td>
                                    <td class="text-right"><?php echo number_format($TotalRupiahPengajuan, 0, ',', '.'); ?></td>
                                </tr>
                            <?php
                                $no++;
                            }
                            ?>
                        </tbody>
                        <tfoot>
                            <tr>
                                <th colspan="3">TOTAL PAY</th>
                                <th class="text-right"><?php echo number_format($TotalReim, 0, ',', '.'); ?></th>
                            </tr>
                        </tfoot>

                    </table>
                </div>
            </div>
            <div class="row">
                <div class="col-sm">
                    <div class="form-group">
                        <input type="text" class="form-control text-center" id="JumlahTopup" placeholder="TopUp Amount" value="<?php echo number_format($TotalReim, 0, ',', '.'); ?>" readonly>
                    </div>
                </div>
                <div class="col-sm">
                    <div class="form-group">
                        <select class="form-control text-center" id="IdSumberDana" name="IdSumberDana" required>
                            <option value="" selected disabled>To</option>
                            <option value="cash">Cash</option>
                            <!--<option value="bank">Bank</option> -->
                        </select>
                    </div>
                </div>
                <div class="col-sm">
                    <div class="form-group">
                        <select class="form-control text-center" name="IdSumberDanaDetail" id="IdSumberDanaDetail">
                            <option value="">To</option>
                        </select>
                    </div>
                </div>

                <input type="number" id="IdProjectDefault" value="<?php echo $IdProjectDefault_FormAddPay; ?>" hidden readonly>

                <!-- ajax chain combo pph-->
                <script type="text/javascript">
                    $("#IdSumberDana").change(function() {
                        var IdSumberDana = $("#IdSumberDana").val();
                        var IdProjectDefault = $("#IdProjectDefault").val();
                        $.ajax({
                            type: 'POST',
                            url: "Pages/Project/ProjectPurchaseOrder/Preliminaries/PrelimPerProject/Finance/Detail_SumberDana.php",
                            data: {
                                c_IdSumberDana: IdSumberDana,
                                c_IdProject: IdProjectDefault,
                            },
                            cache: false,
                            success: function(msg) {
                                $("#IdSumberDanaDetail").html(msg);
                            }
                        });
                    });
                </script>
            </div>





    <?php

        }
    }





    ?>