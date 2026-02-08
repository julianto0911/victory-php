<div class="row form-group">
    <div class="col-sm-1">
        <?php
        if (in_array('155_y', $ValidasiInput)) {
            echo '<a data-toggle="modal" data-target="#Form_AddLoan" onclick="AddLoan();" class="btn btn-primary btn-xs col-sm">New Loan</a>';
        }
        ?>
    </div>
</div>

<!--- LOAN LEADER -->
<div class="row">
    <div class="col-sm">
        <div class="card card-outline card-primary">
            <div class="card-header">
                <h3 class="card-title">Employee Loan Ledger</h3>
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
                <table class="table table-sm table-hover" style="width: 100%;">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Date</th>
                            <th>Trasaction No</th>
                            <th>Payment No</th>
                            <th>Operating Unit</th>
                            <th class="text-right">Loan Amount</th>
                            <th class="text-right">Installment Amount</th>
                            <th class="text-right">Remaining Balance</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php
                        $q2 = mysqli_query($koneksi, "SELECT
                                                            rpt_emploan.IdRptEmpLoan,
                                                            rpt_emploan.TglRecord,
                                                            rpt_emploan.IdProject AS UnderIdProject,
                                                            tr_project.NmProject AS UnderNmProject,
                                                            rpt_emploan.KeluarMasuk,
                                                            rpt_emploan.Jumlah,
                                                            rpt_emploan.NoReffHutang,
                                                            rpt_emploan.NoReffBayar
                                                        FROM
                                                            rpt_emploan
                                                            JOIN tr_project ON rpt_emploan.IdProject = tr_project.IdProject
                                                        WHERE
                                                            rpt_emploan.IdEmployee = '$IdEmployee'
                                                    ");
                        $Saldo = 0; // saldo awal
                        while ($data_q1 = mysqli_fetch_assoc($q2)) {
                            $IdRptEmpLoan = $data_q1['IdRptEmpLoan'];
                            $TglRecord = $data_q1['TglRecord'];
                            $UnderIdProject = $data_q1['UnderIdProject'];
                            $UnderNmProject = $data_q1['UnderNmProject'];
                            $KeluarMasuk = $data_q1['KeluarMasuk'];
                            $Jumlah = $data_q1['Jumlah'];
                            $NoReffHutang = $data_q1['NoReffHutang'];
                            $NoReffBayar = $data_q1['NoReffBayar'];

                            if ($KeluarMasuk == 'H') {
                                $JumlahLoan = $Jumlah;
                                $JumlahInstalment = 0;
                                $Saldo += $Jumlah;
                            } else if ($KeluarMasuk == 'B') {
                                $JumlahLoan = 0;
                                $JumlahInstalment = $Jumlah;
                                $Saldo -= $Jumlah;
                            }

                            echo "
                                <tr>
                                    <td>$IdRptEmpLoan</td>
                                    <td>" . datetoindo($TglRecord) . "</td>
                                    <td>$NoReffHutang</td>
                                    <td>$NoReffBayar</td>
                                    <td>$UnderIdProject - $UnderNmProject</td>
                                    <td class='text-right'>" . number_format($JumlahLoan) . "</td>
                                    <td class='text-right'>" . number_format($JumlahInstalment) . "</td>
                                    <td class='text-right'><strong>" . number_format($Saldo) . "</strong></td>
                                </tr>
                            ";
                        }
                        ?>

                    </tbody>

                </table>
            </div>
        </div>
    </div>
</div>

<!--- LOAN TRANS -->
<div class="row">
    <div class="col-sm">
        <div class="card card-outline card-primary">
            <div class="card-header">
                <h3 class="card-title">Transaction</h3>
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
                <table class="table table-sm table-hover" style="width: 100%;" id="TableIdTrans">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Type</th>
                            <th>Create Date</th>
                            <th>Under</th>
                            <th class="text-right">Loan Amount</th>
                            <th class="text-right">Instalments (x)</th>
                            <th class="text-right">Monthly Deduction</th>
                            <th>First Installment</th>
                            <th>loan Purposes</th>
                            <th>Status</th>
                            <th class="text-right"></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $NoUrut = 1;
                        $q1 = mysqli_query($koneksi, "SELECT
                                                            tr_employee_loan_dt.IdEmpLoanDt,
                                                            tr_employee_loan_dt.TglInputLoan,
                                                            tr_employee_loan_dt.JumlahKasbon,
                                                            tr_employee_loan_dt.IdProject AS UnderIdProject,
                                                            tr_employee_loan_dt.BayarBerapaKali,
                                                            tr_employee_loan_dt.CicilanPerBulan,
                                                            tr_employee_loan_dt.TujuanKasbon,
                                                            tr_employee_loan_dt.StatusLoanDt,
                                                            tr_employee_loan_dt.LastUpdateBy,
                                                            tr_employee_loan_dt.LastUpdateDate,
                                                            tr_employee_loan_dt.PostBy,
                                                            tr_employee_loan_dt.PostDate,
                                                            tr_project.NmProject AS UnderNmProject,
                                                            tr_employee_loan_dt.IdLoanHd,
                                                            tr_employee_loan_dt.FirstInstalment,
                                                            tr_employee_loan_dt.SaldoAwal
                                                        FROM
                                                            tr_employee_loan_dt
                                                            JOIN tr_project ON tr_employee_loan_dt.IdProject = tr_project.IdProject
                                                        WHERE
                                                            tr_employee_loan_dt.IdEmpLoan = '$IdEmpLoan'
                                                    ");

                        while ($data_q1 = mysqli_fetch_assoc($q1)) {
                            $IdEmpLoanDt = $data_q1['IdEmpLoanDt'];
                            $TglInputLoan = $data_q1['TglInputLoan'];

                            $JumlahKasbon = $data_q1['JumlahKasbon'];
                            $BayarBerapaKali = $data_q1['BayarBerapaKali'];
                            $CicilanPerBulan = $data_q1['CicilanPerBulan'];

                            $UnderIdProject = $data_q1['UnderIdProject'];
                            $UnderNmProject = $data_q1['UnderNmProject'];

                            $TujuanKasbon = $data_q1['TujuanKasbon'];
                            $IdLoanHd = $data_q1['IdLoanHd'];

                            $StatusLoanDt = $data_q1['StatusLoanDt'];
                            if ($StatusLoanDt == 'a') {
                                $StatusLoanDtKata = 'New';
                            } else  if ($StatusLoanDt == 'b') {
                                $StatusLoanDtKata = ' Submitted';
                            } else  if ($StatusLoanDt == 'c') {
                                $StatusLoanDtKata = '  Posted';
                            } else  if ($StatusLoanDt == 'd') {
                                $StatusLoanDtKata = '   Waiting Payment';
                            } else  if ($StatusLoanDt == 'e') {
                                $StatusLoanDtKata = '    Paid';
                            } else  if ($StatusLoanDt == 'f') {
                                $StatusLoanDtKata = '     Completed';
                            }

                            $FirstInstalment =  $data_q1['FirstInstalment'];

                            $SaldoAwal =  $data_q1['SaldoAwal'];
                            if ($SaldoAwal == 'Y') {
                                $SaldoAwalKata = 'Opening Balance';
                            } else {
                                $SaldoAwalKata = 'Loan Req';
                            }

                        ?>
                            <tr>
                                <td>
                                    <?php
                                    if ($StatusLoanDt == 'd' or $StatusLoanDt == 'e') {
                                        echo $IdLoanHd;
                                    } else {
                                        echo $IdEmpLoanDt;
                                    }
                                    ?>
                                </td>
                                <td><?php echo $SaldoAwalKata; ?></td>
                                <td>
                                    <quote hidden><?php echo $TglInputLoan; ?></quote>
                                    <?php echo datetoindo($TglInputLoan); ?>
                                </td>
                                <td><?php echo $UnderIdProject . ' - ' . $UnderNmProject; ?></td>
                                <td class='text-right'><?php echo number_format($JumlahKasbon); ?></td>
                                <td class='text-right'><?php echo number_format($BayarBerapaKali); ?></td>
                                <td class='text-right'><?php echo number_format($CicilanPerBulan); ?></td>
                                <td><?php echo formatBulanTahun($FirstInstalment); ?></td>
                                <td><?php echo $TujuanKasbon; ?></td>
                                <td><?php echo $StatusLoanDtKata; ?></td>
                                <td class='text-right'>
                                    <?php
                                    if ($StatusLoanDt == 'a') {
                                        if (in_array('155_y', $ValidasiInput)) {
                                            echo "
                                                <a data-toggle='modal' data-target='#Form_DelLoan' onclick='DelLoan($NoUrut)' class='btn btn-danger btn-xs' title='Delete'>DEL</a>
                                                <a data-toggle='modal' data-target='#Form_SubmitLoan' onclick='SubmitLoan($NoUrut)' class='btn btn-info btn-xs' title='Submit'>SUBMIT</a>
                                            ";
                                        }
                                    }

                                    if ($StatusLoanDt == 'b') {
                                        if (in_array('155_y', $ValidasiInput)) {
                                            echo "<a data-toggle='modal' data-target='#Form_UnsubmitLoan' onclick='UnsubmitLoan($NoUrut)' class='btn btn-outline-info btn-xs' title='Submit'>UnSubmit</a>";
                                        }

                                        if (in_array('155_y', $ValidasiPost)) {
                                            echo "<a data-toggle='modal' data-target='#Form_PostingLoan' onclick='PostingLoan($NoUrut)' class='btn bg-fuchsia btn-xs' title='Posting'>POST</a>";
                                        }
                                    }

                                    if ($StatusLoanDt == 'c') {
                                        if (in_array('155_y', $ValidasiApprove)) {
                                            echo "<a data-toggle='modal' data-target='#Form_ApproveLoan' onclick='ApproveLoan($NoUrut)' class='btn btn-success btn-xs' title='Approve'>APPROVE</a>";
                                        }
                                    }
                                    ?>

                                </td>
                            </tr>

                            <input type='number' id='IdEmpLoanDt_view-<?php echo $NoUrut; ?>' value='<?php echo $IdEmpLoanDt; ?>' hidden readonly>
                            <input type='text' id='UnderNmProject_view-<?php echo $NoUrut; ?>' value='<?php echo $UnderNmProject; ?>' hidden readonly>
                            <input type='text' id='JumlahKasbon_view-<?php echo $NoUrut; ?>' value='<?php echo  number_format($JumlahKasbon); ?>' hidden readonly>
                            <input type='text' id='BayarBerapaKali_view-<?php echo $NoUrut; ?>' value='<?php echo  number_format($BayarBerapaKali); ?>' hidden readonly>
                            <input type='text' id='CicilanPerBulan_view-<?php echo $NoUrut; ?>' value='<?php echo  number_format($CicilanPerBulan); ?> ' hidden readonly>
                            <input type='text' id='TujuanKasbon_view-<?php echo $NoUrut; ?>' value='<?php echo $TujuanKasbon; ?>' hidden readonly>

                        <?php
                            $NoUrut++;
                        }
                        ?>

                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>


<script>
    //table transaction
    $(function() {
        $('#TableIdTrans').DataTable({
            "paging": false,
            "lengthChange": true,
            "searching": true,
            "ordering": true,
            "info": true,
            "autoWidth": true,
            "responsive": true,
            "pageLength": 10,
            "order": [
                [7, "desc"],
                [1, "desc"]
            ],
            "language": {
                "decimal": ",",
                "thousands": "."
            },
            "buttons": ["copy", "csv", "excel", "pdf", "print"]
        }).buttons().container().appendTo('#TableIdTrans_wrapper .col-md-6:eq(0)');
    });

    //new loan
    function AddLoan() {
        $("#PesanError_AddLoan, #BtnReset_AddLoan, #Loading_AddLoan").hide();
        $("#ModalTitle_AddLoan").html("Add New");

        $('#Form_AddLoan').modal({
            backdrop: 'static',
            keyboard: false
        }).on('shown.bs.modal', function() {
            $('#BtnClose_AddLoan').focus();
        });

        //default
        var IdProjectDefault_view = $("#IdProjectDefault_view").val();
        $("#IdProjectDefault_FormAddLoan").val(IdProjectDefault_view).attr("readonly", "readonly");

        var IdEmpLoan_view = $("#IdEmpLoan_view").val();
        $("#IdEmpLoan_FormAddLoan").val(IdEmpLoan_view).attr("readonly", "readonly");

        //content
        var NmProjectDefault_view = $("#NmProjectDefault_view").val();
        $("#NmProjectDefault_FormAddLoan").val(NmProjectDefault_view).attr("readonly", "readonly");

        var IdEmployee_view = $("#IdEmployee_view").val();
        $("#IdEmployee_FormAddLoan").val(IdEmployee_view).attr("readonly", "readonly");

        var NmEmployee_view = $("#NmEmployee_view").val();
        $("#NmEmployee_FormAddLoan").val(NmEmployee_view).attr("readonly", "readonly");

    }

    //Submit loan
    function SubmitLoan(Id) {
        $("#PesanError_SubmitLoan, #BtnReset_SubmitLoan, #Loading_SubmitLoan").hide();
        $("#ModalTitle_SubmitLoan").html("Submit");

        $('#Form_SubmitLoan').modal({
            backdrop: 'static',
            keyboard: false
        }).on('shown.bs.modal', function() {
            $('#BtnClose_SubmitLoan').focus();
        });

        //default
        var IdProjectDefault_view = $("#IdProjectDefault_view").val();
        $("#IdProjectDefault_FormSubmitLoan").val(IdProjectDefault_view).attr("readonly", "readonly");

        var IdEmpLoan_view = $("#IdEmpLoan_view").val();
        $("#IdEmpLoan_FormSubmitLoan").val(IdEmpLoan_view).attr("readonly", "readonly");

        //content
        var IdEmployee_view = $("#IdEmployee_view").val();
        $("#IdEmployee_FormSubmitLoan").val(IdEmployee_view).attr("readonly", "readonly");

        var NmEmployee_view = $("#NmEmployee_view").val();
        $("#NmEmployee_FormSubmitLoan").val(NmEmployee_view).attr("readonly", "readonly");


        var UnderNmProject_view = $("#UnderNmProject_view-" + Id).val();
        $("#NmProjectDefault_FormSubmitLoan").val(UnderNmProject_view).attr("readonly", "readonly");

        var IdEmpLoanDt_view = $("#IdEmpLoanDt_view-" + Id).val();
        $("#IdEmpLoanDt_FormSubmitLoan").val(IdEmpLoanDt_view).attr("readonly", "readonly");

        var JumlahKasbon_view = $("#JumlahKasbon_view-" + Id).val();
        $("#JumlahKasbon_FormSubmitLoan").val(JumlahKasbon_view).attr("readonly", "readonly");

        var BayarBerapaKali_view = $("#BayarBerapaKali_view-" + Id).val();
        $("#BayarBerapaKali_FormSubmitLoan").val(BayarBerapaKali_view).attr("readonly", "readonly");

        var CicilanPerBulan_view = $("#CicilanPerBulan_view-" + Id).val();
        $("#CicilanPerBulan_FormSubmitLoan").val(CicilanPerBulan_view).attr("readonly", "readonly");

        var TujuanKasbon_view = $("#TujuanKasbon_view-" + Id).val();
        $("#TujuanKasbon_FormSubmitLoan").val(TujuanKasbon_view).attr("readonly", "readonly");

        var TujuanKasbon_view = $("#TujuanKasbon_view-" + Id).val();
        $("#TujuanKasbon_FormSubmitLoan").val(TujuanKasbon_view).attr("readonly", "readonly");




    }

    //posting
    function PostingLoan(Id) {
        $("#PesanError_PostingLoan, #BtnReset_PostingLoan, #Loading_PostingLoan").hide();
        $("#ModalTitle_PostingLoan").html("Posting");

        $('#Form_PostingLoan').modal({
            backdrop: 'static',
            keyboard: false
        }).on('shown.bs.modal', function() {
            $('#BtnClose_PostingLoan').focus();
        });

        //default
        var IdProjectDefault_view = $("#IdProjectDefault_view").val();
        $("#IdProjectDefault_FormPostingLoan").val(IdProjectDefault_view).attr("readonly", "readonly");

        var IdEmpLoan_view = $("#IdEmpLoan_view").val();
        $("#IdEmpLoan_FormPostingLoan").val(IdEmpLoan_view).attr("readonly", "readonly");

        //content
        var IdEmployee_view = $("#IdEmployee_view").val();
        $("#IdEmployee_FormPostingLoan").val(IdEmployee_view).attr("readonly", "readonly");

        var NmEmployee_view = $("#NmEmployee_view").val();
        $("#NmEmployee_FormPostingLoan").val(NmEmployee_view).attr("readonly", "readonly");


        var UnderNmProject_view = $("#UnderNmProject_view-" + Id).val();
        $("#NmProjectDefault_FormPostingLoan").val(UnderNmProject_view).attr("readonly", "readonly");

        var IdEmpLoanDt_view = $("#IdEmpLoanDt_view-" + Id).val();
        $("#IdEmpLoanDt_FormPostingLoan").val(IdEmpLoanDt_view).attr("readonly", "readonly");

        var JumlahKasbon_view = $("#JumlahKasbon_view-" + Id).val();
        $("#JumlahKasbon_FormPostingLoan").val(JumlahKasbon_view).attr("readonly", "readonly");

        var BayarBerapaKali_view = $("#BayarBerapaKali_view-" + Id).val();
        $("#BayarBerapaKali_FormPostingLoan").val(BayarBerapaKali_view).attr("readonly", "readonly");

        var CicilanPerBulan_view = $("#CicilanPerBulan_view-" + Id).val();
        $("#CicilanPerBulan_FormPostingLoan").val(CicilanPerBulan_view).attr("readonly", "readonly");

        var TujuanKasbon_view = $("#TujuanKasbon_view-" + Id).val();
        $("#TujuanKasbon_FormPostingLoan").val(TujuanKasbon_view).attr("readonly", "readonly");

        var TujuanKasbon_view = $("#TujuanKasbon_view-" + Id).val();
        $("#TujuanKasbon_FormPostingLoan").val(TujuanKasbon_view).attr("readonly", "readonly");

    }

    //approve
    function ApproveLoan(Id) {
        $("#PesanError_ApproveLoan, #BtnReset_ApproveLoan, #Loading_ApproveLoan").hide();
        $("#ModalTitle_ApproveLoan").html("Approve");

        $('#Form_ApproveLoan').modal({
            backdrop: 'static',
            keyboard: false
        }).on('shown.bs.modal', function() {
            $('#BtnClose_ApproveLoan').focus();
        });

        //default
        var IdProjectDefault_view = $("#IdProjectDefault_view").val();
        $("#IdProjectDefault_FormApproveLoan").val(IdProjectDefault_view).attr("readonly", "readonly");

        var IdEmpLoan_view = $("#IdEmpLoan_view").val();
        $("#IdEmpLoan_FormApproveLoan").val(IdEmpLoan_view).attr("readonly", "readonly");

        //content
        var IdEmployee_view = $("#IdEmployee_view").val();
        $("#IdEmployee_FormApproveLoan").val(IdEmployee_view).attr("readonly", "readonly");

        var NmEmployee_view = $("#NmEmployee_view").val();
        $("#NmEmployee_FormApproveLoan").val(NmEmployee_view).attr("readonly", "readonly");


        var UnderNmProject_view = $("#UnderNmProject_view-" + Id).val();
        $("#NmProjectDefault_FormApproveLoan").val(UnderNmProject_view).attr("readonly", "readonly");

        var IdEmpLoanDt_view = $("#IdEmpLoanDt_view-" + Id).val();
        $("#IdEmpLoanDt_FormApproveLoan").val(IdEmpLoanDt_view).attr("readonly", "readonly");

        var JumlahKasbon_view = $("#JumlahKasbon_view-" + Id).val();
        $("#JumlahKasbon_FormApproveLoan").val(JumlahKasbon_view).attr("readonly", "readonly");

        var BayarBerapaKali_view = $("#BayarBerapaKali_view-" + Id).val();
        $("#BayarBerapaKali_FormApproveLoan").val(BayarBerapaKali_view).attr("readonly", "readonly");

        var CicilanPerBulan_view = $("#CicilanPerBulan_view-" + Id).val();
        $("#CicilanPerBulan_FormApproveLoan").val(CicilanPerBulan_view).attr("readonly", "readonly");

        var TujuanKasbon_view = $("#TujuanKasbon_view-" + Id).val();
        $("#TujuanKasbon_FormApproveLoan").val(TujuanKasbon_view).attr("readonly", "readonly");

        var TujuanKasbon_view = $("#TujuanKasbon_view-" + Id).val();
        $("#TujuanKasbon_FormApproveLoan").val(TujuanKasbon_view).attr("readonly", "readonly");

    }

    //delete loan
    function DelLoan(Id) {
        $("#PesanError_DelLoan, #BtnReset_DelLoan, #Loading_DelLoan").hide();
        $("#ModalTitle_DelLoan").html("Delete");

        $('#Form_DelLoan').modal({
            backdrop: 'static',
            keyboard: false
        }).on('shown.bs.modal', function() {
            $('#BtnClose_DelLoan').focus();
        });

        //default
        var IdProjectDefault_view = $("#IdProjectDefault_view").val();
        $("#IdProjectDefault_FormDelLoan").val(IdProjectDefault_view).attr("readonly", "readonly");

        var IdEmpLoan_view = $("#IdEmpLoan_view").val();
        $("#IdEmpLoan_FormDelLoan").val(IdEmpLoan_view).attr("readonly", "readonly");

        //content
        var IdEmployee_view = $("#IdEmployee_view").val();
        $("#IdEmployee_FormDelLoan").val(IdEmployee_view).attr("readonly", "readonly");

        var NmEmployee_view = $("#NmEmployee_view").val();
        $("#NmEmployee_FormDelLoan").val(NmEmployee_view).attr("readonly", "readonly");


        var UnderNmProject_view = $("#UnderNmProject_view-" + Id).val();
        $("#NmProjectDefault_FormDelLoan").val(UnderNmProject_view).attr("readonly", "readonly");

        var IdEmpLoanDt_view = $("#IdEmpLoanDt_view-" + Id).val();
        $("#IdEmpLoanDt_FormDelLoan").val(IdEmpLoanDt_view).attr("readonly", "readonly");

        var JumlahKasbon_view = $("#JumlahKasbon_view-" + Id).val();
        $("#JumlahKasbon_FormDelLoan").val(JumlahKasbon_view).attr("readonly", "readonly");

        var BayarBerapaKali_view = $("#BayarBerapaKali_view-" + Id).val();
        $("#BayarBerapaKali_FormDelLoan").val(BayarBerapaKali_view).attr("readonly", "readonly");

        var CicilanPerBulan_view = $("#CicilanPerBulan_view-" + Id).val();
        $("#CicilanPerBulan_FormDelLoan").val(CicilanPerBulan_view).attr("readonly", "readonly");

        var TujuanKasbon_view = $("#TujuanKasbon_view-" + Id).val();
        $("#TujuanKasbon_FormDelLoan").val(TujuanKasbon_view).attr("readonly", "readonly");

        var TujuanKasbon_view = $("#TujuanKasbon_view-" + Id).val();
        $("#TujuanKasbon_FormDelLoan").val(TujuanKasbon_view).attr("readonly", "readonly");

    }

    //Unubmit loan
    function UnsubmitLoan(Id) {
        $("#PesanError_UnsubmitLoan, #BtnReset_UnsubmitLoan, #Loading_UnsubmitLoan").hide();
        $("#ModalTitle_UnsubmitLoan").html("Unsubmit");

        $('#Form_UnsubmitLoan').modal({
            backdrop: 'static',
            keyboard: false
        }).on('shown.bs.modal', function() {
            $('#BtnClose_UnsubmitLoan').focus();
        });

        //default
        var IdProjectDefault_view = $("#IdProjectDefault_view").val();
        $("#IdProjectDefault_FormUnsubmitLoan").val(IdProjectDefault_view).attr("readonly", "readonly");

        var IdEmpLoan_view = $("#IdEmpLoan_view").val();
        $("#IdEmpLoan_FormUnsubmitLoan").val(IdEmpLoan_view).attr("readonly", "readonly");

        //content
        var IdEmployee_view = $("#IdEmployee_view").val();
        $("#IdEmployee_FormUnsubmitLoan").val(IdEmployee_view).attr("readonly", "readonly");

        var NmEmployee_view = $("#NmEmployee_view").val();
        $("#NmEmployee_FormUnsubmitLoan").val(NmEmployee_view).attr("readonly", "readonly");


        var UnderNmProject_view = $("#UnderNmProject_view-" + Id).val();
        $("#NmProjectDefault_FormUnsubmitLoan").val(UnderNmProject_view).attr("readonly", "readonly");

        var IdEmpLoanDt_view = $("#IdEmpLoanDt_view-" + Id).val();
        $("#IdEmpLoanDt_FormUnsubmitLoan").val(IdEmpLoanDt_view).attr("readonly", "readonly");

        var JumlahKasbon_view = $("#JumlahKasbon_view-" + Id).val();
        $("#JumlahKasbon_FormUnsubmitLoan").val(JumlahKasbon_view).attr("readonly", "readonly");

        var BayarBerapaKali_view = $("#BayarBerapaKali_view-" + Id).val();
        $("#BayarBerapaKali_FormUnsubmitLoan").val(BayarBerapaKali_view).attr("readonly", "readonly");

        var CicilanPerBulan_view = $("#CicilanPerBulan_view-" + Id).val();
        $("#CicilanPerBulan_FormUnsubmitLoan").val(CicilanPerBulan_view).attr("readonly", "readonly");

        var TujuanKasbon_view = $("#TujuanKasbon_view-" + Id).val();
        $("#TujuanKasbon_FormUnsubmitLoan").val(TujuanKasbon_view).attr("readonly", "readonly");

        var TujuanKasbon_view = $("#TujuanKasbon_view-" + Id).val();
        $("#TujuanKasbon_FormUnsubmitLoan").val(TujuanKasbon_view).attr("readonly", "readonly");




    }
</script>