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


$PoStatus = $_POST['PurcO'] ?? [];
$IdProject = $_POST['a_IdProject'];

if (!empty($PoStatus)) {
    // ubah array jadi string '1','2','3'
    $PoStatusinList = "'" . implode("','", $PoStatus) . "'";

    // jadikan format SQL
    $PoStatusIn = "IN($PoStatusinList)";

?>

    <table id="TableIdPo" class="table table-bordered table-hover table-sm" style="width: 100%;">
        <thead>
            <tr>
                <th>PO No</th>
                <th>Supplier</th>
                <th>Payment Term</th>
                <th>Ship To</th>
                <th class="text-center">Taxes</th>
                <th class="text-right">Amount</th>
                <th>Note</th>
                <th>System</th>
                <th class="text-center">Status</th>
                <th class="text-center">Action</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $no = 1;
            $q1 = mysqli_query($koneksi, "SELECT
                                                tr_po_hd.IdPoHd,
                                                tr_po_hd.TglPoHd,
                                                tr_po_hd.KdMsCoaProjectHd,
                                                ms_coa_project_hd.NmMsCoaProjectHd,
                                                tr_po_hd.IdSupplier,
                                                ms_supplier.NmSupplier,
                                                tr_po_hd.IdPaymentTerm,
                                                ms_payment_term.NmPaymentTerm,
                                                tr_po_hd.ShipTo,
                                                tr_po_hd.CatatanPoHd,
                                                tr_po_hd.StatusPoHd,
                                                tr_po_hd.Ppn,
                                                tr_po_hd.GrandTotalPoHd,
                                                tr_po_hd.IdPaymentTerm,
                                                tr_po_hd.TermPaymentPersen,
                                                tr_po_hd.TermPaymentHari,
                                                tr_po_hd.PphId,
                                                tr_po_hd.SisaTagihan,
                                                sys_currency.NmCurrency,
                                                sys_currency.KetCurrency,
                                                tr_po_hd.SystemNote
                                            FROM
                                                tr_po_hd,
                                                ms_supplier,
                                                ms_payment_term,
                                                ms_coa_project_hd,
                                                sys_currency
                                            WHERE
                                                tr_po_hd.IdProject = '$IdProject' AND
                                                tr_po_hd.IdSupplier = ms_supplier.IdSupplier AND
                                                tr_po_hd.IdPaymentTerm = ms_payment_term.IdPaymentTerm AND
                                                tr_po_hd.KdMsCoaProjectHd = ms_coa_project_hd.KdMsCoaProjectHd AND
                                                tr_po_hd.StatusPoHd $PoStatusIn AND
                                                tr_po_hd.IdCurrency = sys_currency.IdCurrency
                                        ");

            // tr_po_hd.StatusPoHd not in ('f','r','d') AND
            while ($data_q1 = mysqli_fetch_array($q1)) {
                $IdPoHd = $data_q1['IdPoHd'];
                $TglPoHd = $data_q1['TglPoHd'];
                $NmMsCoaProjectHd  = $data_q1['NmMsCoaProjectHd'];
                $NmSupplier  = $data_q1['NmSupplier'];
                $IdSupplier = $data_q1['IdSupplier'];
                $NmPaymentTerm   = $data_q1['NmPaymentTerm'];

                $CatatanPoHd = $data_q1['CatatanPoHd'];
                $KdMsCoaProjectHd   = $data_q1['KdMsCoaProjectHd'];
                $GrandTotalPoHd  = $data_q1['GrandTotalPoHd'];

                $SisaTagihan = $data_q1['SisaTagihan'];

                //currency
                $NmCurrency = $data_q1['NmCurrency'];
                $KetCurrency = $data_q1['KetCurrency'];

                $SystemNote = $data_q1['SystemNote'];

                //ship to
                $ShipTo   = $data_q1['ShipTo'];
                if ($ShipTo == 0) {
                    $ShipToTable = 'Head Office Jakarta';
                } else {
                    $q2 = mysqli_query($koneksi, "SELECT 
                                                        NmProject
                                                    FROM
                                                        tr_project
                                                        WHERE
                                                    IdProject = '" . $ShipTo . "'
                                                ");
                    $data_q2 = mysqli_fetch_array($q2);
                    $ShipToTable = $data_q2['NmProject'];
                }

                //ppn    
                $Ppn  = $data_q1['Ppn'];
                if ($Ppn != 0) {
                    //$Ppn_table = '<i class="fa-solid fa-square-check text-success"></i>';
                    $q3 = mysqli_query($koneksi, "SELECT
                                                        NilaiTax AS NilaiPpn,
                                                        KetTax AS KetPpn
                                                    FROM
                                                        ms_tax
                                                    WHERE
                                                        IdTax = '" . $Ppn . "'
                                                ");

                    $data_q3 = mysqli_fetch_array($q3);
                    $NilaiPpn = $data_q3['NilaiPpn'];
                    $KetPpn = $data_q3['KetPpn'];

                    $Ppn_table = $NilaiPpn . ' %';
                } else {
                    $Ppn_table = '0%';
                }

                //paymment term
                $IdPaymentTerm =  $data_q1['IdPaymentTerm'];
                $TermPaymentPersen =  $data_q1['TermPaymentPersen'];
                $TermPaymentHari =  $data_q1['TermPaymentHari'];

                if ($IdPaymentTerm == '1') {
                    //tempo
                    $KetPaymentTerm = 'Tempo Pembayaran adalah ' . $TermPaymentHari . ' hari sejak tukar faktur.';
                } else if ($IdPaymentTerm == '2') {
                    $KetPaymentTerm = 'Pembayran penuh diawal.';
                } else if ($IdPaymentTerm == '3') {
                    $KetPaymentTerm = 'Bayar DP ' . $TermPaymentPersen . ' %. Sisa JT ' . $TermPaymentHari . ' hari sejak tukar faktur.';
                }



                //status
                $StatusPoHd   = $data_q1['StatusPoHd'];
                if ($StatusPoHd == 'a') {
                    $StatusPoHd_table = '<i class="fa-solid fa-lock-open text-success"></i> Open';
                } else if ($StatusPoHd == 'b') {
                    $StatusPoHd_table = '<i class="fa-solid fa-lock text-warning"></i>  Menunggu Approval';
                } else if ($StatusPoHd == 'c') {
                    //ini sudah diapprove
                    $StatusPoHd_table = '<i class="fa-solid fa-lock text-danger"></i>   PO Release';
                } else if ($StatusPoHd == 'd') {
                    $StatusPoHd_table = '<i class="fa-solid fa-lock text-danger"></i>    Diterima Logistic<br><span class = "badge badge-success col-12">Match</span>';
                } else if ($StatusPoHd == 'e') {
                    $StatusPoHd_table = '<i class="fa-solid fa-lock text-danger"></i>     Barang Diterima<br><span class = "badge badge-danger col-12">Partial</span>';
                } else if ($StatusPoHd == 'f') {
                    $StatusPoHd_table = '';
                } else if ($StatusPoHd == 'y') {
                    $StatusPoHd_table = '<i class="fa-solid fa-ban text-danger"></i>      Cancelled';
                } else if ($StatusPoHd == 'r') {
                    $StatusPoHd_table = '<i class="fa-solid fa-ban text-danger"></i>       PO Return';
                }

                //PPH
                $PphId = $data_q1['PphId'];
                $q4 = mysqli_query($koneksi, "SELECT
                                                    KetTax AS KetPph
                                                FROM
                                                    ms_tax
                                                WHERE
                                                    IdTax = '" . $PphId . "' AND
                                                    StatusTax = 'y'
                                                ");

                $data_q4 = mysqli_fetch_array($q4);
                $KetPph_cek = $data_q4['KetPph'];
                if ($KetPph_cek == '') {
                    $KetPph = '0%';
                } else {
                    $KetPph = $KetPph_cek;
                }

            ?>
                <tr>
                    <td>
                        <?php echo $IdPoHd; ?><br>
                        <quote class="text-muted"><?php echo datetoindo($TglPoHd); ?></quote>
                    </td>
                    <td><?php echo $NmSupplier; ?></td>

                    <td>
                        <?php echo $NmPaymentTerm; ?><br>
                        <quote class="text-muted"><?php echo $KetPaymentTerm; ?></quote><br>
                        <quote class="text-muted"><?php echo $NmCurrency . ' - ' . $KetCurrency; ?></quote>
                    </td>
                    <td><?php echo $ShipToTable; ?></td>
                    <td>
                        <?php echo $KetPpn; ?><br>
                        <?php echo $KetPph; ?>
                    </td>
                    <td class="text-right">
                        <?php echo number_format($GrandTotalPoHd, 2, ',', '.'); ?><br>
                    </td>
                    <td><?php echo $CatatanPoHd; ?></td>
                    <td>
                        <?php
                        if ($SystemNote != '') {
                            echo '<i class="fa-regular fa-lightbulb text-danger"></i>';
                        }
                        echo $SystemNote; ?></td>
                    <td><?php echo $StatusPoHd_table; ?></td>
                    <td class="text-center">
                        <?php
                        if ($StatusPoHd == 'c' or $StatusPoHd == 'd') {
                            if (in_array('104_y', $ValidasiAccess)) {
                        ?>
                                <a href="media?page=J201&<?php echo ('detail_1=' . $IdProject . '&detail_2=' . $IdPoHd . '&detail_3=Purchasing&detail_4=0'); ?>" class="btn btn-info btn-xs col-sm">Monitoring</a>
                            <?php
                            } else {
                            ?>
                                <a class="btn btn-info btn-xs disabled col-sm">Monitoring</a>
                            <?php
                            }
                        } else if ($StatusPoHd == 'e'  or $StatusPoHd == 'f'  or $StatusPoHd == 'y' or $StatusPoHd == 'r') {
                            if (in_array('104_y', $ValidasiAccess)) {
                            ?>
                                <a href="media?page=J201&<?php echo ('detail_1=' . $IdProject . '&detail_2=' . $IdPoHd . '&detail_3=Purchasing&detail_4=0'); ?>" class="btn btn-info btn-xs col-sm">Monitoring</a>
                            <?php
                            } else {
                            ?>
                                <a class="btn btn-info btn-xs disabled col-sm">Monitoring</a>
                                <?php
                            }
                        } else {
                            if ($StatusPoHd == 'a') {
                                if (in_array('104_y', $ValidasiInput)) {
                                ?>
                                    <div class="row">
                                        <a href="media?page=J101&<?php echo ('detail_1=' . $IdProject . '&detail_2=' . $KdMsCoaProjectHd . '&detail_3=' . $IdPoHd . '&detail_4=' . $TelegramNotif); ?>" class="btn btn-info btn-xs col-sm">Setup</a>
                                        <a class="btn btn-danger btn-xs  col-sm-3" data-toggle="modal" data-target="#Form_DeletePo" onclick="DeletePo(<?php echo $no; ?>);">Del</a>
                                        <a data-toggle="modal" data-target="#Form_PostPo" onclick="PostPo(<?php echo $no; ?>);" class="btn btn-primary btn-xs col-sm">Submit</a>
                                    </div>
                                <?php
                                }
                            }

                            if ($StatusPoHd == 'b') {
                                if (in_array('104_y', $ValidasiApprove)) {
                                ?>
                                    <a data-toggle="modal" data-target="#Form_ApprovePo" onclick="ApprovePo(<?php echo $no; ?>);" class="btn btn-success btn-xs col-sm">Response</a>
                        <?php
                                }
                            }
                        }
                        ?>
                    </td>
                </tr>

                <input type="text" id="IdPoHd_view-<?php echo $no; ?>" value="<?php echo $IdPoHd; ?>" hidden readonly>
                <input type="text" id="NmSupplier_view-<?php echo $no; ?>" value="<?php echo $NmSupplier; ?>" hidden readonly>
                <input type="text" id="GrandTotalPoHd_view-<?php echo $no; ?>" value="<?php echo number_format($GrandTotalPoHd, 0, ',', '.'); ?>" hidden readonly>
                <input type="text" id="IdSupplier_view-<?php echo $no; ?>" value="<?php echo $IdSupplier; ?>" hidden readonly>

            <?php
                $no++;
            }
            ?>
            <input type="text" id="IdProject_view" value="<?php echo $IdProject; ?>" hidden readonly>
        </tbody>
    </table>

    <script>
        $(function() {
            $('#TableIdPo').DataTable({
                paging: true,
                lengthChange: true,
                searching: true,
                ordering: true,
                info: true,
                autoWidth: false, // ✅ disarankan false agar tabel responsif stabil
                responsive: true,
                order: [
                    [8, "desc"],
                    [0, "desc"]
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

    <!-- Delete PO -->
    <script>
        function DeletePo(no) {
            $("#PesanError_DeletePo, #BtnReset_DeletePo, #Loading_DeletePo").hide();
            $("#ModalTitle_DeletePo").html("Delete Purchase Order");

            $('#Form_DeletePo').modal({
                backdrop: 'static',
                keyboard: false
            });

            //default
            var IdProject_view = $("#IdProject_view").val();
            $("#IdProject_form_DeletePo").val(IdProject_view).attr("readonly", "readonly");

            var PakaiRapDefault = $("#PakaiRapDefault").val();
            $("#PakaiRapDefault_form_DeletePo").val(PakaiRapDefault).attr("readonly", "readonly");


            //content

            var IdPoHd_view = $("#IdPoHd_view-" + no).val();
            $("#IdPoHd_form_DeletePo").val(IdPoHd_view).attr("readonly", "readonly");

            var NmSupplier_view = $("#NmSupplier_view-" + no).val();
            $("#NmSupplier_form_DeletePo").val(NmSupplier_view).attr("readonly", "readonly");

            var GrandTotalPoHd_view = $("#GrandTotalPoHd_view-" + no).val();
            $("#GrandTotalPoHd_form_DeletePo").val(GrandTotalPoHd_view).attr("readonly", "readonly");

        }
    </script>

    <!-- Posting PO -->
    <script>
        function PostPo(no) {
            $("#PesanError_PostPo, #BtnReset_PostPo, #Loading_PostPo, #DetailItems_div").hide();
            $("#ModalTitle_PostPo").html("Posting Purchase Order");
            $('#Form_PostPo').modal({
                backdrop: 'static',
                keyboard: false
            });

            //default
            var IdProject_view = $("#IdProject_view").val();
            $("#IdProject_form_posting").val(IdProject_view).attr("readonly", "readonly");

            var PakaiRapDefault = $("#PakaiRapDefault").val();
            $("#PakaiRapDefault_form_posting").val(PakaiRapDefault).attr("readonly", "readonly");

            //content
            var IdPoHd_view = $("#IdPoHd_view-" + no).val();
            $("#IdPoHd_form_posting").val(IdPoHd_view).attr("readonly", "readonly");

            var NmSupplier_view = $("#NmSupplier_view-" + no).val();
            $("#NmSupplier_form_posting").val(NmSupplier_view).attr("readonly", "readonly");

            var GrandTotalPoHd_view = $("#GrandTotalPoHd_view-" + no).val();
            $("#GrandTotalPoHd_form_posting").val(GrandTotalPoHd_view).attr("readonly", "readonly");

            //telegram
            var TelegramNotif_Default = $("#TelegramNotif_Default").val();
            $("#TelegramNotif_form_posting").val(TelegramNotif_Default).attr("readonly", "readonly");

            var NmProject_Default = $("#NmProject_Default").val();
            $("#NmProject_form_posting").val(NmProject_Default).attr("readonly", "readonly");

        }
    </script>

    <!-- Approval PO -->
    <script>
        function ApprovePo(no) {
            $("#PesanError_ApprovePo, #BtnReset_ApprovePo, #Loading_ApprovePo, #DetailItems_div, #DetailHistoricalData_div").hide();
            $("#ModalTitle_ApprovePo").html("Approval Purchase Order");
            $('#Form_ApprovePo').modal({
                backdrop: 'static',
                keyboard: false
            });

            //default
            var IdProject_view = $("#IdProject_view").val();
            $("#IdProject_form_approve").val(IdProject_view).attr("readonly", "readonly");

            var PakaiRapDefault = $("#PakaiRapDefault").val();
            $("#PakaiRapDefault_form_approve").val(PakaiRapDefault).attr("readonly", "readonly");


            //content
            var IdPoHd_view = $("#IdPoHd_view-" + no).val();
            $("#IdPoHd_form_approve").val(IdPoHd_view).attr("readonly", "readonly");

            var NmSupplier_view = $("#NmSupplier_view-" + no).val();
            $("#NmSupplier_form_approve").val(NmSupplier_view).attr("readonly", "readonly");

            var GrandTotalPoHd_view = $("#GrandTotalPoHd_view-" + no).val();
            $("#GrandTotalPoHd_form_approve").val(GrandTotalPoHd_view).attr("readonly", "readonly");

            //telegram
            var TelegramNotif_Default = $("#TelegramNotif_Default").val();
            $("#TelegramNotif_form_approve").val(TelegramNotif_Default).attr("readonly", "readonly");

            var NmProject_Default = $("#NmProject_Default").val();
            $("#NmProject_form_approve").val(NmProject_Default).attr("readonly", "readonly");


        }
    </script>

<?php
}
