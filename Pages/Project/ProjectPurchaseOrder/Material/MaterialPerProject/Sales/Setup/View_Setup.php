<?php
$q20 = mysqli_query($koneksi, "SELECT
                                        tr_material_sales_hd.IdCustomer,
                                        tr_material_sales_hd.StatusSalesHd,
                                        tr_material_sales_hd.InvoiceNote,
                                        tr_material_sales_hd.InvDate,
                                        tr_material_sales_hd.InvDueDate,
                                        tr_material_sales_hd.IdSalesHd,
                                        tr_material_sales_hd.NoReffBayar
                                    FROM
                                        tr_material_sales_hd
                                    WHERE
                                        tr_material_sales_hd.IdDraftHd = '$IdDraftHd'
                                ");
$data_q20 = mysqli_fetch_assoc($q20);
$IdCustomer = $data_q20['IdCustomer'];
$StatusSalesHd = $data_q20['StatusSalesHd'];
$InvoiceNote = $data_q20['InvoiceNote'];
$IdSalesHd = $data_q20['IdSalesHd'] ?? null;

$InvDate = $data_q20['InvDate'] ?? date('Y-m-d');
$InvDueDate = $data_q20['InvDueDate'] ?? null;

$NoReffBayar = $data_q20['NoReffBayar'] ?? null;

if ($StatusSalesHd == 'a' or $StatusSalesHd == 'c') {
    $ReadOnly = '';
} else {
    $ReadOnly = 'readonly';
}


?>

<!-- BUTTON & STATUS -->
<div class="row form-group">
    <div class="col-6">
        <?php
        if ($StatusSalesHd == 'a') {
            if (in_array('169_y', $ValidasiInput)) {
                echo '<a data-toggle="modal" data-target="#Form_DelDraft" onclick="BttnDelDraft();" class="btn btn-danger btn-xs col-2 mr-1">Delete</a>';
                echo '<a data-toggle="modal" data-target="#Form_SaveDraft" onclick="BttnSaveDraft();" class="btn btn-primary btn-xs col-2 mr-1">Save</a>';
                echo '<a data-toggle="modal" data-target="#Form_SumbitDraft" onclick="BttnSubmitDraft();" class="btn btn-info btn-xs col-2 mr-1">Submit</a>';
            }
        }

        //2000 sudah di submit
        else if ($StatusSalesHd == 'b') {
            if (in_array('169_y', $ValidasiInput) or in_array('169_y', $ValidasiPost)) {
                echo '<a data-toggle="modal" data-target="#Form_UnsumbitDraft" onclick="BttnUnsubmitDraft();" class="btn btn-outline-info btn-xs col-2 mr-1">Unsubmit</a>';
            }
            if (in_array('169_y', $ValidasiPost)) {
                echo '<a data-toggle="modal" data-target="#Form_PostDraft" onclick="BttnPostDraft();" class="btn bg-fuchsia btn-xs col-2 mr-1">Posting</a>';
            }
        }

        //2000 sudah diposting --> bola di selly
        else if ($StatusSalesHd == 'c') {
            if (in_array('169_y', $ValidasiPost) or in_array('169_y', $ValidasiApprove)) {
                echo '<a data-toggle="modal" data-target="#Form_UnpostDraft" onclick="BttnUnpostDraft();" class="btn btn-outline-danger btn-xs col-2 mr-1">UnPost</a>';
            }


            if (in_array('169_y', $ValidasiApprove)) {
                echo '<a data-toggle="modal" data-target="#Form_FinInput" onclick="BttnFinInput();" class="btn btn-info btn-xs col-2 mr-1">Send to Tax</a>';
            }
        }

        //tax udah isi. bola di tax 
        else if ($StatusSalesHd == 'd') {
            if (in_array('169_y', $ValidasiPost)) {
                echo '<a data-toggle="modal" data-target="#Form_TaxInput" onclick="BttnTaxInput();" class="btn btn-info btn-xs col-2 mr-1">Send To Approval</a>';
            }
        }

        //tax sudah. bola di finance 
        else if ($StatusSalesHd == 'e') {
            if (in_array('169_y', $ValidasiApprove)) {
                echo '<a data-toggle="modal" data-target="#Form_Approve" onclick="BttnApprove();" class="btn btn-success btn-xs col-2 mr-1">Final Approval</a>';
            }
        }
        ?>
    </div>

    <div class="col-6">
        <?php
        if ($StatusSalesHd != 'v') {

            //STATUS ARROW
            $statusSteps = [
                'a' => 1, // 2000 INPOUT
                'b' => 2, // 2000 SUMBIT
                'c' => 3, // 2000 POSTING
                'd' => 4, // SELLY CHECK
                'e' => 5, // TAX INPUT
                'f' => 6, // FREDY LAST APPROVE
                'g' => 7, // SALLY RECEIVED PAYMENT
            ];

            $activeStep = isset($statusSteps[$StatusSalesHd]) ? $statusSteps[$StatusSalesHd] : 0;

            $labels = ['2000 INPUT', '2000 SUBMIT', '2000 POSTED', 'FINANCE', 'TAX', 'APPROVED', 'COMPLETED'];

            echo '<div class="row justify-content-end text-right align-items-center">';

            foreach ($labels as $index => $label) {
                $stepNumber = $index + 1;
                $badgeClass = ($stepNumber <= $activeStep) ? 'badge-warning' : 'badge-secondary';

                echo '
                    <div class="d-flex align-items-center">
                        <span class="badge ' . $badgeClass . ' text-xs mx-2">' . $label . '</span>';

                // Tambahkan panah kecuali di akhir
                if ($stepNumber < count($labels)) {
                    echo '<i class="fa-solid fa-angles-right mx-2"></i>';
                }

                echo '</div>';
            }

            echo '</div>';
        } else {
            echo '<div class="row">';
            echo '  <div class="col text-right">';
            echo '    <span class="badge badge-danger text-sm">VOIDED</span>';
            echo '  </div>';
            echo '</div>';
        }
        ?>
    </div>
</div>

<div class="row">
    <div class="col-3">
        <?php
        include 'View_Setup_Header.php';
        include 'Documentation/index.php';
        ?>
    </div>
    <div class="col-9">
        <?php
        include 'View_Setup_Items.php';

        if ($StatusSalesHd == 'e' or $StatusSalesHd == 'f' or $StatusSalesHd == 'g') {
            include 'Tax/View_Setup_Tax.php';
        }

        if ($StatusSalesHd == 'f' or $StatusSalesHd == 'g') {
            include 'Accounting/index.php';
        }

        ?>
    </div>
</div>

<!--func -->
<script>
    function BttnSaveDraft() {
        $("#PesanError_SaveDraft, #BtnReset_SaveDraft, #Loading_SaveDraft").hide();
        $("#ModalTitle_SaveDraft").html("Save Draft");
        $('#Form_SaveDraft').modal({
            backdrop: 'static',
            keyboard: false
        });

        //default
        var IdDraftHd_Form = $("#IdDraftHd_Form").val();
        $("#IdDraftHd_FormSaveDraft").val(IdDraftHd_Form).attr("readonly", "readonly");

        var PakaiRap_view = $("#PakaiRap_view").val();
        $("#PakaiRap_FormSaveDraft").val(PakaiRap_view).attr("readonly", "readonly");

        var TabWindow_view = $("#TabWindow_view").val();
        $("#TabWindow_FormSaveDraft").val(TabWindow_view).attr("readonly", "readonly");

        var IdProjectDefault_view = $("#IdProjectDefault_view").val();
        $("#IdProjectDefault_FormSaveDraft").val(IdProjectDefault_view).attr("readonly", "readonly");

        //contetn
        var IdCustomer_Form = $("#IdCustomer_Form").val();
        $("#IdCustomer_FormSaveDraft").val(IdCustomer_Form).attr("readonly", "readonly");

        var InvoiceNote_Form = $("#InvoiceNote_Form").val();
        $("#InvoiceNote_FormSaveDraft").val(InvoiceNote_Form).attr("readonly", "readonly");

        var InvDate_Form = $("#InvDate_Form").val();
        $("#InvDate_FormSaveDraft").val(InvDate_Form).attr("readonly", "readonly");

        //hitungan
        var TotalDpp_Form = $("#TotalDpp_Form").val();
        $("#TotalDpp_FormSaveDraft").val(TotalDpp_Form).attr("readonly", "readonly");

    }

    function BttnSubmitDraft() {
        $("#PesanError_SubmitDraft, #BtnReset_SubmitDraft, #Loading_SubmitDraft").hide();
        $("#ModalTitle_SubmitDraft").html("Submit Draft");
        $('#Form_SubmitDraft').modal({
            backdrop: 'static',
            keyboard: false
        });

        //default
        var IdDraftHd_Form = $("#IdDraftHd_Form").val();
        $("#IdDraftHd_FormSubmitDraft").val(IdDraftHd_Form).attr("readonly", "readonly");

        var PakaiRap_view = $("#PakaiRap_view").val();
        $("#PakaiRap_FormSubmitDraft").val(PakaiRap_view).attr("readonly", "readonly");

        var TabWindow_view = $("#TabWindow_view").val();
        $("#TabWindow_FormSubmitDraft").val(TabWindow_view).attr("readonly", "readonly");

        var IdProjectDefault_view = $("#IdProjectDefault_view").val();
        $("#IdProjectDefault_FormSubmitDraft").val(IdProjectDefault_view).attr("readonly", "readonly");

        //contetn
        var IdCustomer_Form = $("#IdCustomer_Form").val();
        $("#IdCustomer_FormSubmitDraft").val(IdCustomer_Form).attr("readonly", "readonly");

        var InvoiceNote_Form = $("#InvoiceNote_Form").val();
        $("#InvoiceNote_FormSubmitDraft").val(InvoiceNote_Form).attr("readonly", "readonly");

        var InvDate_Form = $("#InvDate_Form").val();
        $("#InvDate_FormSubmitDraft").val(InvDate_Form).attr("readonly", "readonly");

        //hitungan
        var TotalDpp_Form = $("#TotalDpp_Form").val();
        $("#TotalDpp_FormSubmitDraft").val(TotalDpp_Form).attr("readonly", "readonly");


    }

    function BttnUnsubmitDraft() {
        $("#PesanError_UnsubmitDraft, #BtnReset_UnsubmitDraft, #Loading_UnsubmitDraft").hide();
        $("#ModalTitle_UnsubmitDraft").html("Unsubmit Draft");
        $('#Form_UnsubmitDraft').modal({
            backdrop: 'static',
            keyboard: false
        });

        //default
        var IdDraftHd_Form = $("#IdDraftHd_Form").val();
        $("#IdDraftHd_FormUnsubmitDraft").val(IdDraftHd_Form).attr("readonly", "readonly");

        var PakaiRap_view = $("#PakaiRap_view").val();
        $("#PakaiRap_FormUnsubmitDraft").val(PakaiRap_view).attr("readonly", "readonly");

        var TabWindow_view = $("#TabWindow_view").val();
        $("#TabWindow_FormUnsubmitDraft").val(TabWindow_view).attr("readonly", "readonly");

        var IdProjectDefault_view = $("#IdProjectDefault_view").val();
        $("#IdProjectDefault_FormUnsubmitDraft").val(IdProjectDefault_view).attr("readonly", "readonly");

        //contetn
        var IdCustomer_Form = $("#IdCustomer_Form").val();
        $("#IdCustomer_FormUnsubmitDraft").val(IdCustomer_Form).attr("readonly", "readonly");


    }

    function BttnPostDraft() {
        $("#PesanError_PostDraft, #BtnReset_PostDraft, #Loading_PostDraft").hide();
        $("#ModalTitle_PostDraft").html("Posting Draft");
        $('#Form_PostDraft').modal({
            backdrop: 'static',
            keyboard: false
        });

        //default
        var IdDraftHd_Form = $("#IdDraftHd_Form").val();
        $("#IdDraftHd_FormPostDraft").val(IdDraftHd_Form).attr("readonly", "readonly");

        var PakaiRap_view = $("#PakaiRap_view").val();
        $("#PakaiRap_FormPostDraft").val(PakaiRap_view).attr("readonly", "readonly");

        var TabWindow_view = $("#TabWindow_view").val();
        $("#TabWindow_FormPostDraft").val(TabWindow_view).attr("readonly", "readonly");

        var IdProjectDefault_view = $("#IdProjectDefault_view").val();
        $("#IdProjectDefault_FormPostDraft").val(IdProjectDefault_view).attr("readonly", "readonly");

        //contetn
        var IdCustomer_Form = $("#IdCustomer_Form").val();
        $("#IdCustomer_FormPostDraft").val(IdCustomer_Form).attr("readonly", "readonly");


    }

    function BttnUnpostDraft() {
        $("#PesanError_UnpostDraft, #BtnReset_UnpostDraft, #Loading_UnpostDraft").hide();
        $("#ModalTitle_UnpostDraft").html("Unposting Draft");
        $('#Form_UnpostDraft').modal({
            backdrop: 'static',
            keyboard: false
        });

        //default
        var IdDraftHd_Form = $("#IdDraftHd_Form").val();
        $("#IdDraftHd_FormUnpostDraft").val(IdDraftHd_Form).attr("readonly", "readonly");

        var PakaiRap_view = $("#PakaiRap_view").val();
        $("#PakaiRap_FormUnpostDraft").val(PakaiRap_view).attr("readonly", "readonly");

        var TabWindow_view = $("#TabWindow_view").val();
        $("#TabWindow_FormUnpostDraft").val(TabWindow_view).attr("readonly", "readonly");

        var IdProjectDefault_view = $("#IdProjectDefault_view").val();
        $("#IdProjectDefault_FormUnpostDraft").val(IdProjectDefault_view).attr("readonly", "readonly");

        //contetn
        var IdCustomer_Form = $("#IdCustomer_Form").val();
        $("#IdCustomer_FormUnpostDraft").val(IdCustomer_Form).attr("readonly", "readonly");


    }

    function BttnFinInput() {
        $("#PesanError_FinInput, #BtnReset_FinInput, #Loading_FinInput").hide();
        $("#ModalTitle_FinInput").html("FInance Input");
        $('#Form_FinInput').modal({
            backdrop: 'static',
            keyboard: false
        });

        //default
        var IdDraftHd_Form = $("#IdDraftHd_Form").val();
        $("#IdDraftHd_FormFinInput").val(IdDraftHd_Form).attr("readonly", "readonly");

        var PakaiRap_view = $("#PakaiRap_view").val();
        $("#PakaiRap_FormFinInput").val(PakaiRap_view).attr("readonly", "readonly");

        var TabWindow_view = $("#TabWindow_view").val();
        $("#TabWindow_FormFinInput").val(TabWindow_view).attr("readonly", "readonly");

        var IdProjectDefault_view = $("#IdProjectDefault_view").val();
        $("#IdProjectDefault_FormFinInput").val(IdProjectDefault_view).attr("readonly", "readonly");



        //contetn
        var IdCustomer_Form = $("#IdCustomer_Form").val();
        $("#IdCustomer_FormFinInput").val(IdCustomer_Form).attr("readonly", "readonly");

        var InvoiceNote_Form = $("#InvoiceNote_Form").val();
        $("#InvoiceNote_FormFinInput").val(InvoiceNote_Form).attr("readonly", "readonly");

        var InvDate_Form = $("#InvDate_Form").val();
        $("#InvDate_FormFinInput").val(InvDate_Form).attr("readonly", "readonly");

        var InvDueDate_Form = $("#InvDueDate_Form").val();
        $("#InvDueDate_FormFinInput").val(InvDueDate_Form).attr("readonly", "readonly");

    }

    function BttnTaxInput() {
        $("#PesanError_TaxInput, #BtnReset_TaxInput, #Loading_TaxInput").hide();
        $("#ModalTitle_TaxInput").html("Tax Input");
        $('#Form_TaxInput').modal({
            backdrop: 'static',
            keyboard: false
        });

        //default
        var IdDraftHd_Form = $("#IdDraftHd_Form").val();
        $("#IdDraftHd_FormTaxInput").val(IdDraftHd_Form).attr("readonly", "readonly");

        var PakaiRap_view = $("#PakaiRap_view").val();
        $("#PakaiRap_FormTaxInput").val(PakaiRap_view).attr("readonly", "readonly");

        var TabWindow_view = $("#TabWindow_view").val();
        $("#TabWindow_FormTaxInput").val(TabWindow_view).attr("readonly", "readonly");

        var IdProjectDefault_view = $("#IdProjectDefault_view").val();
        $("#IdProjectDefault_FormTaxInput").val(IdProjectDefault_view).attr("readonly", "readonly");


        //contetn
        var IdCustomer_Form = $("#IdCustomer_Form").val();
        $("#IdCustomer_FormTaxInput").val(IdCustomer_Form).attr("readonly", "readonly");

        //tax
        var IdPpn = $("#IdPpn").val();
        $("#IdPpn_FormTaxInput").val(IdPpn).attr("readonly", "readonly");

        var IdPph = $("#IdPph").val();
        $("#IdPph_FormTaxInput").val(IdPph).attr("readonly", "readonly");

        var TotalDpp_Form = $("#TotalDpp_Form").val();
        $("#TotalDpp_FormTaxInput").val(TotalDpp_Form).attr("readonly", "readonly");
    }

    function BttnApprove() {
        $("#PesanError_Approve, #BtnReset_Approve, #Loading_Approve").hide();
        $("#ModalTitle_Approve").html("Final Approval");
        $('#Form_Approve').modal({
            backdrop: 'static',
            keyboard: false
        });

        //default
        var IdDraftHd_Form = $("#IdDraftHd_Form").val();
        $("#IdDraftHd_FormApprove").val(IdDraftHd_Form).attr("readonly", "readonly");

        var PakaiRap_view = $("#PakaiRap_view").val();
        $("#PakaiRap_FormApprove").val(PakaiRap_view).attr("readonly", "readonly");

        var TabWindow_view = $("#TabWindow_view").val();
        $("#TabWindow_FormApprove").val(TabWindow_view).attr("readonly", "readonly");

        var IdProjectDefault_view = $("#IdProjectDefault_view").val();
        $("#IdProjectDefault_FormApprove").val(IdProjectDefault_view).attr("readonly", "readonly");


        //contetn
        var IdCustomer_Form = $("#IdCustomer_Form").val();
        $("#IdCustomer_FormApprove").val(IdCustomer_Form).attr("readonly", "readonly");

    }

    function BttnDelDraft() {
        $("#PesanError_DelDraft, #BtnReset_DelDraft, #Loading_DelDraft").hide();
        $("#ModalTitle_DelDraft").html("Delete Draft");
        $('#Form_DelDraft').modal({
            backdrop: 'static',
            keyboard: false
        });

        //default
        var IdDraftHd_Form = $("#IdDraftHd_Form").val();
        $("#IdDraftHd_FormDelDraft").val(IdDraftHd_Form).attr("readonly", "readonly");

        var PakaiRap_view = $("#PakaiRap_view").val();
        $("#PakaiRap_FormDelDraft").val(PakaiRap_view).attr("readonly", "readonly");

        var TabWindow_view = $("#TabWindow_view").val();
        $("#TabWindow_FormDelDraft").val(TabWindow_view).attr("readonly", "readonly");

        var IdProjectDefault_view = $("#IdProjectDefault_view").val();
        $("#IdProjectDefault_FormDelDraft").val(IdProjectDefault_view).attr("readonly", "readonly");

        //contetn
        var IdCustomer_Form = $("#IdCustomer_Form").val();
        $("#IdCustomer_FormDelDraft").val(IdCustomer_Form).attr("readonly", "readonly");


    }
</script>

<script>
    $(function() {
        $('.select2').select2({})
    })
</script>