<div class="card-body">
    <table id="OutflowTable" class="table table-sm table-hover" style="width: 100%;">
        <thead>
            <tr>
                <th style="width:25%">Document No</th>
                <th >Description</th>
                <th class="text-center" style="width:30%">Total Amount</th>
                <th style="width:5%"></th>
            </tr>
        </thead>
        <tbody>
            <?php
                //include 'View_MpoDetail.php'; //material SPK
                include 'View_Ppo.php'; //Prelim order
                include 'View_Spa.php'; // alat order
                include 'View_Sou.php'; //opname upah
                //include 'View_Sps.php'; //dp and opname spk subkon
            ?>
        </tbody>
    </table>
</div>

<!-- table Properties -->
    <script>
        $(function() {
            $('#OutflowTable').DataTable({
                "paging": false,
                "lengthChange": true,
                "searching": true,
                "ordering": true,
                "info": false,
                "autoWidth": true,
                "responsive": true,
            });
        });
    </script>


