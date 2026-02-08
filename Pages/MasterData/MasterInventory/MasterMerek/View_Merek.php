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
                                <th>No</th>
                                <th style="display:none;">ID</th>
                                <th>Merek</th>
                                <th>Keterangan</th>
                                <th class = 'text-center'>Status</th>
                                <th class = 'text-center'>Action</th>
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
            // Check if user has input permission (8_y)
            var hasInputPermission = <?php echo (isset($ValidasiInput) && in_array('8_y', $ValidasiInput) ? 'true' : 'false'); ?>;
            
            // Construct backend URL - handle both direct access and media.php routing
            var currentPath = window.location.pathname;
              
            var table = $('#example2').DataTable({
                "serverSide": true,
                "processing": true,
                "ajax": {
                    "url": "Pages/MasterData/MasterInventory/MasterMerek/backend.php?action=list",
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
                    { "data": 0, "name": "no", "orderable": false }, // No
                    { "data": 1, "name": "id", "visible": false }, // ID (hidden)
                    { "data": 2, "name": "nm_merek" }, // Merek
                    { "data": 3, "name": "ket_merek" }, // Keterangan
                    { "data": 4, "name": "status", "orderable": false, "className": "text-center" }, // Status
                    { "data": 5, "name": "action", "orderable": false, "searchable": false, "className": "text-center" } // Action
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
                "order": [[2, "asc"]], // Default sort by Merek (column index 2)
                "columnDefs": [
                    {
                        "targets": 5, // Action column (index changed after hiding ID)
                        "render": function(data, type, row) {
                            // Check if user has input permission
                            if (hasInputPermission) {
                                // User has permission - show enabled buttons
                                var editBtn = '<a data-toggle="modal" data-target="#Form_EditMerek" onclick="EditMerekFromRow(event);" class="btn btn-warning btn-xs">Edit</a>';
                                var delBtn = '<a data-toggle="modal" data-target="#Form_DeleteMerek" onclick="DeleteMerekFromRow(event);" class="btn btn-danger btn-xs">Del</a>';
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
            window.merekTable = table;
        });
        
        // Helper functions to get row data from DataTables
        function EditMerekFromRow(event) {
            // Hide error messages and loading indicator
            $("#PesanError_EditMerek, #BtnReset_EditMerek, #Loading_EditMerek").hide();
            $("#ModalTitle_EditMerek").html("Edit Merek");
            
            // Get the table instance
            var table = window.merekTable;
            if (!table) {
                alert("Error: Table not initialized");
                return;
            }
            
            // Find the row that contains the clicked button
            var $row = $(event.target).closest('tr');
            var rowData = table.row($row).data();
            
            if (!rowData || rowData.length < 5) {
                alert("Error: Could not retrieve row data");
                return;
            }
            
            // Extract data from row array
            // rowData structure: [No, ID, Merek, Keterangan, Status (HTML), Action]
            var rowId = rowData[1]; // ID (hidden column)
            var rowMerek = rowData[2] || ''; // Merek name
            var rowKeterangan = rowData[3] || ''; // Keterangan/Description
            var rowStatusHtml = rowData[4] || ''; // Status as HTML badge
            
            // Extract status value ('y' or 'n') from HTML badge
            var rowStatus = 'y'; // default
            if (rowStatusHtml && rowStatusHtml.indexOf('badge-danger') > -1) {
                rowStatus = 'n';
            } else if (rowStatusHtml && rowStatusHtml.indexOf('badge-success') > -1) {
                rowStatus = 'y';
            }
            
            // Populate form fields
            $("#IdMsMerekForm").val(rowId).attr("readonly", "readonly");
            $("#NmMsMerekForm").val(rowMerek);
            $("#KetMsMerekForm").val(rowKeterangan);
            $("#StatusMsMerekForm").val(rowStatus);
        }
        
        function DeleteMerekFromRow(event) {
            // Hide error messages and loading indicator
            $("#PesanError_DelMerek, #BtnReset_DelMerek, #Loading_DelMerek").hide();
            $("#ModalTitle_DelMerek").html("Delete Merek");
            
            // Get the table instance
            var table = window.merekTable;
            if (!table) {
                alert("Error: Table not initialized");
                return;
            }
            
            // Find the row that contains the clicked button
            var $row = $(event.target).closest('tr');
            var rowData = table.row($row).data();
            
            if (!rowData || rowData.length < 5) {
                alert("Error: Could not retrieve row data");
                return;
            }
            
            // Extract data from row array
            var rowId = rowData[1]; // ID
            var rowMerek = rowData[2] || ''; // Merek name
            var rowKeterangan = rowData[3] || ''; // Keterangan
            var rowStatusHtml = rowData[4] || ''; // Status as HTML
            
            // Extract status value
            var rowStatus = 'y';
            if (rowStatusHtml && rowStatusHtml.indexOf('badge-danger') > -1) {
                rowStatus = 'n';
            } else if (rowStatusHtml && rowStatusHtml.indexOf('badge-success') > -1) {
                rowStatus = 'y';
            }
            
            // Populate delete form fields
            $("#IdMsMerekDelForm").val(rowId).attr("readonly", "readonly");
            $("#NmMsMerekDelForm").val(rowMerek).attr("readonly", "readonly");
            $("#KetMsMerekDelForm").val(rowKeterangan).attr("readonly", "readonly");
            $("#StatusMsMerekDelForm").val(rowStatus).attr("readonly", "readonly");
        }
    </script>
 
