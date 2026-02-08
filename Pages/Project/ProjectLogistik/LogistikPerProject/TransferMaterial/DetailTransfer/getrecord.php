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

//DETAIL BARANG

include('../../../../../../Connection/DbaConnection.php');
include('../../../../../../Library/inc.session.php');
include('../../../../../../Function/DateToIndo.php');
include('../../../../../../Function/Enkripsi/function.php');


date_default_timezone_set('Asia/Jakarta');


$IdMacHd_Detail = mysqli_real_escape_string($koneksi, trim($_POST['IdMacHd_Detail']));
$IdProject_Detail = mysqli_real_escape_string($koneksi, trim($_POST['IdProject_Detail'])); //from system
$IdProjectAsalBarang_Detail = mysqli_real_escape_string($koneksi, trim($_POST['IdProjectAsalBarang_Detail'])); //
$IdProjectTujuanBarang_Detail = mysqli_real_escape_string($koneksi, trim($_POST['IdProjectTujuanBarang_Detail']));

//echo 'IdMacHd_Detail = '.$IdMacHd_Detail.'<br>';
//echo 'IdProject_Detail system = '.$IdProject_Detail.'<br>';
//echo 'IdProjectAsalBarang_Detail = '.$IdProjectAsalBarang_Detail.'<br>';
//echo 'IdProjectTujuanBarang_Detail = '.$IdProjectTujuanBarang_Detail.'<br>';

//mengmabil data hd
$q16 = mysqli_query($koneksi, "SELECT
                                        StatusMacHd,
                                        KetMac
                                    FROM
                                        tr_mac_hd
                                    WHERE
                                        IdMacHd = '" . $IdMacHd_Detail . "'
    
                                ");
$data_q16 = mysqli_fetch_assoc($q16);
$StatusMacHd = $data_q16['StatusMacHd'];
$KetMac = $data_q16['KetMac'];

if ($StatusMacHd == 'a') {
    $StatusMacHd_Kata = '<i class="fa-solid fa-lock-open text-success"></i> Open';
} else if ($StatusMacHd == 'b') {
    $StatusMacHd_Kata = '<i class="fa-solid fa-lock-open text-warning"></i> Waiting for PM Approval (Origin/Pemilik Barang)';
} else if ($StatusMacHd == 'c') {
    $StatusMacHd_Kata = '<i class="fa-solid fa-lock-open text-warning"></i> Waiting for HO Approval';
} else if ($StatusMacHd == 'd') {
    $StatusMacHd_Kata = '<i class="fa-solid fa-lock-open text-warning"></i> Waiting for PM Approval(Destination/Gudang Tujuan)';
} else if ($StatusMacHd == 'e') {
    $StatusMacHd_Kata = '<i class="fa-solid fa-lock text-danger"></i> Transfer Completed';
}



//view data
$q15 = mysqli_query($koneksi, "SELECT
                                        tr_mac_dt.IdMacDt,
                                        tr_mac_dt.IdBarang,
                                        tr_mac_dt.Qty,
                                        ms_inventory_barang.NmBarang,
                                        ms_item_satuan.NmMsItemSat,
                                        ms_inventory_merek.NmMsMerek,
                                        tr_mac_dt.IdOwner
                                    FROM
                                        tr_mac_dt,
                                        ms_inventory_barang,
                                        ms_item_satuan,
                                        ms_inventory_merek
                                    WHERE
                                        tr_mac_dt.IdMacHd = '" . $IdMacHd_Detail . "' AND
                                        tr_mac_dt.IdBarang = ms_inventory_barang.IdBarang AND
                                        ms_inventory_barang.IdMsItemSat = ms_item_satuan.IdMsItemSat AND
                                        ms_inventory_barang.IdMsMerek = ms_inventory_merek.IdMsMerek 
                                    ORDER BY
                                        tr_mac_dt.IdMacDt DESC
                                ");

?>

<!-- detail -->
<div class="card card-outline card-warning">
    <div class="card-body">
        <table class="table  table-hover table-sm" id="tableId">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Item Code</th>
                    <th>Brand</th>
                    <th>Item Name</th>
                    <th>Owner</th>
                    <th>Uom</th>
                    <th class="text-right">Qty</th>
                    <th class="text-center">Action</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $no = 1;
                while ($data_q15 = mysqli_fetch_array($q15)) {
                    $IdMacDt = $data_q15['IdMacDt'];
                    $IdBarang = $data_q15['IdBarang'];
                    $Qty = $data_q15['Qty'];
                    $NmMsItemSat = $data_q15['NmMsItemSat'];
                    $NmMsMerek = $data_q15['NmMsMerek'];
                    $NmBarang = $data_q15['NmBarang'];
                    $IdOwner = $data_q15['IdOwner'];

                    $q600 = mysqli_query($koneksi, "SELECT
                                                        NmProject AS NmOwner
                                                    FROM
                                                        tr_project
                                                    WHERE
                                                        IdProject = '$IdOwner'
                                                    ");
                    $data_q600 = mysqli_fetch_assoc($q600);
                    $NmOwner = $data_q600['NmOwner'];





                ?>
                    <tr>
                        <td><?php echo $IdMacDt; ?></td>
                        <td><?php echo $IdBarang; ?></td>
                        <td><?php echo $NmMsMerek; ?></td>
                        <td><?php echo $NmBarang; ?></td>
                        <td><?php echo $IdOwner . '-' . $NmOwner; ?></td>
                        <td><?php echo $NmMsItemSat; ?></td>
                        <td class="text-right"><?php echo $Qty; ?></td>
                        <td class="text-center col-1">
                            <?php
                            if ($StatusMacHd == 'a') {
                                if ($IdProject_Detail == $IdProjectTujuanBarang_Detail) {
                                    if (in_array('75_y', $ValidasiInput)) {
                            ?>
                                        <a data-toggle="modal" data-target="#Form_Edit" onclick="EditRecord(<?php echo $no; ?>);" class="btn btn-warning btn-xs">Edit</a>
                                        <button class="btn btn-danger btn-xs" onclick="DeleteRecord(<?php echo $IdMacDt; ?>)">Del</button>
                                    <?php
                                    } else {
                                    ?>
                                        <button class="btn btn-warning btn-xs disabled">Edit</button>
                                        <button class="btn btn-danger btn-xs disabled">Del</button>
                                    <?php
                                    }
                                } else {
                                    ?>
                                    <button class="btn btn-warning btn-xs disabled">Edit</button>
                                    <button class="btn btn-danger btn-xs disabled">Del</button>
                                <?php
                                }
                            } else {
                                ?>
                                <button class="btn btn-warning btn-xs disabled">Edit</button>
                                <button class="btn btn-danger btn-xs disabled">Del</button>
                            <?php
                            }
                            ?>
                        </td>
                    </tr>

                    <input type="text" id="IdBarang_View-<?php echo $no; ?>" value="<?php echo $IdBarang; ?>" hidden readonly>
                    <input type="text" id="NmMsMerek_View-<?php echo $no; ?>" value="<?php echo $NmMsMerek; ?>" hidden readonly>
                    <input type="text" id="NmBarang_View-<?php echo $no; ?>" value="<?php echo $NmBarang; ?>" hidden readonly>
                    <input type="number" id="IdMacDt_View-<?php echo $no; ?>" value="<?php echo $IdMacDt; ?>" hidden readonly>
                    <input type="text" id="NmMsItemSat_View-<?php echo $no; ?>" value="<?php echo $NmMsItemSat; ?>" hidden readonly>
                    <input type="text" id="Qty_View-<?php echo $no; ?>" value="<?php echo $Qty; ?>" hidden readonly>
                <?php
                    $no++;
                }
                ?>
                <input type="text" id="IdMacHd_View" value="<?php echo $IdMacHd_Detail; ?>" hidden readonly>

            </tbody>
        </table>
    </div>
</div>

<div class="row">
    <div class="col-sm">
        <div class="card">
            <div class="card-body">
                <?php echo ucfirst($KetMac); ?>
            </div>
        </div>
    </div>
</div>

<!-- button -->
<div class="card card-outline card-danger ">
    <div class="card-header">
        <h3 class="card-title">Actions | <?php echo $StatusMacHd_Kata; ?></h3>
        <div class="card-tools">
            <button type="button" class="btn btn-tool" data-card-widget="collapse">
                <i class="fas fa-plus"></i>
            </button>

        </div>
    </div>
    <div class="card-body">
        <div class="row form-group">
            <div class="col-sm">
                <?php
                if ($StatusMacHd == 'a') {
                    if ($IdProject_Detail == $IdProjectTujuanBarang_Detail) {
                        if (in_array('75_y', $ValidasiInput)) {
                ?>
                            <form method="post" action="Pages/Project/ProjectLogistik/LogistikPerProject/TransferMaterial/DetailTransfer/DeleteAll.php" autocomplete="off">
                                <input type="text" value="<?php echo $IdMacHd_Detail; ?>" name="IdMacHd_DelAll" hidden>
                                <input type="number" value="<?php echo $IdProjectTujuanBarang_Detail; ?>" name="IdProject_DelAll" hidden>
                                <input type="submit" name="BttnDelAll" value="Delete All" class='btn btn-block btn-outline-danger btn-xs' onclick="return confirm('Apakah anda yakin akan menghapus semua data ini ?. Seluruh record yang terhubung dengan nomor document ini akan terhapus !');" />
                            </form>
                <?php
                        } else {
                            echo '<button type="button" class="btn btn-block btn-outline-danger btn-xs disabled">Delete</button>';
                        }
                    } else {
                        echo '<button type="button" class="btn btn-block btn-outline-danger btn-xs disabled">Delete</button>';
                    }
                } else {
                    echo '<button type="button" class="btn btn-block btn-outline-danger btn-xs disabled">Delete</button>';
                }
                ?>
            </div>
            <div class="col-sm">
                <?php
                if ($StatusMacHd == 'a') {
                    if ($IdProject_Detail == $IdProjectTujuanBarang_Detail) {
                        if (in_array('75_y', $ValidasiInput)) {
                            echo '<button type="button" class="btn btn-block btn-outline-warning btn-xs" onclick="ReqPosting()">Request Posting</button>';
                        } else {
                            echo '<button type="button" class="btn btn-block btn-outline-warning btn-xs disabled">Request Posting</button>';
                        }
                    } else {
                        echo '<button type="button" class="btn btn-block btn-outline-warning btn-xs disabled">Request Posting</button>';
                    }
                } else {
                    echo '<button type="button" class="btn btn-block btn-outline-warning btn-xs disabled">Request Posting</button>';
                }
                ?>
            </div>
            <div class="col-sm">
                <?php
                if ($StatusMacHd == 'b') {
                    if ($IdProject_Detail == $IdProjectAsalBarang_Detail) {
                        if (in_array('75_y', $ValidasiPost)) {
                            echo '<a data-toggle="modal" data-target="#Form_PmOriginApproval" onclick="PmOriginApproval();" class="btn btn-block btn-outline-success btn-xs">PM Approval</a>';
                        } else {
                            echo '<button type="button" class="btn btn-block btn-outline-success btn-xs disabled">PM Approval</button>';
                        }
                    } else {
                        echo '<button type="button" class="btn btn-block btn-outline-success btn-xs disabled">PM Approval</button>';
                    }
                } else {
                    echo '<button type="button" class="btn btn-block btn-outline-success btn-xs disabled">PM Approval</button>';
                }
                ?>
            </div>
            <div class="col-sm">
                <?php
                if ($StatusMacHd == 'c') {
                    if (in_array('75_y', $ValidasiApprove)) {
                        echo '<a data-toggle="modal" data-target="#Form_HoApproval" onclick="HoApproval();" class="btn btn-block btn-outline-info btn-xs">HO Approve</a>';
                    } else {
                        echo '<button type="button" class="btn btn-block btn-outline-info btn-xs disabled">HO Approve</button>';
                    }
                } else {
                    echo '<button type="button" class="btn btn-block btn-outline-info btn-xs disabled">HO Approve</button>';
                }
                ?>
            </div>
            <div class="col-sm">
                <?php
                if ($StatusMacHd == 'd') {
                    if ($IdProject_Detail == $IdProjectTujuanBarang_Detail) {
                        if (in_array('75_y', $ValidasiPost)) {
                            echo '<a data-toggle="modal" data-target="#Form_DestApproval" onclick="DestApproval();" class="btn btn-block btn-outline-success btn-xs">PM Approve</a>';
                        } else {
                            echo '<button type="button" class="btn btn-block btn-outline-success btn-xs disabled">PM Approve</button>';
                        }
                    } else {
                        echo '<button type="button" class="btn btn-block btn-outline-success btn-xs disabled">PM Approve</button>';
                    }
                } else {
                    echo '<button type="button" class="btn btn-block btn-outline-success btn-xs disabled">PM Approve</button>';
                }
                ?>
            </div>
        </div>

        <div class="row">

            <?php
            $aaLink = ('detail_1=' . $IdMacHd_Detail . '&detail_2=' . $IdProject_Detail . '&detail_3=' . $IdProjectTujuanBarang_Detail . '&detail_4=' . $IdProjectAsalBarang_Detail);
            if ($StatusMacHd == 'e') {
                echo '<div class="col"><a href="Pages/Project/ProjectLogistik/LogistikPerProject/TransferMaterial/Report/index?' . $aaLink . '" class="btn btn-secondary btn-solid btn-xs col-12" target="_blank">Packing List</a></div>';
                echo '<div class="col"><a href="Pages/Project/ProjectLogistik/LogistikPerProject/TransferMaterial/Report/indexTransferReport?' . $aaLink . '" class="btn btn-secondary btn-solid btn-xs col-12" target="_blank">Transfer Report</a></div>';
            }
            ?>

            <div class="col"> </div>
            <div class="col"> </div>
            <div class="col"> </div>
        </div>
    </div>
</div>




<!-- table properties -->
<script>
    $(function() {
        $('#tableId').DataTable({
            "paging": false,
            "lengthChange": true,
            "searching": true,
            "ordering": false,
            "info": false,
            "autoWidth": true,
            "responsive": false,
            "order": [
                [0, "desc"]
            ],
        });
    });
</script>


<!-- edit func -->
<script>
    function EditRecord(no) {
        $("#PesanError_Edit, #BtnReset_Edit, #Loading_Edit").hide();
        $("#ModalTitle_Edit").html("Edit");
        $('#Form_Edit').modal({
            backdrop: 'static',
            keyboard: false
        })

        var IdMacHd_View = $("#IdMacHd_View").val();
        $("#IdMacHd_Edit").val(IdMacHd_View).attr("readonly", "readonly");

        var IdBarang_View = $("#IdBarang_View-" + no).val();
        $("#IdBarang_Edit").val(IdBarang_View).attr("readonly", "readonly");

        var NmMsMerek_View = $("#NmMsMerek_View-" + no).val();
        $("#NmMsMerek_Edit").val(NmMsMerek_View).attr("readonly", "readonly");

        var NmBarang_View = $("#NmBarang_View-" + no).val();
        $("#NmBarang_Edit").val(NmBarang_View).attr("readonly", "readonly");

        var IdMacDt_View = $("#IdMacDt_View-" + no).val();
        $("#IdMacDt_Edit").val(IdMacDt_View).attr("readonly", "readonly");

        var NmMsItemSat_View = $("#NmMsItemSat_View-" + no).val();
        $("#NmMsItemSat_Edit").val(NmMsItemSat_View).attr("readonly", "readonly");

        var Qty_View = $("#Qty_View-" + no).val();
        $("#Qty_Edit").val(Qty_View);


    }
</script>