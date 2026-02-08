<!doctype html>
<html>

<head>
    <meta charset="utf-8">
    <title>Untitled Document</title>
</head>

<body>
    <div class="row">
        <div class="col-sm">
            <div class="card">
                <div class="card-body">
                    <table id="example2" class="table table-bordered table-hover table-sm" style="width: 100%;">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th style="display:none;">ID</th>
                                <th>Name</th>
                                <th>Address</th>
                                <th style="width: 25%;">Details</th>
                                <th style="width: 20%;">Documentations</th>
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
        // Check if user has input permission (14_y)
        var hasInputPermission = <?php echo (isset($ValidasiInput) && in_array('14_y', $ValidasiInput) ? 'true' : 'false'); ?>;
        
        // Construct backend URL
        var table = $('#example2').DataTable({
            "serverSide": true,
            "processing": true,
            "ajax": {
                "url": "Pages/MasterData/MasterInventory/MasterVendors/backend.php?action=list",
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
                { "data": 2, "name": "name" }, // Name with Remark
                { "data": 3, "name": "address" }, // Address
                { "data": 4, "name": "details", "orderable": false }, // Details
                { "data": 5, "name": "documents", "orderable": false, "searchable": false }, // Documents
                { "data": 6, "name": "action", "orderable": false, "searchable": false, "className": "text-center" }, // Action
                { "data": 7, "name": "status", "visible": false }, // Status (hidden, for reference)
                // Hidden fields for edit/delete operations (indices 8-21)
                { "data": 8, "visible": false }, // nmSupplier
                { "data": 9, "visible": false }, // almtSupplier
                { "data": 10, "visible": false }, // nmCity
                { "data": 11, "visible": false }, // nmCountry
                { "data": 12, "visible": false }, // officeTelp
                { "data": 13, "visible": false }, // faxNo
                { "data": 14, "visible": false }, // pic
                { "data": 15, "visible": false }, // picContact
                { "data": 16, "visible": false }, // emailVendor
                { "data": 17, "visible": false }, // website
                { "data": 18, "visible": false }, // taxId
                { "data": 19, "visible": false }, // npwp
                { "data": 20, "visible": false }, // ketVendor
                { "data": 21, "visible": false } // statusSupplier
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
            "order": [[2, "asc"]], // Default sort by Name (column index 2)
            "columnDefs": [
                {
                    "targets": 6, // Action column
                    "render": function(data, type, row) {
                        // Check if user has input permission
                        if (hasInputPermission) {
                            // User has permission - show enabled buttons
                            var statusHtml = row[7] || ''; // Status badge HTML
                            var editBtn = '<a data-toggle="modal" data-target="#Form_EditVendor" onclick="EditVendorFromRow(event);" class="btn btn-outline-warning btn-xs col-sm text-white" style="margin-bottom: 5px;">Edit</a>';
                            var delBtn = '<a data-toggle="modal" data-target="#Form_DeleteVendor" onclick="DeleteVendorFromRow(event);" class="btn btn-outline-danger btn-xs col-sm text-white" style="margin-bottom: 5px;">Delete</a>';
                            var addDocBtn = '<a data-toggle="modal" data-target="#Form_AddDoc" onclick="AddDocFromRow(event);" class="btn btn-outline-info btn-xs col-sm text-white" style="margin-bottom: 5px;">Add Doc</a>';
                            return '<div class="row"><div class="col-sm-12">' + statusHtml + '</div></div><br>' + editBtn + ' ' + delBtn + ' ' + addDocBtn;
                        } else {
                            // User doesn't have permission - show disabled buttons
                            var statusHtml = row[7] || ''; // Status badge HTML
                            var editBtn = '<a class="btn btn-outline-warning btn-xs col-sm text-white disabled" style="margin-bottom: 5px;">Edit</a>';
                            var delBtn = '<a class="btn btn-outline-danger btn-xs col-sm text-white disabled" style="margin-bottom: 5px;">Del</a>';
                            var addDocBtn = '<a class="btn btn-outline-info btn-xs col-sm text-white disabled" style="margin-bottom: 5px;">Add Doc</a>';
                            return '<div class="row"><div class="col-sm-12">' + statusHtml + '</div></div><br>' + editBtn + ' ' + delBtn + ' ' + addDocBtn;
                        }
                    }
                }
            ]
        });
        
        // Store table reference globally for refresh after CRUD operations
        window.vendorTable = table;
    });
    
    // Helper functions to get row data from DataTables
    function EditVendorFromRow(event) {
        // Hide error messages and loading indicator
        $("#PesanError_EditVendor, #BtnReset_EditVendor, #Loading_EditVendor").hide();
        $("#ModalTitle_EditVendor").html("Edit Vendor");
        
        // Get the table instance
        var table = window.vendorTable;
        if (!table) {
            alert("Error: Table not initialized");
            return;
        }
        
        // Find the row that contains the clicked button
        var $row = $(event.target).closest('tr');
        var rowData = table.row($row).data();
        
        if (!rowData || rowData.length < 22) {
            alert("Error: Could not retrieve row data");
            return;
        }
        
        // Extract data from row array
        // rowData structure: [No, ID, Name, Address, Details, Documents, Action, Status, nmSupplier, almtSupplier, nmCity, nmCountry, officeTelp, faxNo, pic, picContact, emailVendor, website, taxId, npwp, ketVendor, statusSupplier]
        var rowId = rowData[1]; // ID
        var rowNmSupplier = rowData[8] || ''; // nmSupplier
        var rowAlmtSupplier = rowData[9] || ''; // almtSupplier
        var rowNmCity = rowData[10] || ''; // nmCity
        var rowNmCountry = rowData[11] || ''; // nmCountry
        var rowOfficeTelp = rowData[12] || ''; // officeTelp
        var rowFaxNo = rowData[13] || ''; // faxNo
        var rowPic = rowData[14] || ''; // pic
        var rowPicContact = rowData[15] || ''; // picContact
        var rowEmailVendor = rowData[16] || ''; // emailVendor
        var rowWebsite = rowData[17] || ''; // website
        var rowTaxId = rowData[18] || ''; // taxId
        var rowNpwp = rowData[19] || ''; // npwp
        var rowKetVendor = rowData[20] || ''; // ketVendor
        var rowStatusSupplier = rowData[21] || 'y'; // statusSupplier
        
        // Populate form fields
        $("#IdSupplier_FormEdit").val(rowId).attr("readonly", "readonly");
        $("#NmSupplier_FormEdit").val(rowNmSupplier);
        $("#AlmtSupplier_FormEdit").val(rowAlmtSupplier);
        $("#NmCity_FormEdit").val(rowNmCity);
        $("#NmCountry_FormEdit").val(rowNmCountry);
        $("#OfficeTelp_FormEdit").val(rowOfficeTelp);
        $("#FaxNo_FormEdit").val(rowFaxNo);
        $("#Pic_FormEdit").val(rowPic);
        $("#PicContact_FormEdit").val(rowPicContact);
        $("#EmailVendor_FormEdit").val(rowEmailVendor);
        $("#Website_FormEdit").val(rowWebsite);
        $("#TaxId_FormEdit").val(rowTaxId);
        $("#Npwp_FormEdit").val(rowNpwp);
        $("#KetVendor_FormEdit").val(rowKetVendor);
        $("#StatusSupplier_FormEdit").val(rowStatusSupplier);
    }
    
    function DeleteVendorFromRow(event) {
        // Hide error messages and loading indicator
        $("#PesanError_DelVendor, #BtnReset_DelVendor, #Loading_DelVendor").hide();
        $("#ModalTitle_DelVendor").html("Delete Vendor");
        
        // Get the table instance
        var table = window.vendorTable;
        if (!table) {
            alert("Error: Table not initialized");
            return;
        }
        
        // Find the row that contains the clicked button
        var $row = $(event.target).closest('tr');
        var rowData = table.row($row).data();
        
        if (!rowData || rowData.length < 22) {
            alert("Error: Could not retrieve row data");
            return;
        }
        
        // Extract data from row array
        var rowId = rowData[1]; // ID
        var rowNmSupplier = rowData[8] || ''; // nmSupplier
        var rowAlmtSupplier = rowData[9] || ''; // almtSupplier
        var rowNmCity = rowData[10] || ''; // nmCity
        var rowNmCountry = rowData[11] || ''; // nmCountry
        var rowStatusSupplier = rowData[21] || 'y'; // statusSupplier
        
        // Populate delete form fields
        $("#IdSupplier_DelForm").val(rowId).attr("readonly", "readonly");
        $("#NmSupplier_DelForm").val(rowNmSupplier).attr("readonly", "readonly");
        $("#AlmtSupplier_DelForm").val(rowAlmtSupplier).attr("readonly", "readonly");
        $("#NmCity_DelForm").val(rowNmCity).attr("readonly", "readonly");
        $("#NmCountry_DelForm").val(rowNmCountry).attr("readonly", "readonly");
        $("#StatusSupplier_DelForm").val(rowStatusSupplier).attr("readonly", "readonly");
    }
    
    function AddDocFromRow(event) {
        // Hide error messages and loading indicator
        $("#PesanError_AddDoc, #BtnReset_AddDoc, #Loading_AddDoc").hide();
        $("#ModalTitle_AddDoc").html("Add Document");
        $('#Form_AddDoc').modal({
            backdrop: 'static',
            keyboard: false
        });
        
        // Get the table instance
        var table = window.vendorTable;
        if (!table) {
            alert("Error: Table not initialized");
            return;
        }
        
        // Find the row that contains the clicked button
        var $row = $(event.target).closest('tr');
        var rowData = table.row($row).data();
        
        if (!rowData || rowData.length < 22) {
            alert("Error: Could not retrieve row data");
            return;
        }
        
        // Extract data from row array
        var rowId = rowData[1]; // ID (IdSupplier)
        var rowNmSupplier = rowData[8] || ''; // nmSupplier
        
        // Populate form fields
        $("#IdPoHd_FormAddDoc").val(rowId).attr("readonly", "readonly");
        $("#NmSupplier_FormAddDoc").val(rowNmSupplier).attr("readonly", "readonly");
    }
    
    // Delete document function (from old View_Vendors.php)
    function DelDoc(IdTrUpload) {
        $("#PesanError_DelDoc, #BtnReset_DelDoc, #Loading_DelDoc").hide();
        $("#ModalTitle_DelDoc").html("Delete Document");
        $('#Form_DelDoc').modal({
            backdrop: 'static',
            keyboard: false
        });

        var IdTrUpload_view = $("#IdTrUpload_view-" + IdTrUpload).val();
        $("#IdTrUpload_FormDelDoc").val(IdTrUpload_view).attr("readonly", "readonly");

        var IdMsDoc_view = $("#IdMsDoc_view-" + IdTrUpload).val();
        $("#IdMsDoc_FormDelDoc").val(IdMsDoc_view).attr("readonly", "readonly");

        var NmSupplier_view = $("#NmSupplier_view-" + IdTrUpload).val();
        $("#NmSupplier_FormDelDoc").val(NmSupplier_view).attr("readonly", "readonly");

        var FileLokasi_view = $("#FileLokasi_view-" + IdTrUpload).val();
        $("#FileLokasi_FormDelDoc").val(FileLokasi_view).attr("readonly", "readonly");

        var NmFile_view = $("#NmFile_view-" + IdTrUpload).val();
        $("#NmFile_FormDelDoc").val(NmFile_view).attr("readonly", "readonly");
    }
</script>
