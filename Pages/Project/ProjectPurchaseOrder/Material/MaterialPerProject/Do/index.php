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

include('../../../../../../Connection/DbaConnection.php');
include('../../../../../../Library/inc.session.php');
include('../../../../../../Function/DateToIndo.php');
include('../../../../../../Function/Enkripsi/function.php');
include('../../../../../../Function/DateTigaDigit.php');
include('../../../../../../Function/DatePendek.php');

date_default_timezone_set('Asia/Jakarta');


$DoStatus = $_POST['Do'] ?? [];
$IdProject = $_POST['a_IdProject'];


if (!empty($DoStatus)) {
    // ubah array jadi string '1','2','3'
    $inList = "'" . implode("','", $DoStatus) . "'";

    // jadikan format SQL
    $sqlIn = "IN($inList)";

?>

    <div class="row">
        <div class="col-sm">
            <?php
            //echo 'TglTerakhir2 = '.$TglTerakhir.'<br>';
            $q1 = mysqli_query($koneksi, "SELECT
                                            tr_po_request_dt.IdPoReqDt,
                                            tr_po_request_dt.TglPoReq,
                                            tr_po_request_dt.TglPasangPoReq,
                                            tr_po_request_dt.IdBarang,
                                            tr_po_request_dt.QtyPoReq,
                                            tr_po_request_dt.KetPoReq,
                                            tr_po_request_dt.StatusPoReq,
                                            ms_inventory_barang.NmBarang,
                                            ms_inventory_merek.NmMsMerek,
                                            ms_item_satuan.NmMsItemSat,
                                            tr_po_request_dt.KdMsCoaProjectHd,
                                            ms_inventory_barang.IdMsMerek,
                                            ms_item_satuan.IdMsItemSat,
                                            tr_po_request_dt.QtySupply,
                                            ms_inventory_barang.KetBarang,
                                            tr_po_request_dt.LastMsg,
                                            ms_inventory_barang.KdMsCoaProjectDt,
                                            ms_coa_project_dt.NmMsCoaProjectDt
                                        FROM
                                            tr_po_request_dt,
                                            ms_inventory_barang,
                                            ms_inventory_merek,
                                            ms_item_satuan,
                                            ms_coa_project_dt
                                        WHERE
                                            tr_po_request_dt.IdProject = '" . $IdProject . "' AND
                                            tr_po_request_dt.StatusPoReq $sqlIn AND
                                            tr_po_request_dt.IdBarang = ms_inventory_barang.IdBarang AND
                                            ms_inventory_barang.IdMsMerek = ms_inventory_merek.IdMsMerek AND
                                            ms_inventory_barang.IdMsItemSat =  ms_item_satuan.IdMsItemSat AND
                                            ms_inventory_barang.KdMsCoaProjectDt = ms_coa_project_dt.KdMsCoaProjectDt
                                        ORDER BY 
                                            tr_po_request_dt.StatusPoReq ASC
                                ");
            $AdaQ1 = mysqli_num_rows($q1);

            if (!in_array('9_y', $ValidasiAccess)) {
                echo '<i class="fa-solid fa-eye-low-vision"></i> You dont have permission to access this menu';
            } else {
                if ($AdaQ1 == 0) {
                    echo 'No Data';
                } else {

            ?>

                    <table id="TableId-Material" class="table  table-hover table-sm" style="width: 100%;">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Item Code</th>
                                <th>Brand</th>
                                <th>Item Name</th>
                                <th>Item Desc</th>
                                <th>Coa</th>
                                <th>Order</th>
                                <th>Install</th>
                                <th class="text-right">Qty</th>
                                <th>Uom</th>
                                <th>Description</th>
                                <th>Status</th>
                                <th>System</th>
                                <th class='text-center'>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $no = 1;

                            while ($data_q1 = mysqli_fetch_assoc($q1)) {
                                $IdPoReqDt = $data_q1['IdPoReqDt'];

                                $TglPoReq = $data_q1['TglPoReq'];
                                $TglPasangPoReq = $data_q1['TglPasangPoReq'];
                                $IdBarang = $data_q1['IdBarang'];

                                $KetPoReq = $data_q1['KetPoReq'];
                                $StatusPoReq = $data_q1['StatusPoReq'];

                                $NmBarang = $data_q1['NmBarang'];
                                $NmMsMerek  = $data_q1['NmMsMerek'];

                                $QtySupply = $data_q1['QtySupply'];


                                $KetBarang = $data_q1['KetBarang'];

                                $LastMsg = $data_q1['LastMsg'];

                                $KdMsCoaProjectDt = $data_q1['KdMsCoaProjectDt'];
                                $NmMsCoaProjectDt = $data_q1['NmMsCoaProjectDt'];
                                //ini belum dii echo


                                //nama supplier
                                if ($StatusPoReq != 'a' or $StatusPoReq != 'b') {
                                    //cek order ke mana
                                    $q2 = mysqli_query($koneksi, "SELECT
                                                                    ms_supplier.NmSupplier,
                                                                    tr_po_hd.IdPoHd AS IdPoHdKet
                                                                FROM
                                                                    tr_po_dt,
                                                                    tr_po_hd,
                                                                    ms_supplier
                                                                WHERE
                                                                    tr_po_dt.IdPoReqDt = '" . $IdPoReqDt . "' AND
                                                                    tr_po_dt.IdPoHd = tr_po_hd.IdPoHd AND
                                                                    tr_po_hd.IdSupplier = ms_supplier.IdSupplier 
                                                                ");
                                    $data_q2 = mysqli_fetch_array($q2);
                                    $NmSupplier = $data_q2['NmSupplier'];
                                    $IdPoHdKet = $data_q2['IdPoHdKet'];
                                }

                                $NmMsItemSat = $data_q1['NmMsItemSat'];
                                $KdMsCoaProjectHd = $data_q1['KdMsCoaProjectHd'];
                                $IdMsMerek = $data_q1['IdMsMerek'];
                                $IdMsItemSat = $data_q1['IdMsItemSat'];

                                //QtyPoReq pembulatan
                                $QtyPoReq_Awal = $data_q1['QtyPoReq'];
                                if (strpos($QtyPoReq_Awal, ".") !== false) {
                                    // Is float
                                    $decimals_QtyPoReq = strlen($QtyPoReq_Awal) - (strpos($QtyPoReq_Awal, ".") + 1);
                                } else {
                                    // Is integer == no decimals
                                    $decimals_QtyPoReq = 0;
                                }

                                $QtyPoReq =  number_format($QtyPoReq_Awal, $decimals_QtyPoReq, ',', '.');
                                //$QtyPoReq =  number_format($QtyPoReq_Awal, $decimals_QtyPoReq, '.', ',');

                                $RasioTerima = ($QtySupply / $QtyPoReq_Awal) * 100;

                                if ($RasioTerima < 100) {
                                    $TampilTerima = '<span class="badge badge-danger text-sm">P</span> ' . $QtySupply . ' of ' . $QtyPoReq_Awal;
                                } else {
                                    $TampilTerima = '<span class="badge badge-success text-sm">M</span> ' . $QtySupply . ' of ' . $QtyPoReq_Awal;
                                }


                                if ($StatusPoReq == 'h') {
                                    $StatusPoReq_Tampil = '<i class="fa-solid fa-lock-open text-success"></i> Open';
                                } else if ($StatusPoReq == 'a') {
                                    $StatusPoReq_Tampil = '<i class="fa-solid fa-lock-open text-success"></i>  Wait PM Approval';
                                } else if ($StatusPoReq == 'b') {
                                    $StatusPoReq_Tampil = '<i class="fa-solid fa-lock text-danger"></i>   Sedang diproses HO';
                                } else if ($StatusPoReq == 'c') {
                                    $StatusPoReq_Tampil = '<i class="fa-solid fa-lock text-danger"></i>    Sedang diorder HO';
                                } else if ($StatusPoReq == 'd') {
                                    $StatusPoReq_Tampil = '<i class="fa-solid fa-lock text-danger"></i>     Diterima Logistik';
                                } else if ($StatusPoReq == 'f') {
                                    $StatusPoReq_Tampil = '<i class="fa-solid fa-lock text-danger"></i>      Diterima Logistik';
                                } else if ($StatusPoReq == 'g') {
                                    $StatusPoReq_Tampil = '<i class="fa-solid fa-lock text-danger"></i>       Pengajuan Closing';
                                }


                            ?>
                                <tr>
                                    <td><?php echo $IdPoReqDt; ?></td>
                                    <td><?php echo $IdBarang; ?></td>
                                    <td><?php echo $NmMsMerek; ?></td>
                                    <td><?php echo $NmBarang; ?></td>
                                    <td><?php echo $KetBarang; ?></td>
                                    <td><?php echo $KdMsCoaProjectDt . ' - ' . $NmMsCoaProjectDt; ?></td>
                                    <td>
                                        <quote class="text-secondary" hidden> <?php echo $TglPoReq; ?></quote>
                                        <?php echo datetoindo($TglPoReq); ?>
                                    </td>
                                    <td>
                                        <quote class="text-secondary" hidden> <?php echo $TglPasangPoReq; ?></quote>
                                        <?php echo datetoindo($TglPasangPoReq); ?>
                                    </td>
                                    <td class="text-right"><?php echo $QtyPoReq; ?></td>
                                    <td><?php echo $NmMsItemSat; ?></td>
                                    <td><?php echo $KetPoReq; ?></td>
                                    <td>
                                        <?php echo $StatusPoReq_Tampil; ?><br>

                                        <?php
                                        if ($StatusPoReq != 'a' and $StatusPoReq != 'b' and $StatusPoReq != 'h' and $StatusPoReq != 'c') {
                                            echo $TampilTerima;
                                        }
                                        ?>
                                    </td>
                                    <td>
                                        <?php
                                        if ($LastMsg) {
                                            echo '<i class="fa-regular fa-lightbulb text-danger"></i> ' . $LastMsg;
                                        }


                                        if ($StatusPoReq == 'c' or $StatusPoReq == 'f') {
                                        ?>
                                            <i class="fa-solid fa-cart-shopping text-danger"></i> <?php echo $NmSupplier; ?> <br>
                                            <i class="fa-solid fa-truck-fast text-warning"></i> <?php echo $IdPoHdKet; ?>
                                        <?php
                                        }
                                        ?>
                                    </td>
                                    <td class="text-center">
                                        <?php
                                        //status
                                        if ($StatusPoReq == 'h' and in_array('9_y', $ValidasiInput)) {
                                        ?>
                                            <a data-toggle="modal" data-target="#Form_DeleteReqPo" onclick="DeleteReqPo(<?php echo $no; ?>);" class="btn btn-danger btn-xs">Del</a>
                                            <a data-toggle="modal" data-target="#Form_EditReqPo" onclick="EditReqPo(<?php echo $no; ?>);" class="btn btn-warning btn-xs">Edit</a>
                                            <a data-toggle="modal" data-target="#Form_SubmitPo" onclick="SubmitReqPo(<?php echo $no; ?>);" class="btn btn-primary btn-xs">Submit</a>
                                        <?php
                                        }
                                        if ($StatusPoReq == 'a' and in_array('9_y', $ValidasiInput)) {
                                        ?>
                                            <a data-toggle="modal" data-target="#Form_UnsubmitPo" onclick="UnsubmitReqPo(<?php echo $no; ?>);" class="btn btn-outline-primary btn-xs">Unsubmit</a>
                                        <?php
                                        }
                                        if ($StatusPoReq == 'a' and in_array('9_y', $ValidasiPost)) {
                                        ?>
                                            <a data-toggle="modal" data-target="#Form_ApprReqPo" onclick="ApprReqPo(<?php echo $no; ?>);" class="btn bg-fuchsia btn-xs">Response</a>
                                        <?php
                                        }
                                        ?>
                                    </td>
                                </tr>


                                <input type="number" id="KdMsCoaProjectHdView-<?php echo $no; ?>" value="<?php echo $KdMsCoaProjectHd; ?>" readonly hidden>
                                <input type="text" id="TglPasangPoReqView-<?php echo $no; ?>" value="<?php echo DatePendek($TglPasangPoReq); ?>" readonly hidden>
                                <input type="number" id="IdMsMerekView-<?php echo $no; ?>" value="<?php echo $IdMsMerek; ?>" readonly hidden>
                                <input type="text" id="IdBarangView-<?php echo $no; ?>" value="<?php echo $IdBarang; ?>" readonly hidden>
                                <input type="text" id="NmBarangView-<?php echo $no; ?>" value="<?php echo $NmBarang; ?>" readonly hidden>
                                <input type="text" id="IdMsItemSatView-<?php echo $no; ?>" value="<?php echo $IdMsItemSat; ?>" readonly hidden>
                                <input type="text" id="QtyPoReqView-<?php echo $no; ?>" value="<?php echo $QtyPoReq; ?>" readonly hidden>
                                <input type="text" id="KetPoReqView-<?php echo $no; ?>" value="<?php echo $KetPoReq; ?>" readonly hidden>
                                <input type="text" id="IdPoReqDtView-<?php echo $no; ?>" value="<?php echo $IdPoReqDt; ?>" readonly hidden>
                                <input type="text" id="NmMsMerekView-<?php echo $no; ?>" value="<?php echo $NmMsMerek; ?>" readonly hidden>
                                <input type="text" id="MerkNamaView-<?php echo $no; ?>" value="<?php echo $NmMsMerek . ' - ' . $NmBarang; ?>" readonly hidden>
                                <input type="number" id="QtySupplyView-<?php echo $no; ?>" value="<?php echo number_format($QtySupply, 0, ',', '.'); ?>" readonly hidden>

                            <?php
                                $no++;
                            }
                            ?>
                        </tbody>
                    </table>

                    <!-- DO TABLE PROPERTIES -->
                    <script>
                        $(function() {
                            // Pastikan tabel benar-benar dihancurkan
                            var table = $('#TableId-Material').DataTable();
                            if (table) {
                                table.destroy();
                            }

                            $('#TableId-Material').DataTable({
                                paging: true,
                                lengthChange: true,
                                searching: true,
                                ordering: true,
                                info: true,
                                autoWidth: true,
                                responsive: true,
                                order: [
                                    [11, "desc"],
                                    [8, "asc"]
                                ],
                                language: {
                                    decimal: ",",
                                    thousands: "."
                                },
                                dom: "<'row mb-2'<'col-md-4 d-flex align-items-center'l>" +
                                    "<'col-md-4 d-flex align-items-center justify-content-center'B>" +
                                    "<'col-md-4 d-flex justify-content-end'f>>" +
                                    "<'row'<'col-12'tr>>" +
                                    "<'row'<'col-md-5'i><'col-md-7'p>>",
                                buttons: [{
                                        extend: 'copy',
                                        className: 'btn btn-secondary btn-xs mr-1'
                                    },
                                    {
                                        extend: 'csv',
                                        className: 'btn btn-secondary btn-xs mr-1'
                                    },
                                    {
                                        extend: 'excel',
                                        className: 'btn btn-secondary btn-xs mr-1'
                                    },
                                    {
                                        extend: 'pdf',
                                        className: 'btn btn-secondary btn-xs mr-1'
                                    },
                                    {
                                        extend: 'print',
                                        className: 'btn btn-secondary btn-xs'
                                    }
                                ]
                            });
                        });
                    </script>

            <?php
                }
            }
            ?>
        </div>
    </div>


    <!-- Submit Request -->
    <script>
        function SubmitReqPo(no) {
            $("#PesanError_SubmitReqPo, #BtnReset_SubmitReqPo, #Loading_SubmitReqPo").hide();
            $("#ModalTitle_SubmitReqPo").html("Submit PO");
            $('#Form_SubmitPo').modal({
                backdrop: 'static',
                keyboard: false
            });

            //default
            var IdProject_Default = $("#IdProject_Default").val();
            $("#IdProjectDefaultView_FormSubmit").val(IdProject_Default).attr("readonly", "readonly");

            var PakaiRapDefault = $("#PakaiRapDefault").val();
            $("#PakaiRapDefault_FormSubmit").val(PakaiRapDefault).attr("readonly", "readonly");


            //content
            var KdMsCoaProjectHdView = $("#KdMsCoaProjectHdView-" + no).val();
            $("#KdMsCoaProjectHd_FormSubmit").val(KdMsCoaProjectHdView).attr("readonly", "readonly");

            var TglPasangPoReqView = $("#TglPasangPoReqView-" + no).val();
            $("#TglPasangPoReq_FormSubmit").val(TglPasangPoReqView).attr("readonly", "readonly");

            var IdMsMerekView = $("#IdMsMerekView-" + no).val();
            $("#IdMsMerekView_FormSubmit").val(IdMsMerekView).attr("readonly", "readonly");

            var IdBarangView = $("#IdBarangView-" + no).val();
            $("#IdBarangView_FormSubmit").val(IdBarangView).attr("readonly", "readonly");

            var NmBarangView = $("#NmBarangView-" + no).val();
            $("#NmBarangView_FormSubmit").val(NmBarangView).attr("readonly", "readonly");

            var IdMsItemSatView = $("#IdMsItemSatView-" + no).val();
            $("#IdMsItemSatView_FormSubmit").val(IdMsItemSatView).attr("readonly", "readonly");


            var QtyPoReqView = $("#QtyPoReqView-" + no).val();
            $("#QtyPoReqView_FormSubmit").val(QtyPoReqView).attr("readonly", "readonly");

            var KetPoReqView = $("#KetPoReqView-" + no).val();
            $("#KetPoReqView_FormSubmit").val(KetPoReqView).attr("readonly", "readonly");



            var IdPoReqDtView = $("#IdPoReqDtView-" + no).val();
            $("#IdPoReqDtView_FormSubmit").val(IdPoReqDtView).attr("readonly", "readonly");


        }
    </script>

    <!-- UnSubmit Request -->
    <script>
        function UnsubmitReqPo(no) {
            $("#PesanError_UnsubmitReqPo, #BtnReset_UnsubmitReqPo, #Loading_UnsubmitReqPo").hide();
            $("#ModalTitle_UnsubmitReqPo").html("Unsubmit PO");
            $('#Form_UnsubmitPo').modal({
                backdrop: 'static',
                keyboard: false
            });

            //default
            var IdProject_Default = $("#IdProject_Default").val();
            $("#IdProjectDefaultView_FormUnsubmit").val(IdProject_Default).attr("readonly", "readonly");

            var PakaiRapDefault = $("#PakaiRapDefault").val();
            $("#PakaiRapDefault_FormUnsubmit").val(PakaiRapDefault).attr("readonly", "readonly");


            //content
            var KdMsCoaProjectHdView = $("#KdMsCoaProjectHdView-" + no).val();
            $("#KdMsCoaProjectHd_FormUnsubmit").val(KdMsCoaProjectHdView).attr("readonly", "readonly");

            var TglPasangPoReqView = $("#TglPasangPoReqView-" + no).val();
            $("#TglPasangPoReq_FormUnsubmit").val(TglPasangPoReqView).attr("readonly", "readonly");

            var IdMsMerekView = $("#IdMsMerekView-" + no).val();
            $("#IdMsMerekView_FormUnsubmit").val(IdMsMerekView).attr("readonly", "readonly");

            var IdBarangView = $("#IdBarangView-" + no).val();
            $("#IdBarangView_FormUnsubmit").val(IdBarangView).attr("readonly", "readonly");

            var NmBarangView = $("#NmBarangView-" + no).val();
            $("#NmBarangView_FormUnsubmit").val(NmBarangView).attr("readonly", "readonly");

            var IdMsItemSatView = $("#IdMsItemSatView-" + no).val();
            $("#IdMsItemSatView_FormUnsubmit").val(IdMsItemSatView).attr("readonly", "readonly");


            var QtyPoReqView = $("#QtyPoReqView-" + no).val();
            $("#QtyPoReqView_FormUnsubmit").val(QtyPoReqView).attr("readonly", "readonly");

            var KetPoReqView = $("#KetPoReqView-" + no).val();
            $("#KetPoReqView_FormUnsubmit").val(KetPoReqView).attr("readonly", "readonly");


            var IdPoReqDtView = $("#IdPoReqDtView-" + no).val();
            $("#IdPoReqDtView_FormUnsubmit").val(IdPoReqDtView).attr("readonly", "readonly");


        }
    </script>

    <!-- Approval permintaan bvarang -->
    <script>
        function ApprReqPo(no) {
            $("#PesanError_ApprReqPo, #BtnReset_ApprReqPo, #Loading_ApprReqPo").hide();
            $("#ModalTitle_ApprReqPo").html("Drop order response");
            $('#Form_ApprReqPo').modal({
                backdrop: 'static',
                keyboard: false
            });

            //default
            var IdProject_Default = $("#IdProject_Default").val();
            $("#IdProjectDefaultView_FormApp").val(IdProject_Default).attr("readonly", "readonly");

            var PakaiRapDefault = $("#PakaiRapDefault").val();
            $("#PakaiRapDefault_FormApp").val(PakaiRapDefault).attr("readonly", "readonly");

            //content
            var KdMsCoaProjectHdView = $("#KdMsCoaProjectHdView-" + no).val();
            $("#KdMsCoaProjectHd_FormApp").val(KdMsCoaProjectHdView).attr("readonly", "readonly");

            var TglPasangPoReqView = $("#TglPasangPoReqView-" + no).val();
            $("#TglPasangPoReq_FormApp").val(TglPasangPoReqView).attr("readonly", "readonly");

            var IdMsMerekView = $("#IdMsMerekView-" + no).val();
            $("#IdMsMerekView_FormApp").val(IdMsMerekView).attr("readonly", "readonly");

            var IdBarangView = $("#IdBarangView-" + no).val();
            $("#IdBarangView_FormApp").val(IdBarangView).attr("readonly", "readonly");

            var NmBarangView = $("#NmBarangView-" + no).val();
            $("#NmBarangView_FormApp").val(NmBarangView).attr("readonly", "readonly");

            var IdMsItemSatView = $("#IdMsItemSatView-" + no).val();
            $("#IdMsItemSatView_FormApp").val(IdMsItemSatView).attr("readonly", "readonly");

            var QtyPoReqView = $("#QtyPoReqView-" + no).val();
            $("#QtyPoReqView_FormApp").val(QtyPoReqView).attr("readonly", "readonly");

            var KetPoReqView = $("#KetPoReqView-" + no).val();
            $("#KetPoReqView_FormApp").val(KetPoReqView).attr("readonly", "readonly");

            var IdPoReqDtView = $("#IdPoReqDtView-" + no).val();
            $("#IdPoReqDtView_FormApp").val(IdPoReqDtView).attr("readonly", "readonly");

        }
    </script>

    <!-- edit permintaan bvarang -->
    <script>
        function EditReqPo(no) {
            $("#PesanError_EditReqPo, #BtnReset_EditReqPo, #Loading_EditReqPo").hide();
            $("#ModalTitle_EditReqPo").html("Edit Drop Order");
            $('#Form_EditReqPo').modal({
                backdrop: 'static',
                keyboard: false
            });

            //default
            var IdProject_Default = $("#IdProject_Default").val();
            $("#IdProjectDefaultView_FormEdit").val(IdProject_Default).attr("readonly", "readonly");

            var PakaiRapDefault = $("#PakaiRapDefault").val();
            $("#PakaiRapDefault_FormEdit").val(PakaiRapDefault).attr("readonly", "readonly");

            //content
            var KdMsCoaProjectHdView = $("#KdMsCoaProjectHdView-" + no).val();
            $("#KdMsCoaProjectHd_FormEdit").val(KdMsCoaProjectHdView).attr("readonly", "readonly");

            var TglPasangPoReqView = $("#TglPasangPoReqView-" + no).val();
            $("#TglPasangPoReq_FormEdit").val(TglPasangPoReqView);

            var IdMsMerekView = $("#IdMsMerekView-" + no).val();
            $("#IdMsMerekView_FormEdit").val(IdMsMerekView).attr("readonly", "readonly");

            var IdBarangView = $("#IdBarangView-" + no).val();
            $("#IdBarangView_FormEdit").val(IdBarangView).attr("readonly", "readonly");

            var NmBarangView = $("#NmBarangView-" + no).val();
            $("#NmBarangView_FormEdit").val(NmBarangView).attr("readonly", "readonly");

            var IdMsItemSatView = $("#IdMsItemSatView-" + no).val();
            $("#IdMsItemSatView_FormEdit").val(IdMsItemSatView).attr("readonly", "readonly");

            var QtyPoReqView = $("#QtyPoReqView-" + no).val();
            $("#QtyPoReqView_FormEdit").val(QtyPoReqView);

            var KetPoReqView = $("#KetPoReqView-" + no).val();
            $("#KetPoReqView_FormEdit").val(KetPoReqView);

            var IdPoReqDtView = $("#IdPoReqDtView-" + no).val();
            $("#IdPoReqDtView_FormEdit").val(IdPoReqDtView).attr("readonly", "readonly");

        }
    </script>

    <!-- delete permintaan bvarang -->
    <script>
        function DeleteReqPo(no) {
            $("#PesanError_DeleteReqPo, #BtnReset_DeleteReqPo, #Loading_DeleteReqPo").hide();
            $("#ModalTitle_DeleteReqPo").html("Delete Drop Order");
            $('#Form_DeleteReqPo').modal({
                backdrop: 'static',
                keyboard: false
            });

            //default
            var IdProject_Default = $("#IdProject_Default").val();
            $("#IdProjectDefaultView_FormDel").val(IdProject_Default).attr("readonly", "readonly");

            var PakaiRapDefault = $("#PakaiRapDefault").val();
            $("#PakaiRapDefault_FormDel").val(PakaiRapDefault).attr("readonly", "readonly");

            //content
            var KdMsCoaProjectHdView = $("#KdMsCoaProjectHdView-" + no).val();
            $("#KdMsCoaProjectHd_FormDel").val(KdMsCoaProjectHdView).attr("readonly", "readonly");

            var TglPasangPoReqView = $("#TglPasangPoReqView-" + no).val();
            $("#TglPasangPoReq_FormDel").val(TglPasangPoReqView).attr("readonly", "readonly");

            var IdMsMerekView = $("#IdMsMerekView-" + no).val();
            $("#IdMsMerekView_FormDel").val(IdMsMerekView).attr("readonly", "readonly");

            var IdBarangView = $("#IdBarangView-" + no).val();
            $("#IdBarangView_FormDel").val(IdBarangView).attr("readonly", "readonly");

            var NmBarangView = $("#NmBarangView-" + no).val();
            $("#NmBarangView_FormDel").val(NmBarangView).attr("readonly", "readonly");

            var IdMsItemSatView = $("#IdMsItemSatView-" + no).val();
            $("#IdMsItemSatView_FormDel").val(IdMsItemSatView).attr("readonly", "readonly");


            var QtyPoReqView = $("#QtyPoReqView-" + no).val();
            $("#QtyPoReqView_FormDel").val(QtyPoReqView).attr("readonly", "readonly");

            var KetPoReqView = $("#KetPoReqView-" + no).val();
            $("#KetPoReqView_FormDel").val(KetPoReqView).attr("readonly", "readonly");


            var IdPoReqDtView = $("#IdPoReqDtView-" + no).val();
            $("#IdPoReqDtView_FormDel").val(IdPoReqDtView).attr("readonly", "readonly");

        }
    </script>


<?php
}
