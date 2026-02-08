<div class="card">
    <div class="card-body">
        <div class="table-responsive p-0">
            <table class="table table-hover table-sm" style="width: 100%;" id="TableCustId">
                <thead>
                    <tr>
                        <th>Code</th>
                        <th></th>
                        <th class="col-sm-2">Name</th>
                        <th class=" col-sm-3">Address</th>
                        <th>Phone</th>
                        <th>Email</th>
                        <th>Tax Doc</th>
                        <th>Tax ID</th>
                        <th>Status</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <!-- Data will be loaded via DataTables AJAX -->
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- table properties -->
<script>
    $(function() {
        $('#TableCustId').DataTable({
            "processing": true,
            "serverSide": true,
            "ajax": {
                "url": "Pages/MasterData/Finance/Customers/backend.php?action=list",
                "type": "GET",
                "error": function(xhr, error, thrown) {
                    console.error("DataTables error:", error, thrown);
                    if (xhr.responseJSON && xhr.responseJSON.error) {
                        alert("Error loading data: " + xhr.responseJSON.error);
                    }
                }
            },
            "paging": true,
            "lengthChange": true,
            "searching": true,
            "ordering": true,
            "info": true,
            "autoWidth": true,
            "responsive": true,
            "pageLength": 10,
            "order": [[0, "asc"]],
            "language": {
                "decimal": ",",
                "thousands": "."
            },
            "buttons": ["copy", "csv", "excel", "pdf", "print"],
            "columnDefs": [
                {
                    "targets": [10, 11, 12, 13, 14, 15, 16, 17, 18, 19], // Hidden columns
                    "visible": false,
                    "searchable": false
                },
                {
                    "targets": 9, // Action column
                    "orderable": false,
                    "searchable": false
                }
            ],
            "columns": [
                { "data": 0 }, // Code
                { "data": 1 }, // Type icon
                { "data": 2 }, // Name
                { "data": 3 }, // Address
                { "data": 4 }, // Phone
                { "data": 5 }, // Email
                { "data": 6 }, // Tax Doc
                { "data": 7 }, // Tax ID
                { "data": 8 }, // Status
                { "data": 9 }, // Action (will be populated by JavaScript)
                { "data": 10 }, // id_customer (hidden)
                { "data": 11 }, // nm_customer (hidden)
                { "data": 12 }, // gelar (hidden)
                { "data": 13 }, // almt_cust (hidden)
                { "data": 14 }, // telp_cust (hidden)
                { "data": 15 }, // email_cust (hidden)
                { "data": 16 }, // type_cust (hidden)
                { "data": 17 }, // type_tax_id (hidden)
                { "data": 18 }, // npwp (hidden)
                { "data": 19 }  // status_cust (hidden)
            ],
            "drawCallback": function(settings) {
                // Add action buttons after table is drawn
                var api = this.api();
                api.rows().every(function() {
                    var row = this.node();
                    var rowData = this.data();
                    var rowIndex = this.index();
                    
                    // Get data from hidden columns
                    var idCustomer = rowData[10];
                    var typeCust = rowData[16];
                    
                    // Create action buttons
                    var actionButtons = '<a data-toggle="modal" data-target="#Form_Edit" onclick="Edit(' + (rowIndex + 1) + ')" class="btn btn-warning btn-xs">Edit</a> ' +
                                      '<a data-toggle="modal" data-target="#Form_Del" onclick="Del(' + (rowIndex + 1) + ')" class="btn btn-danger btn-xs">Del</a>';
                    
                    // Update the action column
                    $(row).find('td:eq(9)').html(actionButtons);
                });
            }
        });
    });
</script>

<!-- edit -->
<script>
    function Edit(Id) {
        $("#PesanError_Edit, #BtnReset_Edit, #Loading_Edit").hide();
        $("#ModalTitle_Edit").html("Edit Customer Data");
        $('#Form_Edit').modal({
            backdrop: 'static',
            keyboard: false
        });

        // Get data from DataTable
        var table = $('#TableCustId').DataTable();
        var rowData = table.row(Id - 1).data();
        
        if (!rowData) {
            alert("Data not found");
            return;
        }

        var typeCust = rowData[16]; // type_cust (hidden column)
        if (typeCust == 1) {
            $("#RadioCom_FormEdit").prop("checked", true);
            $("#RadioInd_FormEdit").prop("checked", false);
        } else if (typeCust == 2) {
            $("#RadioCom_FormEdit").prop("checked", false);
            $("#RadioInd_FormEdit").prop("checked", true);
        } else {
            $("#RadioCom_FormEdit").prop("checked", false);
            $("#RadioInd_FormEdit").prop("checked", false);
        }

        var idCustomer = rowData[10]; // id_customer (hidden)
        $("#IdCustomer_FormEdit").val(idCustomer).attr("readonly", "readonly");

        var statusCust = rowData[19]; // status_cust (hidden)
        $("#StatusCust_FormEdit").val(statusCust);

        var nmCustomer = rowData[11]; // nm_customer (hidden)
        $("#NmCustomer_FormEdit").val(nmCustomer);

        var nmGelar = rowData[12]; // gelar (hidden)
        $("#NmGelar_FormEdit").val(nmGelar);

        var almtCust = rowData[13]; // almt_cust (hidden)
        $("#AlmtCust_FormEdit").val(almtCust);

        var telpCust = rowData[14]; // telp_cust (hidden)
        $("#TelpCust_FormEdit").val(telpCust);

        var emailCust = rowData[15]; // email_cust (hidden)
        $("#EmailCust_FormEdit").val(emailCust);

        var typeTaxId = rowData[17]; // type_tax_id (hidden)
        $("#TypeTaxId_FormEdit").val(typeTaxId);

        var npwp = rowData[18]; // npwp (hidden)
        $("#Npwp_FormEdit").val(npwp);
    }
</script>

<!-- delete -->
<script>
    function Del(Id) {
        $("#PesanError_Del, #BtnReset_Del, #Loading_Del").hide();
        $("#ModalTitle_Del").html("Delete Customer Data");
        $('#Form_Del').modal({
            backdrop: 'static',
            keyboard: false
        });

        // Get data from DataTable
        var table = $('#TableCustId').DataTable();
        var rowData = table.row(Id - 1).data();
        
        if (!rowData) {
            alert("Data not found");
            return;
        }

        var typeCust = rowData[16]; // type_cust (hidden column)
        if (typeCust == 1) {
            $("#RadioCom_FormDel").prop("checked", true);
            $("#RadioInd_FormDel").prop("checked", false);
        } else if (typeCust == 2) {
            $("#RadioCom_FormDel").prop("checked", false);
            $("#RadioInd_FormDel").prop("checked", true);
        } else {
            $("#RadioCom_FormDel").prop("checked", false);
            $("#RadioInd_FormDel").prop("checked", false);
        }

        var idCustomer = rowData[10]; // id_customer (hidden)
        $("#IdCustomer_FormDel").val(idCustomer).attr("readonly", "readonly");

        var statusCust = rowData[19]; // status_cust (hidden)
        $("#StatusCust_FormDel").val(statusCust).attr("readonly", "readonly");

        var nmCustomer = rowData[11]; // nm_customer (hidden)
        $("#NmCustomer_FormDel").val(nmCustomer).attr("readonly", "readonly");

        var nmGelar = rowData[12]; // gelar (hidden)
        $("#NmGelar_FormDel").val(nmGelar).attr("readonly", "readonly");

        var almtCust = rowData[13]; // almt_cust (hidden)
        $("#AlmtCust_FormDel").val(almtCust).attr("readonly", "readonly");

        var telpCust = rowData[14]; // telp_cust (hidden)
        $("#TelpCust_FormDel").val(telpCust).attr("readonly", "readonly");

        var emailCust = rowData[15]; // email_cust (hidden)
        $("#EmailCust_FormDel").val(emailCust).attr("readonly", "readonly");

        var typeTaxId = rowData[17]; // type_tax_id (hidden)
        $("#TypeTaxId_FormDel").val(typeTaxId).attr("readonly", "readonly");

        var npwp = rowData[18]; // npwp (hidden)
        $("#Npwp_FormDel").val(npwp).attr("readonly", "readonly");
    }
</script>
