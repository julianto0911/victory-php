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
                    <table id="example1" class="table table-bordered table-hover" style="width: 100%;">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th style="display:none;">User ID</th>
                                <th>User Full Name</th>
                                <th>Level</th>
                                <th>Branch</th>
                                <th>Division</th>
                                <th>Signature</th>
                                <th class = 'text-center'>Status</th>
                                <th class = 'text-center'>Actions</th>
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
            // Check if user has approve permission (1_y)
            var hasApprovePermission = <?php echo (isset($ValidasiApprove) && in_array('1_y', $ValidasiApprove) ? 'true' : 'false'); ?>;
            
            var table = $('#example1').DataTable({
                "serverSide": true,
                "processing": true,
                "ajax": {
                    "url": "Pages/MasterData/MasterUser/UserLogin/backend.php?action=list",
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
                    { "data": 1, "name": "user_id", "visible": false }, // User ID (hidden)
                    { "data": 2, "name": "user_name" }, // User Full Name
                    { "data": 3, "name": "user_level" }, // Level
                    { "data": 4, "name": "user_location" }, // Branch
                    { "data": 5, "name": "division_name" }, // Division
                    { "data": 6, "name": "signature", "orderable": false }, // Signature
                    { "data": 7, "name": "status", "orderable": false, "className": "text-center" }, // Status
                    { "data": 8, "name": "action", "orderable": false, "searchable": false, "className": "text-center" }, // Action
                    { "data": 9, "name": "id_user_level", "visible": false }, // ID User Level (hidden)
                    { "data": 10, "name": "id_sys_user_loc", "visible": false }, // ID Sys User Loc (hidden)
                    { "data": 11, "name": "id_division", "visible": false }, // ID Division (hidden)
                    { "data": 12, "name": "sign_file", "visible": false } // Sign File (hidden)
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
                "order": [[2, "asc"]], // Default sort by User Full Name (column index 2)
                "columnDefs": [
                    {
                        "targets": 8, // Action column
                        "render": function(data, type, row) {
                            // Check if user has approve permission
                            if (hasApprovePermission) {
                                // User has permission - show enabled buttons
                                var userId = row[1]; // User ID from hidden column
                                var accessBtn = '<a href="media?page=a001&userID=' + userId + '" class="btn btn-info btn-xs">Access</a>';
                                var teamBtn = '<a href="media?page=a004&userID=' + userId + '" class="btn btn-success btn-xs">Team</a>';
                                var editBtn = '<a data-toggle="modal" data-target="#Form_EditUser" onclick="EditUserFromRow(event);" class="btn btn-warning btn-xs">Edit</a>';
                                return accessBtn + ' ' + teamBtn + ' ' + editBtn;
                            } else {
                                // User doesn't have permission - show disabled buttons
                                var accessBtn = '<a class="btn btn-info btn-xs disabled">Access</a>';
                                var editBtn = '<a class="btn btn-warning btn-xs disabled">Edit</a>';
                                return accessBtn + ' ' + editBtn;
                            }
                        }
                    }
                ]
            });
            
            // Store table reference globally for refresh after CRUD operations
            window.userLoginTable = table;
        });
        
        // Helper function to get row data from DataTables for edit
        function EditUserFromRow(event) {
            // Hide error messages and loading indicator
            $("#PesanError_EditUser, #BtnReset_EditUser, #Loading_EditUser").hide();
            $("#ModalTitle_EditUser").html("Edit User");
            
            // Get the table instance
            var table = window.userLoginTable;
            if (!table) {
                alert("Error: Table not initialized");
                return;
            }
            
            // Find the row that contains the clicked button
            var $row = $(event.target).closest('tr');
            var rowData = table.row($row).data();
            
            if (!rowData || rowData.length < 13) {
                alert("Error: Could not retrieve row data");
                return;
            }
            
            // Extract data from row array
            // rowData structure: [No, User ID (hidden), User Name, Level, Branch, Division, Signature (HTML), Status (HTML), Action, ID User Level (hidden), ID Sys User Loc (hidden), ID Division (hidden), Sign File (hidden)]
            var userId = rowData[1]; // User ID (hidden column)
            var userName = rowData[2] || ''; // User name
            var idUserLevel = rowData[9] || ''; // ID User Level (hidden)
            var idSysUserLoc = rowData[10] || ''; // ID Sys User Loc (hidden)
            var idDivision = rowData[11] || ''; // ID Division (hidden)
            var signFile = rowData[12] || ''; // Sign File (hidden)
            var statusHtml = rowData[7] || ''; // Status as HTML badge
            
            // Extract status value ('y' or 'n') from HTML badge
            var statusUser = 'y'; // default
            if (statusHtml && statusHtml.indexOf('badge-danger') > -1) {
                statusUser = 'n';
            } else if (statusHtml && statusHtml.indexOf('badge-success') > -1) {
                statusUser = 'y';
            }
            
            // Populate form fields
            $("#UserIdTable_FormEdit").val(userId).attr("readonly", "readonly");
            $("#UserNameTable_FormEdit").val(userName);
            $("#StatusUser_FormEdit").val(statusUser);
            $("#IdUserLevel_FormEdit").val(idUserLevel);
            $("#IdSysUserLoc_FormEdit").val(idSysUserLoc);
            $("#IdDivision_FormEdit").val(idDivision || '');
            $("#SignFileDba_FormEdit").val(signFile).attr("readonly", "readonly");
        }
    </script>
