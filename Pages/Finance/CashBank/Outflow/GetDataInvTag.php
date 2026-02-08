<?php session_start(); ?>
<div id="VoucherDetail">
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

    $IdProjectAccess = $_SESSION['IdProjectAccess'];
    $MyIdDivision = $_SESSION['MyIdDivision'];
    $IdUserLevel = $_SESSION['IdUserLevel'];
    $MyIdJabatan  = $IdUserLevel;

    include('../../../../Connection/DbaConnection.php');
    include('../../../../Library/inc.session.php');
    include('../../../../Function/DateToIndo.php');
    include('../../../../Function/TglMysql_Vuk.php'); 
    include('../../../../Function/DatePendek.php');

    date_default_timezone_set('Asia/Jakarta');
    

    $IdNcbHd = mysqli_real_escape_string($koneksi, trim($_POST['IdNcbHd']));
    $StatusNcbHd_Index = mysqli_real_escape_string($koneksi, trim($_POST['StatusNcbHd_Index']));


    $q5 = mysqli_query($koneksi, "SELECT
                                        tr_ncb_hd.IdSupplier AS IdSupplierDetail
                                    from
                                        tr_ncb_hd
                                    WHERE
                                        tr_ncb_hd.IdNcbHd = '$IdNcbHd'
                                ");
    $data_q5 = mysqli_fetch_assoc($q5);
    $IdSupplierDetail = $data_q5['IdSupplierDetail'];

    if (is_numeric($IdSupplierDetail)) {
        //echo 'Num';
        $q24 = mysqli_query($koneksi, "SELECT
                                        NmSupplier
                                    FROM
                                        ms_supplier
                                    WHERE
                                        IdSupplier = '$IdSupplierDetail'
                                    ");
    } else {
        //echo 'mix';
        $q24 = mysqli_query($koneksi, "SELECT
                                        NmMandor AS NmSupplier
                                    FROM
                                        ms_mandor
                                    WHERE
                                        IdMandor = '$IdSupplierDetail'
                                    ");
    }

    $data_q24 = mysqli_fetch_assoc($q24);
    $NmSupplierDetail = $data_q24['NmSupplier'];



    //echo 'IdNcbHd = ' . $IdNcbHd . '<br>';
    //echo 'StatusNcbHd_Index = ' . $StatusNcbHd_Index . '<br>';




    ?>

    <div class="card  card-outline card-danger">
        <div class="card-header">
            <h3 class="card-title text-sm">Expenses Detail</h3>
            <div class="card-tools">
                <button type="button" class="btn btn-tool" data-card-widget="maximize">
                    <i class="fas fa-expand fa-xs"></i>
                </button>
                <button type="button" class="btn btn-tool" data-card-widget="collapse">
                    <i class="fas fa-minus fa-xs"></i>
                </button>
                <button type="button" class="btn btn-tool" data-card-widget="remove">
                    <i class="fas fa-times fa-xs"></i>
                </button>
            </div>
        </div>


        <div class="card-body">
            <div class="row">
                <div class="col-sm">
                    <h5 class="text-warning"><?php echo $NmSupplierDetail; ?></h5>
                </div>
            </div>

            <div class="row">
                <div class="col-sm">
                    <table class="table table-sm table-hover" style="width:100%">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Inv No</th>
                                <th>Inv Date</th>
                                <th>Inv Due Date</th>
                                <th>Description</th>
                                <th>Project</th>
                                <th>Account</th>
                                <th class="text-right">Amount</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $no = 1;
                            $Gt_all = 0;
                            $q1 = mysqli_query($koneksi, "SELECT
                                                                tr_ncb_dt.IdNcbDt,
                                                                tr_ncb_dt.TipeTrans,
                                                                tr_ncb_dt.NoDetailTrans,
                                                                tr_ncb_dt.KdCoaDetail,
                                                                mscoa4_detail.NmCoaDetail,
                                                                tr_ncb_dt.e_KetNcbDt,
                                                                tr_ncb_dt.e_InvDate,
                                                                tr_ncb_dt.e_IdProject,
                                                                tr_ncb_dt.e_amount
                                                            FROM
                                                                tr_ncb_dt,
                                                                mscoa4_detail
                                                            WHERE
                                                                tr_ncb_dt.IdNcbHd = '$IdNcbHd' AND
                                                                mscoa4_detail.KdCoaDetail = tr_ncb_dt.KdCoaDetail
                                                            ");
                            while ($data_q1 = mysqli_fetch_assoc($q1)) {
                                $IdNcbDt = $data_q1['IdNcbDt'];
                                $TipeTrans  = $data_q1['TipeTrans'];
                                $NoDetailTrans  = $data_q1['NoDetailTrans']; //IdFinInvTag for vendor bills

                                $KdCoaDetail = $data_q1['KdCoaDetail'];
                                $NmCoaDetail = $data_q1['NmCoaDetail'];



                                //EXPENSES
                                if ($TipeTrans == 'E') {
                                    $InvNo = $NoDetailTrans;
                                    $NmSupplier = $data_q1['e_KetNcbDt'];
                                    $InvDate = $data_q1['e_InvDate'];
                                    $InvDueDate = $InvDate;

                                    $e_IdProject = $data_q1['e_IdProject'];
                                    $IdProject = $e_IdProject;

                                    $q4 = mysqli_query($koneksi, "SELECT
                                                                        NmProject AS e_NmProject
                                                                    FROM
                                                                        tr_project
                                                                    WHERE
                                                                        IdProject = '$IdProject'
                                                                ");
                                    $data_q4 = mysqli_fetch_assoc($q4);
                                    $NmProject = $data_q4['e_NmProject'];

                                    $e_amount = $data_q1['e_amount'];
                                    $TotalInv = $e_amount;
                                }

                                $Gt_all = $Gt_all + $TotalInv;


                            ?>

                                <tr>
                                    <td><?php echo $no; ?></td>
                                    <td><?php echo $InvNo ?></td>
                                    <td><?php echo datetoindo($InvDate) ?></td>
                                    <td><?php echo datetoindo($InvDueDate) ?></td>
                                    <td><?php echo $NmSupplier ?></td>
                                    <td><?php echo '#' . $IdProject . ' - ' . $NmProject ?></td>
                                    <td><?php echo $KdCoaDetail . ' - ' . $NmCoaDetail ?></td>
                                    <td class="text-right"><?php echo number_format($TotalInv, 2, ',', '.'); ?></td>
                                    <td class="text-right">
                                        <?php
                                        if ($StatusNcbHd_Index == 'a' or $StatusNcbHd_Index == 'g') {
                                            echo '<a class="btn btn-danger btn-xs" id="DelDetail-' . $no . '"><i class="fa-regular fa-trash-can"></i></a>';
                                        }
                                        ?>
                                    </td>
                                </tr>

                                <input type="text" id="NoDetailTrans_view-<?php echo $no; ?>" value="<?php echo $NoDetailTrans; ?>" readonly hidden>
                                <input type="text" id="TipeTrans_view-<?php echo $no; ?>" value="<?php echo $TipeTrans; ?>" readonly hidden>
                                <input type="number" id="IdNcbDt_view-<?php echo $no; ?>" value="<?php echo $IdNcbDt; ?>" readonly hidden>


                                <!-- delete detail -->
                                <script>
                                    $(document).ready(function() {
                                        $('#DelDetail-<?php echo $no; ?>').click(function() {
                                            var conf = confirm('are you sure want to delete this data?');
                                            var NoDetailTrans = $('#NoDetailTrans_view-<?php echo $no; ?>').val();
                                            var TipeTrans = $('#TipeTrans_view-<?php echo $no; ?>').val();
                                            var IdNcbDt = $('#IdNcbDt_view-<?php echo $no; ?>').val();
                                            var IdNcbHd = $('#IdNcbHd').val();

                                            if (conf) {
                                                if (NoDetailTrans == '') {
                                                    $('#alert').html('<div class="text-danger">Data boleh kosong</div><br>');
                                                } else {
                                                    $.ajax({
                                                        type: 'post',
                                                        url: 'Pages/Finance/CashBank/Outflow/controllers/inventory_tag_controller.php',
                                                        data: {
                                                            action: 'delete',
                                                            c_NoDetailTrans: NoDetailTrans,
                                                            c_TipeTrans: TipeTrans,
                                                            c_IdNcbDt: IdNcbDt,
                                                            c_IdNcbHd: IdNcbHd,
                                                        },
                                                        success: function(data) {
                                                            if (data == 'kosong') {
                                                                $('#alertPilih').html('<div class="text-danger"><i class="fa-solid fa-square-xmark"></i> FAILED (Empty Data !)</div><br>');
                                                            } else if (data == 'true') {
                                                                FetchRecord();
                                                                $('#alertPilih').html('<div class="text-success"><i class="fa-solid fa-square-check"></i> Delete Data success</div><br>');
                                                            } else if (data == 'StatusHdBerubah') {
                                                                $('#alertPilih').html('<div class="text-danger"><i class="fa-solid fa-square-xmark"></i> FAILED (Status transaksi berubah)</div><br>');
                                                            } else {
                                                                $('#alertPilih').html('<div class="text-danger">Add Data Failed</div><br>');
                                                            }

                                                            $("#BtnReset_AddDetail").click();
                                                        }
                                                    });


                                                    //
                                                }
                                            }
                                        });
                                    });
                                </script>
                            <?php
                                $no++;
                            }
                            ?>
                        </tbody>
                        <tfoot>
                            <tr>
                                <th colspan="7">TOTAL</th>
                                <th class="text-right"><?php echo number_format($Gt_all, 2, ',', '.'); ?></th>
                                <th></th>
                            </tr>
                        </tfoot>
                        <input type="number" id="TotalNcbHdSatuan" name="TotalNcbHdSatuan" value="<?php echo $Gt_all; ?>" readonly hidden>
                        <input type="text" id="IdSupplier" name="IdSupplier" value="<?php echo $IdSupplierDetail; ?>" readonly hidden>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>