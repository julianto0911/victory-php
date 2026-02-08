<div class="row">
    <div class='col-sm'>
        <div class="card">
            <div class="card-body">
                <table id="DpTableId" class="table table-bordered table-hover" style="width:100%;">
            <thead>
                <tr>
                    <th>No</th>
                    <th>PO</th>
                    <th>Vendor</th>
                    <th>Project</th>
                    <th>Type</th>
                    <th>Doc No</th>
                    <th class="text-right">DP Amount</th>
                    <th class="text-right">Reconciled</th>
                    <th class="text-right">Outstanding</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                <!-- Data will be loaded via DataTables server-side processing -->
            </tbody>
        </table>
            </div>
        </div>
    </div>
</div>

<!-- Last klik -->
<style>
    /* Highlight baris terakhir diklik */
    tr.active-view {
        background-color: #3d9970 !important;
        border-left: 4px solid #ff9800;
    }
</style>

<!-- table properties -->
<script>
    $(function() {
        $('#DpTableId').DataTable({
            "processing": true,
            "serverSide": true,
            "ajax": {
                "url": "Pages/Finance/DpRekon/backend.php?action=list",
                "type": "GET",
                "error": function(xhr, error, thrown) {
                    console.error("DataTables error:", error, thrown);
                    if (xhr.responseJSON && xhr.responseJSON.error) {
                        alert("Error loading data: " + xhr.responseJSON.error);
                    }
                }
            },
            "columns": [
                { 
                    "data": 0, // No
                    "orderable": false // Row number, not sortable
                },
                { "data": 1 }, // PO
                { "data": 2 }, // Vendor
                { "data": 3 }, // Project
                { "data": 4 }, // Type
                { "data": 5 }, // Doc No
                { "data": 6, "className": "text-right" }, // DP Amount
                { "data": 7, "className": "text-right" }, // Reconciled
                { "data": 8, "className": "text-right" }, // Outstanding
                { 
                    "data": 9, // Action
                    "orderable": false,
                    "searchable": false,
                    "className": "text-right align-middle"
                },
                // Hidden columns for link generation
                { "data": 10, "visible": false, "orderable": false }, // id_po_spk
                { "data": 11, "visible": false, "orderable": false }, // id_project_po_spk
                { "data": 12, "visible": false, "orderable": false }, // jenis
                { "data": 13, "visible": false, "orderable": false }  // tipe_transaksi
            ],
            "paging": true,
            "lengthChange": true,
            "searching": true,
            "ordering": true,
            "info": true,
            "autoWidth": true,
            "responsive": true,
            "order": [[ 1, "asc" ]],
            "dom": "<'d-flex justify-content-between align-items-center mb-2'lBf>rtip",
            "buttons": [
                {
                    extend: 'excel',
                    className: 'btn btn-secondary btn-xs mr-1',
                    title: 'DP Reconcile',
                    filename: 'DP_Reconcile'
                },
                {
                    extend: 'print',
                    className: 'btn btn-secondary btn-xs mr-1',
                    title: 'DP Reconcile'
                }
            ]
        });
    });
</script>

<!-- last click highlight -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        let lastId = localStorage.getItem('lastView_DpRekon');

        // Kalau ada id terakhir, kasih tanda ke TR
        if (lastId) {
            let lastBtn = document.querySelector(`.view-btnDpRekon[data-id="${lastId}"]`);
            if (lastBtn) {
                lastBtn.closest('tr').classList.add('active-view');
            }
        }

        // Event klik tombol - use event delegation for dynamically loaded content
        $(document).on('click', '.view-btnDpRekon', function() {
            // Hapus tanda dari semua baris
            $('#DpTableId tbody tr').removeClass('active-view');

            // Tambahkan tanda ke baris yang diklik
            $(this).closest('tr').addClass('active-view');

            // Simpan id terakhir ke localStorage
            localStorage.setItem('lastView_DpRekon', $(this).data('id'));
        });
    });
</script>
