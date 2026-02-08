<div class="card">
    <div class="card-body">
        <table class="table table-sm table-hover" style="width: 100%;" id="TableIdBank">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Bank Name</th>
                    <th>Acc No</th>
                    <th>Acc Name</th>
                    <th>Swift Code</th>
                    <th>Branch Name</th>
                    <th>Coa No</th>
                    <th>Coa Name</th>
                    <th>Reconcile ID</th>
                    <th>Status</th>
                    <th>Description</th>
                    <th class='text-center'>Action</th>
                </tr>
            </thead>
            <tbody>
                <!-- Data will be loaded via DataTables server-side processing -->
            </tbody>
        </table>

        <!-- table prop -->
        <script>
            $(function() {
                $('#TableIdBank').DataTable({
                    "processing": true,
                    "serverSide": true,
                    "ajax": {
                        "url": "Pages/MasterData/Finance/Bank/backend.php?action=list",
                        "type": "GET",
                        "error": function(xhr, error, thrown) {
                            console.error("DataTables error:", error, thrown);
                            if (xhr.responseJSON && xhr.responseJSON.error) {
                                alert("Error loading data: " + xhr.responseJSON.error);
                            }
                        }
                    },
                    "columns": [
                        { "data": 0 }, // ID
                        { "data": 1 }, // Bank Name
                        { "data": 2 }, // Acc No
                        { "data": 3 }, // Acc Name
                        { "data": 4 }, // Swift Code
                        { "data": 5 }, // Branch Name
                        { "data": 6 }, // Coa No
                        { "data": 7 }, // Coa Name
                        { "data": 8 }, // Reconcile ID
                        { "data": 9 }, // Status
                        { "data": 10 }, // Description
                        { 
                            "data": 11, // Action
                            "orderable": false,
                            "searchable": false,
                            "render": function(data, type, row) {
                                var idMsBank = row[12]; // Hidden column: id_ms_bank
                                var rowIndex = row[0]; // Use ID as row identifier
                                
                                var editBtn = '<a data-toggle="modal" data-target="#Form_Edit" onclick="Edit(' + rowIndex + ')" class="btn btn-warning btn-xs">Edit</a>';
                                var delBtn = '<a data-toggle="modal" data-target="#Form_Del" onclick="Del(' + rowIndex + ')" class="btn btn-danger btn-xs">Del</a>';
                                
                                return editBtn + ' ' + delBtn;
                            }
                        },
                        // Hidden columns for form population
                        { "data": 12, "visible": false }, // id_ms_bank
                        { "data": 13, "visible": false }, // nm_ms_bank
                        { "data": 14, "visible": false }, // no_rekening
                        { "data": 15, "visible": false }, // nm_rekening
                        { "data": 16, "visible": false }, // swift
                        { "data": 17, "visible": false }, // cabang_rekening
                        { "data": 18, "visible": false }, // kd_coa_detail
                        { "data": 19, "visible": false }, // id_sys_bank_rekon
                        { "data": 20, "visible": false }, // ket_ms_bank
                        { "data": 21, "visible": false }  // status_ms_bank
                    ],
                    "paging": true,
                    "lengthChange": true,
                    "searching": true,
                    "ordering": true,
                    "info": false,
                    "autoWidth": true,
                    "responsive": true,
                    "order": [[0, "asc"]],

                    dom: "<'row'<'col-md-3'l><'col-md-6 text-center'B><'col-md-3'f>>" +
                        "<'row'<'col-sm-12'tr>>" +
                        "<'row'<'col-sm-12 col-md-5'i><'col-sm-12 col-md-7'p>>",

                    "buttons": [{
                            extend: 'copy',
                            className: 'btn btn-secondary btn-xs mr-1',
                            title: 'Master Bank',
                            filename: 'Master_Bank'
                        },
                        {
                            extend: 'csv',
                            className: 'btn btn-secondary btn-xs mr-1',
                            title: 'Master Bank',
                            filename: 'Master_Bank'
                        },
                        {
                            extend: 'excel',
                            className: 'btn btn-secondary btn-xs mr-1',
                            title: 'Master Bank',
                            filename: 'Master_Bank'
                        },
                        {
                            extend: 'pdf',
                            className: 'btn btn-secondary btn-xs mr-1',
                            title: 'Master Bank',
                            filename: 'Master_Bank'
                        },
                        {
                            extend: 'print',
                            className: 'btn btn-secondary btn-xs',
                            title: 'Master Bank'
                        }
                    ]
                });
            });
        </script>

        <!-- edit -->
        <script>
            function Edit(id) {
                $("#PesanError_Edit, #BtnReset_Edit, #Loading_Edit").hide();
                $("#ModalTitle_Edit").html("Edit Bank");
                $('#Form_Edit').modal({
                    backdrop: 'static',
                    keyboard: false
                });

                // Get data from DataTable row by finding the row with matching ID
                var table = $('#TableIdBank').DataTable();
                var rowData = null;
                
                table.rows().every(function() {
                    var data = this.data();
                    if (data[0] == id) { // Match by ID (first column)
                        rowData = data;
                        return false; // Break loop
                    }
                });

                if (rowData) {
                    $("#IdMsBank_FormEdit").val(rowData[12]).attr("readonly", "readonly");
                    $("#NmMsBank_FormEdit").val(rowData[13]);
                    $("#NoRek_FormEdit").val(rowData[14]);
                    $("#NmRek_FormEdit").val(rowData[15]);
                    $("#CabRek_FormEdit").val(rowData[17] || '');
                    $("#Swift_FormEdit").val(rowData[16] || '');
                    $("#KdCoa_FormEdit").val(rowData[18]).trigger('change');
                    $("#IdRekon_FormEdit").val(rowData[19] || '');
                    $("#Ket_FormEdit").val(rowData[20] || '');
                    $("#Status_FormEdit").val(rowData[21]);
                }
            }
        </script>

        <!-- delete -->
        <script>
            function Del(id) {
                $("#PesanError_Del, #BtnReset_Del, #Loading_Del").hide();
                $("#ModalTitle_Del").html("Delete Bank");
                $('#Form_Del').modal({
                    backdrop: 'static',
                    keyboard: false
                });

                // Get data from DataTable row by finding the row with matching ID
                var table = $('#TableIdBank').DataTable();
                var rowData = null;
                
                table.rows().every(function() {
                    var data = this.data();
                    if (data[0] == id) { // Match by ID (first column)
                        rowData = data;
                        return false; // Break loop
                    }
                });

                if (rowData) {
                    $("#IdMsBank_FormDel").val(rowData[12]).attr("readonly", "readonly");
                    $("#NmMsBank_FormDel").val(rowData[13]).attr("readonly", "readonly");
                    $("#NoRek_FormDel").val(rowData[14]).attr("readonly", "readonly");
                    $("#NmRek_FormDel").val(rowData[15]).attr("readonly", "readonly");
                    $("#CabRek_FormDel").val(rowData[17] || '').attr("readonly", "readonly");
                    $("#Swift_FormDel").val(rowData[16] || '').attr("readonly", "readonly");
                    $("#KdCoa_FormDel").val(rowData[18]).attr("readonly", "readonly");
                    $("#IdRekon_FormDel").val(rowData[19] || '').attr("readonly", "readonly");
                    $("#Ket_FormDel").val(rowData[20] || '').attr("readonly", "readonly");
                    $("#Status_FormDel").val(rowData[21]).attr("readonly", "readonly");
                }
            }
        </script>

    </div>
</div>
