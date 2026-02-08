<!doctype html>
<html>

<head>
    <meta charset="utf-8">
    <title>Untitled Document</title>
</head>

<body>
    <div class="row">
        <div class='col-sm'>
            <div class="card">
                <div class="card-body">
                    <table id="example2" class="table table-bordered table-hover" style="width: 100%;">
                        <thead>
                            <tr>
                                <th class="text-right">No</th>
                                <th class="text-center">Kode Barang</th>
                                <th>Nama Barang</th>
                                <th class="text-center">Merek</th>
                                <th class="text-center">Satuan</th>
                                <th>Account</th>
                                <th>Keterangan</th>
                                <th class="text-center">Status</th>
                                <th class="text-center">Action</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</body>
</html>

<!-- table properties -->
<script>
    $(document).ready(function() {
        // PHP validation passed to JavaScript
        // Check if user has input permission (7_y)
        var hasInputPermission = <?php echo (isset($ValidasiInput) && in_array('7_y', $ValidasiInput) ? 'true' : 'false'); ?>;
        
        var table = $('#example2').DataTable({
            "serverSide": true,
            "processing": true,
            "ajax": {
                "url": "Pages/MasterData/MasterInventory/MasterBarang/backend.php?action=list",
                "type": "GET",
                "dataSrc": function(json) { 
                    // Check for errors in response
                    if (json.error) {
                        alert("Error: " + json.error);
                        return [];
                    }
                    if (!json.data) {
                        return [];
                    }
                    return json.data;
                },
                "error": function(xhr, error, thrown) {
                    alert("Error loading data. Status: " + xhr.status);
                }
            },
            "columns": [
                { "data": 0, "name": "no", "orderable": false, "className": "text-right" }, // No
                { "data": 1, "name": "id_barang", "className": "text-center" }, // Kode Barang
                { "data": 2, "name": "nama_barang" }, // Nama Barang
                { "data": 3, "name": "merek", "className": "text-center" }, // Merek
                { "data": 4, "name": "satuan", "className": "text-center" }, // Satuan
                { "data": 5, "name": "account" }, // Account
                { "data": 6, "name": "keterangan" }, // Keterangan
                { "data": 7, "name": "status", "orderable": false, "className": "text-center" }, // Status
                { "data": 8, "name": "action", "orderable": false, "searchable": false, "className": "text-center" }, // Action
                { "data": 9, "name": "id_merek", "visible": false }, // id_merek (hidden)
                { "data": 10, "name": "id_satuan", "visible": false }, // id_satuan (hidden)
                { "data": 11, "name": "id_coa", "visible": false } // id_coa (hidden)
            ],
            "paging": true,
            "lengthChange": true,
            "searching": true,
            "ordering": true,
            "info": true,
            "autoWidth": true,
            "responsive": true,
            "pageLength": 25,
            "lengthMenu": [[10, 25, 50, 100], [10, 25, 50, 100]],
            "order": [[1, "asc"]], // Default sort by Kode Barang
            "columnDefs": [
                {
                    "targets": 8, // Action column
                    "render": function(data, type, row) {
                        // Check if user has input permission
                        if (hasInputPermission) {
                            // User has permission - show enabled buttons
                            var editBtn = '<a data-toggle="modal" data-target="#Form_EditBarang" onclick="EditBarangFromRow(event);" class="btn btn-warning btn-xs">Edit</a>';
                            var delBtn = '<a data-toggle="modal" data-target="#Form_DelBarang" onclick="DeleteBarangFromRow(event);" class="btn btn-danger btn-xs">Del</a>';
                            return editBtn + ' ' + delBtn;
                        } else {
                            // User doesn't have permission - show disabled buttons
                            var editBtn = '<a class="btn btn-warning btn-xs disabled">Edit</a>';
                            var delBtn = '<a class="btn btn-danger btn-xs disabled">Del</a>';
                            return editBtn + ' ' + delBtn;
                        }
                    }
                }
            ]
        });
        
        // Store table reference globally for refresh after CRUD operations
        window.barangTable = table;
    });
    
    // Helper functions to get row data from DataTables
    function EditBarangFromRow(event) {
        // Hide error messages and loading indicator
        $("#PesanError_EditBarang, #BtnReset_EditBarang, #Loading_EditBarang").hide();
        $("#ModalTitle_EditBarang").html("Edit Data Barang");
        
        // Get the table instance
        var table = window.barangTable;
        if (!table) {
            alert("Error: Table not initialized");
            return;
        }
        
        // Find the row that contains the clicked button
        var $row = $(event.target).closest('tr');
        var rowData = table.row($row).data();
        
        if (!rowData || rowData.length < 12) {
            alert("Error: Could not retrieve row data");
            return;
        }
        
        // Extract data from row array
        // rowData structure: [No, Kode Barang, Nama Barang, Merek, Satuan, Account, Keterangan, Status (HTML), Action, id_merek (hidden), id_satuan (hidden), id_coa (hidden)]
        var rowIdBarang = rowData[1]; // Kode Barang
        var rowNmBarang = rowData[2] || ''; // Nama Barang
        var rowMerek = rowData[3] || ''; // Merek (display name)
        var rowSatuan = rowData[4] || ''; // Satuan (display name)
        var rowAccount = rowData[5] || ''; // Account (display name)
        var rowKeterangan = rowData[6] || ''; // Keterangan
        var rowStatusHtml = rowData[7] || ''; // Status as HTML badge
        var rowIdMerek = rowData[9] || ''; // id_merek (hidden)
        var rowIdSatuan = rowData[10] || ''; // id_satuan (hidden)
        var rowIdCoa = rowData[11] || ''; // id_coa (hidden)
        
        // Extract status value ('y' or 'n') from HTML badge
        var rowStatus = 'y'; // default
        if (rowStatusHtml && rowStatusHtml.indexOf('badge-danger') > -1) {
            rowStatus = 'n';
        } else if (rowStatusHtml && rowStatusHtml.indexOf('badge-success') > -1) {
            rowStatus = 'y';
        }
        
        // Populate form fields
        $("#IdBarangForm").val(rowIdBarang).attr("readonly", "readonly");
        $("#NmBarangForm").val(rowNmBarang);
        $("#NmMsMerekForm").val(rowMerek).attr("readonly", "readonly");
        $("#IdMsItemSatForm").val(rowIdSatuan).trigger('change'); // Use select2 trigger if needed
        $("#KdMsCoaProjectDtForm").val(rowIdCoa).trigger('change'); // Use select2 trigger if needed
        $("#KetBarangForm").val(rowKeterangan);
        $("#StatusBarangForm").val(rowStatus);
    }
    
    function DeleteBarangFromRow(event) {
        // Hide error messages and loading indicator
        $("#PesanError_DelBarang, #BtnReset_DelBarang, #Loading_DelBarang").hide();
        $("#ModalTitle_DelBarang").html("Del Data Barang");
        
        // Get the table instance
        var table = window.barangTable;
        if (!table) {
            alert("Error: Table not initialized");
            return;
        }
        
        // Find the row that contains the clicked button
        var $row = $(event.target).closest('tr');
        var rowData = table.row($row).data();
        
        if (!rowData || rowData.length < 12) {
            alert("Error: Could not retrieve row data");
            return;
        }
        
        // Extract data from row array
        var rowIdBarang = rowData[1]; // Kode Barang
        var rowNmBarang = rowData[2] || ''; // Nama Barang
        var rowMerek = rowData[3] || ''; // Merek
        var rowSatuan = rowData[4] || ''; // Satuan
        var rowAccount = rowData[5] || ''; // Account
        var rowKeterangan = rowData[6] || ''; // Keterangan
        var rowStatusHtml = rowData[7] || ''; // Status
        var rowIdSatuan = rowData[10] || ''; // id_satuan (hidden)
        var rowIdCoa = rowData[11] || ''; // id_coa (hidden)
        
        // Extract status value
        var rowStatus = 'y';
        if (rowStatusHtml && rowStatusHtml.indexOf('badge-danger') > -1) {
            rowStatus = 'n';
        } else if (rowStatusHtml && rowStatusHtml.indexOf('badge-success') > -1) {
            rowStatus = 'y';
        }
        
        // Populate form fields
        $("#IdBarangFormDel").val(rowIdBarang).attr("readonly", "readonly");
        $("#NmBarangFormDel").val(rowNmBarang);
        $("#NmMsMerekFormDel").val(rowMerek).attr("readonly", "readonly");
        $("#IdMsItemSatFormDel").val(rowIdSatuan).attr("readonly", "readonly");
        $("#KdMsCoaProjectDtFormDel").val(rowIdCoa).attr("readonly", "readonly");
        $("#KetBarangFormDel").val(rowKeterangan).attr("readonly", "readonly");
        $("#StatusBarangFormDel").val(rowStatus).attr("readonly", "readonly");
    }
</script>
