<?php
if (!in_array('13_y', $ValidasiAccess)) {
    echo '<i class="fa-solid fa-eye-low-vision"></i> You dont have permission to access this menu';
} else {

?>
    <div class="row form-group">
        <div class="col-sm-2">
            <?php
            if (in_array('13_y', $ValidasiInput)) {
            ?>
                <button type="button" class="btn btn-xs btn-info  text-white col-sm" id="Btn_GenFp" data-toggle="modal" data-target="#Form_GenFp">Generate</button>
            <?php
            } else {
            ?>
                <button class="btn btn-xs btn-outline-info text-white col-sm disabled">Generate</button>
            <?php
            }
            ?>
        </div>
    </div>

    <div class="row">
        <div class="col-sm">
            <table class="table table-sm table-hover" style="width: 100%;" id="TableFpId">
                <thead>
                    <tr>
                        <th>Tahun</th>
                        <th>Nomor Faktur</th>
                        <th>Status</th>
                        <th>Generate</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $q1 = mysqli_query($koneksi, "SELECT
                                                    NoFaktur,
                                                    TahunFaktur,
                                                    StatusFaktur,
                                                    GenerateBy,
                                                    GenerateDate
                                                FROM
                                                    tr_fakturpajak
                                            ");
                    while ($data_q1 = mysqli_fetch_assoc($q1)) {
                        $NoFaktur = $data_q1['NoFaktur'];
                        $TahunFaktur = $data_q1['TahunFaktur'];
                        $StatusFaktur = $data_q1['StatusFaktur'];
                        $GenerateBy = $data_q1['GenerateBy'];
                        $GenerateDate = $data_q1['GenerateDate'];

                        if ($StatusFaktur == 'O') {
                            $StatusFakturKata = '<quote class="text-success">Available</quote>';
                        } else if ($StatusFaktur == 'U') {
                            $StatusFakturKata = '<quote class="text-danger"> Used</quote>';
                        }
                    ?>
                        <tr>
                            <td scope="row"><?php echo $TahunFaktur; ?></td>
                            <td scope="row"><?php echo $NoFaktur; ?></td>
                            <td scope="row"><?php echo $StatusFakturKata; ?></td>
                            <td scope="row"><?php echo $GenerateBy . ' @ ' . $GenerateDate; ?></td>
                        </tr>
                    <?php
                    }
                    ?>
                </tbody>
            </table>

            <script>
                $(function() {
                    $('#TableFpId').DataTable({
                        "paging": true,
                        "lengthChange": true,
                        "searching": true,
                        "ordering": true,
                        "info": true,
                        "autoWidth": true,
                        "responsive": true,
                        "pageLength": 10,
                        "order": [
                            [2, "desc"],
                            [1, "asc"]
                        ],
                        "language": {
                            "decimal": ",",
                            "thousands": "."
                        },
                        "buttons": ["copy", "csv", "excel", "pdf", "print"]
                    }).buttons().container().appendTo('#TableFpId_wrapper .col-md-6:eq(0)');
                });
            </script>
        </div>
    </div>
<?php
}
?>