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
                    <table id="Table-Tukang" class="table table-bordered table-hover" style="width: 100%;">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Tukang</th>
                                <th>Identitas</th>
                                <th>Alamat</th>
                                <th>Contact</th>
                                <th>Tax</th>
                                <th>Spesifikasi</th>
                                <th>Keterangan</th>
                                <th>Status</th>
                                <th>Action</th>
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
        // Check if user has input permission (18_y)
        var hasInputPermission = <?php echo (isset($ValidasiInput) && in_array('18_y', $ValidasiInput) ? 'true' : 'false'); ?>;
        var hasPostPermission = <?php echo (isset($ValidasiPost) && in_array('18_y', $ValidasiPost) ? 'true' : 'false'); ?>;
        
        var table = $('#Table-Tukang').DataTable({
            "serverSide": true,
            "processing": true,
            "ajax": {
                "url": "Pages/MasterData/Project/Upah/MasterTukang/backend.php?action=list",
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
                { "data": 1, "name": "tukang", "orderable": false }, // Tukang
                { "data": 2, "name": "identitas", "orderable": false }, // Identitas
                { "data": 3, "name": "alamat" }, // Alamat
                { "data": 4, "name": "contact", "orderable": false }, // Contact
                { "data": 5, "name": "tax", "orderable": false }, // Tax
                { "data": 6, "name": "spesifikasi" }, // Spesifikasi
                { "data": 7, "name": "keterangan" }, // Keterangan
                { "data": 8, "name": "status", "orderable": false, "className": "text-center" }, // Status
                { "data": 9, "name": "action", "orderable": false, "searchable": false, "className": "text-center" }, // Action
                // Hidden columns for form population
                { "data": 10, "name": "id_mandor", "visible": false }, // id_mandor (hidden)
                { "data": 11, "name": "nm_mandor", "visible": false }, // nm_mandor (hidden)
                { "data": 12, "name": "jenis_id_pengenal", "visible": false }, // jenis_id_pengenal (hidden)
                { "data": 13, "name": "no_id_pengenal", "visible": false }, // no_id_pengenal (hidden)
                { "data": 14, "name": "almt_mandor", "visible": false }, // almt_mandor (hidden)
                { "data": 15, "name": "foto_id_mandor", "visible": false }, // foto_id_mandor (hidden)
                { "data": 16, "name": "no_hp_mandor", "visible": false }, // no_hp_mandor (hidden)
                { "data": 17, "name": "no_kontak_cadangan", "visible": false }, // no_kontak_cadangan (hidden)
                { "data": 18, "name": "id_tukang_hd", "visible": false }, // id_tukang_hd (hidden)
                { "data": 19, "name": "npwp_mandor", "visible": false }, // npwp_mandor (hidden)
                { "data": 20, "name": "ket_mandor", "visible": false }, // ket_mandor (hidden)
                { "data": 21, "name": "status_mandor", "visible": false }, // status_mandor (hidden)
                { "data": 22, "name": "foto_diri_mandor", "visible": false }, // foto_diri_mandor (hidden)
                { "data": 23, "name": "foto_npwp", "visible": false } // foto_npwp (hidden)
            ],
            "paging": true,
            "lengthChange": true,
            "searching": true,
            "ordering": true,
            "info": true,
            "autoWidth": false,
            "responsive": true,
            "pageLength": 25,
            "lengthMenu": [[10, 25, 50, 100], [10, 25, 50, 100]],
            "order": [[0, "asc"]], // Default sort by No
            "columnDefs": [
                {
                    "targets": 3, // Alamat column
                    "width": "20%"
                },
                {
                    "targets": 4, // Contact column
                    "width": "10%"
                },
                {
                    "targets": 9, // Action column
                    "width": "6%",
                    "render": function(data, type, row) {
                        var buttons = '';
                        // Check if user has input permission
                        if (hasInputPermission) {
                            buttons += '<a data-toggle="modal" data-target="#Form_EditTukang" onclick="EditTukangFromRow(event);" class="btn btn-warning btn-xs">Edit</a> ';
                        } else {
                            buttons += '<a class="btn btn-warning btn-xs disabled">Edit</a> ';
                        }
                        
                        // Check if user has post permission
                        if (hasPostPermission) {
                            buttons += '<a data-toggle="modal" data-target="#Form_DelTukang" onclick="DeleteTukangFromRow(event);" class="btn btn-danger btn-xs">Del</a>';
                        } else {
                            buttons += '<a class="btn btn-danger btn-xs disabled">Del</a>';
                        }
                        
                        return buttons;
                    }
                }
            ]
        });
        
        // Store table reference globally for refresh after CRUD operations
        window.tukangTable = table;
    });
    
    // Helper functions to get row data from DataTables
    function EditTukangFromRow(event) {
        // Hide error messages and loading indicator
        $("#PesanError_EditTukang, #BtnReset_EditTukang, #Loading_EditTukang").hide();
        $("#ModalTitle_EditTukang").html("Edit Tukang");
        
        // Get the table instance
        var table = window.tukangTable;
        if (!table) {
            alert("Error: Table not initialized");
            return;
        }
        
        // Find the row that contains the clicked button
        var $row = $(event.target).closest('tr');
        var rowData = table.row($row).data();
        
        if (!rowData || rowData.length < 24) {
            alert("Error: Could not retrieve row data");
            return;
        }
        
        // Extract data from row array
        // rowData structure: [No, Tukang (HTML), Identitas (HTML), Alamat, Contact (HTML), Tax (HTML), Spesifikasi, Keterangan, Status (HTML), Action, id_mandor, nm_mandor, jenis_id_pengenal, no_id_pengenal, almt_mandor, foto_id_mandor, no_hp_mandor, no_kontak_cadangan, id_tukang_hd, npwp_mandor, ket_mandor, status_mandor, foto_diri_mandor, foto_npwp]
        var rowIdMandor = rowData[10]; // id_mandor (hidden)
        var rowNmMandor = rowData[11] || ''; // nm_mandor (hidden)
        var rowJenisIdPengenal = rowData[12] || ''; // jenis_id_pengenal (hidden)
        var rowNoIdPengenal = rowData[13] || ''; // no_id_pengenal (hidden)
        var rowAlmtMandor = rowData[14] || ''; // almt_mandor (hidden)
        var rowFotoIdMandor = rowData[15] || ''; // foto_id_mandor (hidden)
        var rowNoHpMandor = rowData[16] || ''; // no_hp_mandor (hidden)
        var rowNoKontakCadangan = rowData[17] || ''; // no_kontak_cadangan (hidden)
        var rowIdTukangHd = rowData[18] || ''; // id_tukang_hd (hidden)
        var rowNpwpMandor = rowData[19] || ''; // npwp_mandor (hidden)
        var rowKetMandor = rowData[20] || ''; // ket_mandor (hidden)
        var rowStatusMandor = rowData[21] || 'y'; // status_mandor (hidden)
        
        // Populate form fields
        $("#IdMandor_FormEdit").val(rowIdMandor).attr("readonly", "readonly");
        $("#NmMandor_FormEdit").val(rowNmMandor);
        $("#JenisIdPengenal_FormEdit").val(rowJenisIdPengenal);
        $("#NoIdPengenal_FormEdit").val(rowNoIdPengenal);
        $("#AlmtMandor_FormEdit").val(rowAlmtMandor);
        $("#NoHpMandor_FormEdit").val(rowNoHpMandor);
        $("#NoKontakCadangan_FormEdit").val(rowNoKontakCadangan);
        $("#IdTukangHd_FormEdit").val(rowIdTukangHd).trigger('change'); // Use select2 trigger if needed
        $("#NpwpMandor_FormEdit").val(rowNpwpMandor);
        $("#KetMandor_FormEdit").val(rowKetMandor);
        $("#StatusMandor_FormEdit").val(rowStatusMandor);
    }
    
    function DeleteTukangFromRow(event) {
        // Hide error messages and loading indicator
        $("#PesanError_DelTukang, #BtnReset_DelTukang, #Loading_DelTukang").hide();
        $("#ModalTitle_DelTukang").html("Del Tukang");
        
        // Get the table instance
        var table = window.tukangTable;
        if (!table) {
            alert("Error: Table not initialized");
            return;
        }
        
        // Find the row that contains the clicked button
        var $row = $(event.target).closest('tr');
        var rowData = table.row($row).data();
        
        if (!rowData || rowData.length < 24) {
            alert("Error: Could not retrieve row data");
            return;
        }
        
        // Extract data from row array
        var rowIdMandor = rowData[10]; // id_mandor (hidden)
        var rowNmMandor = rowData[11] || ''; // nm_mandor (hidden)
        var rowJenisIdPengenal = rowData[12] || ''; // jenis_id_pengenal (hidden)
        var rowNoIdPengenal = rowData[13] || ''; // no_id_pengenal (hidden)
        var rowAlmtMandor = rowData[14] || ''; // almt_mandor (hidden)
        var rowNoHpMandor = rowData[16] || ''; // no_hp_mandor (hidden)
        var rowIdTukangHd = rowData[18] || ''; // id_tukang_hd (hidden)
        var rowNpwpMandor = rowData[19] || ''; // npwp_mandor (hidden)
        var rowKetMandor = rowData[20] || ''; // ket_mandor (hidden)
        var rowStatusMandor = rowData[21] || 'y'; // status_mandor (hidden)
        
        // Populate form fields
        $("#IdMandor_FormDel").val(rowIdMandor).attr("readonly", "readonly");
        $("#NmMandor_FormDel").val(rowNmMandor).attr("readonly", "readonly");
        $("#JenisIdPengenal_FormDel").val(rowJenisIdPengenal).attr("readonly", "readonly");
        $("#NoIdPengenal_FormDel").val(rowNoIdPengenal).attr("readonly", "readonly");
        $("#AlmtMandor_FormDel").val(rowAlmtMandor).attr("readonly", "readonly");
        $("#NoHpMandor_FormDel").val(rowNoHpMandor).attr("readonly", "readonly");
        $("#IdTukangHd_FormDel").val(rowIdTukangHd).attr("readonly", "readonly");
        $("#NpwpMandor_FormDel").val(rowNpwpMandor).attr("readonly", "readonly");
        $("#KetMandor_FormDel").val(rowKetMandor).attr("readonly", "readonly");
        $("#StatusMandor_FormDel").val(rowStatusMandor).attr("readonly", "readonly");
    }
</script>
