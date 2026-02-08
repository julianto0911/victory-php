<div class="card">
    <div class="card-body">
        <table class="table table-sm table-hover" style="width: 100%;" id="TableIdKas">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Cash Name</th>
                    <th>Project ID</th>
                    <th>Project Name</th>
                    <th>Account</th>
                    <th>Account Name</th>
                    <th>Description</th>
                    <th>Status</th>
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
                $('#TableIdKas').DataTable({
                    "processing": true,
                    "serverSide": true,
                    "ajax": {
                        "url": "Pages/MasterData/Finance/Cash/backend.php?action=list",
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
                        { "data": 1 }, // Cash Name
                        { "data": 2 }, // Project ID
                        { "data": 3 }, // Project Name
                        { "data": 4 }, // Account
                        { "data": 5 }, // Account Name
                        { "data": 6 }, // Description
                        { "data": 7 }, // Status
                        { 
                            "data": 8, // Action
                            "orderable": false,
                            "searchable": false,
                            "render": function(data, type, row) {
                                var idMsKas = row[9]; // Hidden column: id_ms_kas
                                var rowIndex = row[0]; // Use ID as row identifier
                                
                                var editBtn = '<a data-toggle="modal" data-target="#Form_Edit" onclick="Edit(' + rowIndex + ')" class="btn btn-warning btn-xs">Edit</a>';
                                var delBtn = '<a data-toggle="modal" data-target="#Form_Del" onclick="Del(' + rowIndex + ')" class="btn btn-danger btn-xs">Del</a>';
                                
                                return editBtn + ' ' + delBtn;
                            }
                        },
                        // Hidden columns for form population
                        { "data": 9, "visible": false }, // id_ms_kas
                        { "data": 10, "visible": false }, // nm_ms_kas
                        { "data": 11, "visible": false }, // id_project
                        { "data": 12, "visible": false }, // kd_coa_detail
                        { "data": 13, "visible": false }, // ket_ms_kas
                        { "data": 14, "visible": false }  // status_ms_kas
                    ],
                    "paging": true,
                    "lengthChange": true,
                    "searching": true,
                    "ordering": true,
                    "info": false,
                    "autoWidth": true,
                    "responsive": true,
                    "order": [[2, "asc"]],

                    dom: "<'row'<'col-md-3'l><'col-md-6 text-center'B><'col-md-3'f>>" +
                        "<'row'<'col-sm-12'tr>>" +
                        "<'row'<'col-sm-12 col-md-5'i><'col-sm-12 col-md-7'p>>",

                    "buttons": [{
                            extend: 'copy',
                            className: 'btn btn-secondary btn-xs mr-1',
                            title: 'Master Kas',
                            filename: 'Master_Kas'
                        },
                        {
                            extend: 'csv',
                            className: 'btn btn-secondary btn-xs mr-1',
                            title: 'Master Kas',
                            filename: 'Master_Kas'
                        },
                        {
                            extend: 'excel',
                            className: 'btn btn-secondary btn-xs mr-1',
                            title: 'Master Kas',
                            filename: 'Master_Kas'
                        },
                        {
                            extend: 'pdf',
                            className: 'btn btn-secondary btn-xs mr-1',
                            title: 'Master Kas',
                            filename: 'Master_Kas'
                        },
                        {
                            extend: 'print',
                            className: 'btn btn-secondary btn-xs',
                            title: 'Master Kas'
                        }
                    ]
                });
            });
        </script>

        <!-- edit -->
        <script>
            function Edit(id) {
                $("#PesanError_Edit, #BtnReset_Edit, #Loading_Edit").hide();
                $("#ModalTitle_Edit").html("Edit Cash");
                $('#Form_Edit').modal({
                    backdrop: 'static',
                    keyboard: false
                });

                // Get data from DataTable row by finding the row with matching ID
                var table = $('#TableIdKas').DataTable();
                var rowData = null;
                
                table.rows().every(function() {
                    var data = this.data();
                    if (data[0] == id) { // Match by ID (first column)
                        rowData = data;
                        return false; // Break loop
                    }
                });

                if (rowData) {
                    $("#IdCash_FormEdit").val(rowData[9]).attr("readonly", "readonly");
                    $("#NmKas_FormEdit").val(rowData[10]);
                    $("#IdProject_FormEdit").val(rowData[11]).trigger('change');
                    $("#KdCoa_FormEdit").val(rowData[12]).trigger('change');
                    $("#Ket_FormEdit").val(rowData[13] || '');
                    $("#Status_FormEdit").val(rowData[14]);
                }
            }
        </script>

        <!-- del -->
        <script>
            function Del(id) {
                $("#PesanError_Del, #BtnReset_Del, #Loading_Del").hide();
                $("#ModalTitle_Del").html("Del Cash");
                $('#Form_Del').modal({
                    backdrop: 'static',
                    keyboard: false
                });

                // Get data from DataTable row by finding the row with matching ID
                var table = $('#TableIdKas').DataTable();
                var rowData = null;
                
                table.rows().every(function() {
                    var data = this.data();
                    if (data[0] == id) { // Match by ID (first column)
                        rowData = data;
                        return false; // Break loop
                    }
                });

                if (rowData) {
                    $("#IdCash_FormDel").val(rowData[9]).attr("readonly", "readonly");
                    $("#NmKas_FormDel").val(rowData[10]).attr("readonly", "readonly");
                    $("#IdProject_FormDel").val(rowData[11]).attr("readonly", "readonly");
                    $("#KdCoa_FormDel").val(rowData[12]).attr("readonly", "readonly");
                    $("#Ket_FormDel").val(rowData[13] || '').attr("readonly", "readonly");
                    $("#Status_FormDel").val(rowData[14]).attr("readonly", "readonly");
                }
            }
        </script>

    </div>
</div>
