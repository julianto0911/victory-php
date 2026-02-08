<div class="card">
    <div class="card-body">
        <table class="table table-sm table-hover" style="width: 100%;" id="DepoTableId">
            <thead>
                <tr>
                    <th>Draft ID</th>
                    <th>Transaction ID</th>
                    <th>Type</th>
                    <th>Accounting Date</th>
                    <th>Counterparty</th>
                    <th>Project</th>
                    <th>Account</th>
                    <th>Amount</th>
                    <th>Desc</th>
                    <th>Status</th>
                    <th class="text-right" style="min-width: 200px;">Action</th>
                </tr>
            </thead>
            <tbody>
                <!-- Data will be loaded via DataTables server-side processing -->
            </tbody>
        </table>
    </div>
</div>

<script>
    $(function() {
        $('#DepoTableId').DataTable({
            "processing": true,
            "serverSide": true,
            "ajax": {
                "url": "Pages/Finance/Deposits/backend.php?action=list",
                "type": "GET",
                "error": function(xhr, error, thrown) {
                    console.error("DataTables error:", error, thrown);
                    if (xhr.responseJSON && xhr.responseJSON.error) {
                        alert("Error loading data: " + xhr.responseJSON.error);
                    }
                }
            },
            "columns": [
                { "data": 0 }, // Draft ID
                { "data": 1 }, // Transaction ID
                { "data": 2 }, // Type
                { "data": 3 }, // Accounting Date
                { "data": 4 }, // Counterparty
                { "data": 5 }, // Project
                { "data": 6 }, // Account
                { "data": 7 }, // Amount
                { "data": 8 }, // Desc
                { "data": 9 }, // Status
                { 
                    "data": 10, // Action
                    "orderable": false,
                    "searchable": false,
                    "width": "200px",
                    "render": function(data, type, row) {
                        var idTrDepoHd = row[11]; // Hidden column: id_tr_depo_hd
                        var statusDepo = row[9]; // Status HTML
                        var statusDepoValue = ''; // Extract status value from HTML
                        
                        // Extract status from HTML
                        if (statusDepo.indexOf('New') !== -1) {
                            statusDepoValue = 'a';
                        } else if (statusDepo.indexOf('Submitted') !== -1) {
                            statusDepoValue = 'b';
                        } else if (statusDepo.indexOf('Wait for Payment') !== -1) {
                            statusDepoValue = 'c';
                        } else if (statusDepo.indexOf('Completed') !== -1) {
                            statusDepoValue = 'd';
                        }
                        
                        var actionButtons = '';
                        
                        if (statusDepoValue == 'a') {
                            <?php if (in_array('168_y', $ValidasiInput)): ?>
                            actionButtons += '<a data-toggle="modal" data-target="#Form_DelDepo" onclick="DelDepo(' + idTrDepoHd + ')" class="btn btn-outline-danger btn-xs">Del</a> ';
                            actionButtons += '<a data-toggle="modal" data-target="#Form_EditDepo" onclick="EditDepo(' + idTrDepoHd + ')" class="btn btn-outline-warning btn-xs">Edit</a> ';
                            actionButtons += '<a data-toggle="modal" data-target="#Form_SubmitDepo" onclick="SubmitDepo(' + idTrDepoHd + ')" class="btn btn-outline-info btn-xs">Submit</a>';
                            <?php endif; ?>
                        } else if (statusDepoValue == 'b') {
                            <?php if (in_array('168_y', $ValidasiInput)): ?>
                            actionButtons += '<a data-toggle="modal" data-target="#Form_UnsubmitDepo" onclick="UnsubmitDepo(' + idTrDepoHd + ')" class="btn btn-outline-info btn-xs">Unsubmit</a> ';
                            <?php endif; ?>
                            <?php if (in_array('168_y', $ValidasiPost)): ?>
                            actionButtons += '<a data-toggle="modal" data-target="#Form_PostDepo" onclick="PostDepo(' + idTrDepoHd + ')" class="btn bg-fuchsia btn-xs">Post</a>';
                            <?php endif; ?>
                        }
                        
                        return actionButtons;
                    }
                },
                // Hidden columns for form population
                { "data": 11, "visible": false }, // id_tr_depo_hd
                { "data": 12, "visible": false }, // nm_project
                { "data": 13, "visible": false }, // nm_supplier
                { "data": 14, "visible": false }, // inv_no
                { "data": 15, "visible": false }, // tipe_deposit
                { "data": 16, "visible": false }, // id_supplier
                { "data": 17, "visible": false }, // id_project
                { "data": 18, "visible": false }, // kd_coa_acc
                { "data": 19, "visible": false }, // total_depo (formatted)
                { "data": 20, "visible": false }, // ket_depo
                { "data": 21, "visible": false }  // date_depo (formatted)
            ],
            "paging": true,
            "lengthChange": true,
            "searching": true,
            "ordering": true,
            "info": false,
            "autoWidth": true,
            "responsive": true,
            "order": [[0, "desc"]],

            dom: "<'row'<'col-md-3'l><'col-md-6 text-center'B><'col-md-3'f>>" +
                "<'row'<'col-sm-12'tr>>" +
                "<'row'<'col-sm-12 col-md-5'i><'col-sm-12 col-md-7'p>>",

            "buttons": [{
                    extend: 'copy',
                    className: 'btn btn-secondary btn-xs mr-1',
                    title: 'Deposits',
                    filename: 'Deposits'
                },
                {
                    extend: 'csv',
                    className: 'btn btn-secondary btn-xs mr-1',
                    title: 'Deposits',
                    filename: 'Deposits'
                },
                {
                    extend: 'excel',
                    className: 'btn btn-secondary btn-xs mr-1',
                    title: 'Deposits',
                    filename: 'Deposits'
                },
                {
                    extend: 'pdf',
                    className: 'btn btn-secondary btn-xs mr-1',
                    title: 'Deposits',
                    filename: 'Deposits'
                },
                {
                    extend: 'print',
                    className: 'btn btn-secondary btn-xs',
                    title: 'Deposits'
                }
            ]
        });
    });

    function SubmitDepo(id) {
        $("#PesanError_SubmitDepo, #BtnReset_SubmitDepo, #Loading_SubmitDepo").hide();
        $("#ModalTitle_SubmitDepo").html("Submit");
        $('#Form_SubmitDepo').modal({
            backdrop: 'static',
            keyboard: false
        });

        // Get data from DataTable row
        var table = $('#DepoTableId').DataTable();
        var rowData = null;
        
        table.rows().every(function() {
            var data = this.data();
            if (data[11] == id) { // Match by id_tr_depo_hd (hidden column)
                rowData = data;
                return false; // Break loop
            }
        });

        if (rowData) {
            $("#IdDraft_FormSubmitDepo").val(rowData[11]).attr("readonly", "readonly");
            $("#NmProject_FormSubmitDepo").val(rowData[12]).attr("readonly", "readonly");
            $("#NmSupplier_FormSubmitDepo").val(rowData[13]).attr("readonly", "readonly");
        }
    }

    function UnsubmitDepo(id) {
        $("#PesanError_UnsubmitDepo, #BtnReset_UnsubmitDepo, #Loading_UnsubmitDepo").hide();
        $("#ModalTitle_UnsubmitDepo").html("Unsubmit");
        $('#Form_UnsubmitDepo').modal({
            backdrop: 'static',
            keyboard: false
        });

        // Get data from DataTable row
        var table = $('#DepoTableId').DataTable();
        var rowData = null;
        
        table.rows().every(function() {
            var data = this.data();
            if (data[11] == id) { // Match by id_tr_depo_hd (hidden column)
                rowData = data;
                return false; // Break loop
            }
        });

        if (rowData) {
            $("#IdDraft_FormUnsubmitDepo").val(rowData[11]).attr("readonly", "readonly");
            $("#NmProject_FormUnsubmitDepo").val(rowData[12]).attr("readonly", "readonly");
            $("#NmSupplier_FormUnsubmitDepo").val(rowData[13]).attr("readonly", "readonly");
        }
    }

    function EditDepo(id) {
        $("#PesanError_EditDepo, #BtnReset_EditDepo, #Loading_EditDepo").hide();
        $("#ModalTitle_EditDepo").html("Edit");
        $('#Form_EditDepo').modal({
            backdrop: 'static',
            keyboard: false
        });

        // Get data from DataTable row
        var table = $('#DepoTableId').DataTable();
        var rowData = null;
        
        table.rows().every(function() {
            var data = this.data();
            if (data[11] == id) { // Match by id_tr_depo_hd (hidden column)
                rowData = data;
                return false; // Break loop
            }
        });

        if (rowData) {
            $("#IdDraft_EditDepo").val(rowData[11]).attr("readonly", "readonly");
            $("#InvNo_EditDepo").val(rowData[14]);
            $("#TipeDeposit_EditDepo").val(rowData[15]);
            $("#IdVendor_EditDepo").val(rowData[16]).trigger('change');
            $("#IdProject_EditDepo").val(rowData[17]).trigger('change');
            $("#KdCoaAcc_EditDepo").val(rowData[18]).trigger('change');
            $("#TotalDeposit_EditDepo").val(rowData[19]);
            $("#KetDeposit_EditDepo").val(rowData[20]);
            $("#DateDepo_EditDepo").val(rowData[21]);
        }
    }

    function DelDepo(id) {
        $("#PesanError_DelDepo, #BtnReset_DelDepo, #Loading_DelDepo").hide();
        $("#ModalTitle_DelDepo").html("Delete");
        $('#Form_DelDepo').modal({
            backdrop: 'static',
            keyboard: false
        });

        // Get data from DataTable row
        var table = $('#DepoTableId').DataTable();
        var rowData = null;
        
        table.rows().every(function() {
            var data = this.data();
            if (data[11] == id) { // Match by id_tr_depo_hd (hidden column)
                rowData = data;
                return false; // Break loop
            }
        });

        if (rowData) {
            $("#IdDraft_FormDelDepo").val(rowData[11]).attr("readonly", "readonly");
            $("#NmProject_FormDelDepo").val(rowData[12]).attr("readonly", "readonly");
            $("#NmSupplier_FormDelDepo").val(rowData[13]).attr("readonly", "readonly");
        }
    }

    function PostDepo(id) {
        $("#PesanError_PostDepo, #BtnReset_PostDepo, #Loading_PostDepo").hide();
        $("#ModalTitle_PostDepo").html("Posting");
        $('#Form_PostDepo').modal({
            backdrop: 'static',
            keyboard: false
        });

        // Get data from DataTable row
        var table = $('#DepoTableId').DataTable();
        var rowData = null;
        
        table.rows().every(function() {
            var data = this.data();
            if (data[11] == id) { // Match by id_tr_depo_hd (hidden column)
                rowData = data;
                return false; // Break loop
            }
        });

        if (rowData) {
            $("#IdDraft_FormPostDepo").val(rowData[11]).attr("readonly", "readonly");
            $("#NmProject_FormPostDepo").val(rowData[12]).attr("readonly", "readonly");
            $("#NmSupplier_FormPostDepo").val(rowData[13]).attr("readonly", "readonly");
            $("#InvNo_FormPostDepo").val(rowData[14]).attr("readonly", "readonly");
        }
    }
</script>
