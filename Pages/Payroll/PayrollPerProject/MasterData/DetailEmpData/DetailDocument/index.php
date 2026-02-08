<div class="row">
    <div class="col-sm">
        <div class="row">
            <div class="col-sm">
                <blockquote class='bg-dark quote-secondary'>
                    <dl class="row">
                        <dt class="col-sm-4 text-bold"><?php echo $StatusEmployee_GlobalKata; ?></dt>
                        <dd class="col-sm-8 text-bold"> &nbsp;</dd>
                        <dt class="col-sm-4 text-muted">ID Employee</dt>
                        <dd class="col-sm-8 text-bold"><?php echo $IdEmployee; ?></dd>
                        <dt class="col-sm-4 text-muted">Employee Name</dt>
                        <dd class="col-sm-8 text-bold"><?php echo $NmEmployee_Global; ?></dd>
                    </dl>
                </blockquote>
            </div>
            <div class="col-sm-2">
                <a data-toggle="modal" data-target="#Form_AddDoc" onclick="AddDoc();" class="btn btn-info btn-solid btn-xs col-12"> Add New Document</a>
            </div>
        </div>


        <div class="card-body">
            <div class="row">
                <?php
                $q7 = mysqli_query($koneksi, "SELECT
                                                    tr_transaksi_upload.NmFile,
                                                    tr_transaksi_upload.FileLokasi,
                                                    ms_project_documentations.NmMsDoc,
                                                    tr_transaksi_upload.IdTrUpload
                                                FROM
                                                    tr_transaksi_upload,
                                                    ms_project_documentations
                                                WHERE
                                                    tr_transaksi_upload.TypeTransaksi = 'EMP' AND
                                                    tr_transaksi_upload.DocNumber = '" . $IdEmployee . "' AND
                                                    tr_transaksi_upload.IdMsDoc = ms_project_documentations.IdMsDoc
                                                ");

                $ada_q7 = mysqli_num_rows($q7);

                if ($ada_q7 == 0) {
                ?>
                    <div class="col-sm">
                        <i class="fa-solid fa-circle-info text-warning"></i> No Documents found
                    </div>
                    <?php
                } else {
                    $NoDoc = 1;
                    while ($data_q7 = mysqli_fetch_assoc($q7)) {
                        $NmFile = $data_q7['NmFile'];
                        $FileLokasi = $data_q7['FileLokasi'];
                        $NmMsDoc = $data_q7['NmMsDoc'];
                        $IdTrUpload = $data_q7['IdTrUpload'];


                    ?>
                        <div class="col-sm-2">
                            <div class="row">
                                <div class="col-sm">
                                    <quote class="text-warning text-sm"> <?php echo $NmMsDoc; ?> </quote>
                                </div>
                                <div class="col-sm-1 text-right">
                                    <a data-toggle="modal" data-target="#Form_DelDoc" onclick="DelDoc(<?php echo $NoDoc; ?>);" class="text-danger"> <i class="fa-solid fa-trash-can"></i></a>
                                </div>
                                <div class="col-sm-2 text-right">
                                    <a href="<?php echo $FileLokasi . '/' . $NmFile; ?>" target="_blank"><i class="fa-solid fa-download text-success"></i></a>
                                </div>

                            </div>


                            <?php
                            $fileType_2 = pathinfo($NmFile, PATHINFO_EXTENSION);

                            if ($fileType_2 == 'pdf' or $fileType_2 == 'PDF') {
                            ?>
                                <embed type="application/pdf" src="<?php echo $FileLokasi; ?>/<?php echo $NmFile; ?>" class="col-sm" height="400px"></embed>
                            <?php
                            } else {
                            ?>
                                <a href="<?php echo $FileLokasi . '/' . $NmFile; ?>" data-toggle="lightbox" data-title="<?php echo $NmMsDoc; ?>" data-gallery="gallery">
                                    <img src="<?php echo $FileLokasi . '/' . $NmFile; ?>" class="img-fluid mb-2" alt="<?php echo $NmFile; ?>" />
                                </a>
                            <?php
                            }
                            ?>

                        </div>

                        <input type="number" id="IdTrUpload_view-<?php echo $NoDoc; ?>" value="<?php echo $IdTrUpload; ?>" readonly hidden>
                        <input type="text" id="NmMsDoc_view-<?php echo $NoDoc; ?>" value="<?php echo $NmMsDoc; ?>" readonly hidden>
                        <input type="text" id="FileLokasi_view-<?php echo $NoDoc; ?>" value="<?php echo $FileLokasi; ?>" readonly hidden>
                        <input type="text" id="NmFile_view-<?php echo $NoDoc; ?>" value="<?php echo $NmFile; ?>" readonly hidden>

                <?php
                        $NoDoc++;
                    }
                }




                ?>

            </div>
        </div>





    </div>
</div>

<!-- add new document -->
<script>
    function AddDoc() {
        $("#PesanError_AddDoc, #BtnReset_AddDoc, #Loading_AddDoc").hide();
        $("#ModalTitle_AddDoc").html("Add Document");
        $('#Form_AddDoc').modal({
            backdrop: 'static',
            keyboard: false
        })

        var IdProject_DetailGlobal = $("#IdProject_DetailGlobal").val();
        $("#IdProject_FormAddDoc").val(IdProject_DetailGlobal).attr("readonly", "readonly");

        var IdEmployee_DetailGlobal = $("#IdEmployee_DetailGlobal").val();
        $("#IdEmployee_FormAddDoc").val(IdEmployee_DetailGlobal).attr("readonly", "readonly");

        var NmEmployee_DetailGlobal = $("#NmEmployee_DetailGlobal").val();
        $("#NmEmployee_FormAddDoc").val(NmEmployee_DetailGlobal).attr("readonly", "readonly");
    }
</script>

<!-- delete new document -->
<script>
    function DelDoc(NoDoc) {
        $("#PesanError_DelDoc, #BtnReset_DelDoc, #Loading_DelDoc").hide();
        $("#ModalTitle_DelDoc").html("Delete Document");
        $('#Form_DelDoc').modal({
            backdrop: 'static',
            keyboard: false
        })

        var IdProject_DetailGlobal = $("#IdProject_DetailGlobal").val();
        $("#IdProject_FormDelDoc").val(IdProject_DetailGlobal).attr("readonly", "readonly");

        var IdEmployee_DetailGlobal = $("#IdEmployee_DetailGlobal").val();
        $("#IdEmployee_FormDelDoc").val(IdEmployee_DetailGlobal).attr("readonly", "readonly");

        var NmEmployee_DetailGlobal = $("#NmEmployee_DetailGlobal").val();
        $("#NmEmployee_FormDelDoc").val(NmEmployee_DetailGlobal).attr("readonly", "readonly");

        var IdTrUpload_view = $("#IdTrUpload_view-" + NoDoc).val();
        $("#IdTrUpload_FormDelDoc").val(IdTrUpload_view).attr("readonly", "readonly");

        var NmMsDoc_view = $("#NmMsDoc_view-" + NoDoc).val();
        $("#NmMsDoc_FormDelDoc").val(NmMsDoc_view).attr("readonly", "readonly");

        var FileLokasi_view = $("#FileLokasi_view-" + NoDoc).val();
        $("#FileLokasi_FormDelDoc").val(FileLokasi_view).attr("readonly", "readonly");

        var NmFile_view = $("#NmFile_view-" + NoDoc).val();
        $("#NmFile_FormDelDoc").val(NmFile_view).attr("readonly", "readonly");



    }
</script>