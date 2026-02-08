<div class="row">
    <div class="col-sm">
        <div class="table-responsive p-0">
            <table class="table table-sm table-hover" id="TableWaitingId">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Asset</th>
                        <th>Location</th>
                        <th>Description</th>
                        <th>Request</th>
                        <th>Asset</th>
                        <th>Damaged</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $q01 = mysqli_query($koneksi, "SELECT
                                                    tr_onsitereq_hd.IdOnsiteReq,
                                                    tr_onsitereq_hd.ReqDate,
                                                    tr_onsitereq_hd.ToDo,
                                                    tr_onsitereq_hd.ReqDesc,
                                                    tr_onsitereq_hd.StatusOnsiteReq,
                                                    tr_onsitereq_hd.LastUpdateBy,
                                                    tr_onsitereq_hd.LastUpdateDate,
                                                    tr_onsitereq_hd.FotoAsset,
                                                    tr_onsitereq_hd.FotoPart,
                                                    tr_onsitereq_hd.IdAssetProject,
                                                    tr_asset_project_hd.NmAsset,
                                                    tr_asset_project_hd.IdProjectLokasiAlat,
                                                    tr_project.NmProject AS NmProjectLokasiAlat
                                                FROM
                                                    tr_onsitereq_hd
                                                    JOIN tr_asset_project_hd ON tr_onsitereq_hd.IdAssetProject = tr_asset_project_hd.IdAssetProject
                                                    JOIN tr_project ON tr_asset_project_hd.IdProjectLokasiAlat = tr_project.IdProject
                                                WHERE
                                                    tr_onsitereq_hd.StatusOnsiteReq = 'a'
                                                ");
                    while ($data_q01 = mysqli_fetch_assoc($q01)) {
                        $IdOnsiteReq = $data_q01['IdOnsiteReq'];
                        $ReqDate = $data_q01['ReqDate'];
                        $ReqDesc = $data_q01['ReqDesc'];
                        $LastUpdateBy = $data_q01['LastUpdateBy'];
                        $LastUpdateDate = $data_q01['LastUpdateDate'];

                        $ToDo = $data_q01['ToDo'];
                        if ($ToDo == 1) {
                            $ToDoKataPakai = 'SPAREPART';
                            $ToDoKata = '<quote class="text-warning">SPAREPART</quote>';
                        } else {
                            $ToDoKataPakai = 'SERVICE & MAINTENANCE';
                            $ToDoKata = '<quote class="text-warning">SERVICE & MAINTENANCE</quote>';
                        }

                        $StatusOnsiteReq = $data_q01['StatusOnsiteReq'];
                        if ($StatusOnsiteReq == 'a') {
                            $StatusKata = '<quote class="text-success">Waiting</quote>';
                        } else if ($StatusOnsiteReq == 'b') {
                            $StatusKata = '<quote class="text-warning">Processed</quote>';
                        } else if ($StatusOnsiteReq == 'v') {
                            $StatusKata = '<quote class="text-danger">Rejected</quote>';
                        }

                        $FotoAsset = $data_q01['FotoAsset'];
                        $FotoPart = $data_q01['FotoPart'];

                        $IdAssetProject = $data_q01['IdAssetProject'];
                        $NmAsset = $data_q01['NmAsset'];

                        $PicPathAsset = 'UploadFile/AssetManagement/ReqLapangan/' . $FotoAsset;
                        $PicPathPart = 'UploadFile/AssetManagement/ReqLapangan/' . $FotoPart;

                        $IdProjectLokasiAlat  = $data_q01['IdProjectLokasiAlat'];
                        $NmProjectLokasiAlat = $data_q01['NmProjectLokasiAlat'];

                        echo '  <tr>
                                    <td>' . $IdOnsiteReq . '</td>
                                    <td>' . $IdAssetProject . '<br>' . $NmAsset .  '</td>
                                    <td>' . $IdProjectLokasiAlat . ' - ' . $NmProjectLokasiAlat . '</td>
                                    <td>' . $ToDoKata . '<br>' . $ReqDesc . '</td>
                                    <td>' . $LastUpdateBy . '<br>' . $LastUpdateDate .  '</td>
                                    <td>
                                        <img src="' . $PicPathAsset . '" alt="Preview" style="width: 100px; height: 100px; cursor: pointer;" data-toggle="modal" data-target="#imgModal" onclick="showImageInModal(this)">
                                    </td>
                                    <td>
                                        <img src="' . $PicPathPart . '" alt="Preview" style="width: 100px; height: 100px; cursor: pointer;" data-toggle="modal" data-target="#imgModal" onclick="showImageInModal(this)">
                                    </td>
                                    <td class="text-center"><a href="media?page=h102&' . ('detail_1=' . $IdOnsiteReq . '&detail_2=' . $TabWindow) . '" class="btn btn-info btn-sm" title="Action"><i class="fa-solid fa-paper-plane"></i></a></td>
                                </tr>
                        ';
                    }
                    ?>

                </tbody>
            </table>
        </div>
    </div>
</div>

<!--- table -->
<script>
    $(function() {
        $('#TableWaitingId').DataTable({
            "paging": true,
            "lengthChange": true,
            "searching": true,
            "ordering": true,
            "info": true,
            "autoWidth": false,
            "responsive": true,
            "language": {
                "decimal": ",",
                "thousands": "."
            },
            "buttons": ["copy", "csv", "excel", "pdf", "print"]
        }).buttons().container().appendTo('#TableWaitingId_wrapper .col-md-6:eq(0)');
    });
</script>



<!-- Modal Gambar -->
<div class="modal fade" id="imgModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl" role="document">
        <div class="modal-content bg-transparent border-0 shadow-none">
            <div class="modal-body text-center p-0">
                <img id="modalImage" src="" alt="Preview" style="max-width: 100%; height: auto;" class="img-fluid rounded">
            </div>
        </div>
    </div>
</div>
<script>
    function showImageInModal(img) {
        var modalImg = document.getElementById("modalImage");
        modalImg.src = img.src;
    }
</script>