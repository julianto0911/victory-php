<?php
//mengambil status poer tanggal
$q260 = mysqli_query($koneksi, "SELECT
                                        StatusDpo1 AS StatusPerTgl,
                                        SystemNote AS SystemNotePerTgl
                                    FROM
                                        tr_dpo_1
                                    WHERE
                                        IdDpo1  = '$IdPrelimTgl' AND
                                        IdProject = '$IdProject'
                                ");

$data_q260 = mysqli_fetch_assoc($q260);
$StatusPerTgl = $data_q260['StatusPerTgl'];
$SystemNotePerTgl = $data_q260['SystemNotePerTgl'];
?>

<div class="row">
    <div class="col-sm-2">
        <a class="btn btn-secondary btn-solid btn-xs col-sm" href="media?page=J001&<?php echo ('detail_1=' . $IdProject . '&detail_2=5&detail_3=1'); ?>"><i class="fa-solid fa-backward"></i> Back</a>
    </div>
    <div class="col-sm-2">
        <?php
        if ($StatusPerTgl == 'a') {
            if (in_array('109_y', $ValidasiInput)) {
                echo '<a data-toggle="modal" data-target="#Form_SubmitKalender" onclick="SubmitKalender(' . $NoKalender . ');" class="btn btn-outline-success btn-xs col">Submit</a>';
            }
        }

        if ($StatusPerTgl == 'd') {
            if (in_array('109_y', $ValidasiApprove)) {
                echo '<a data-toggle="modal" data-target="#Form_VoidDpo" onclick="VoidDpo(' . $NoKalender . ');" class="btn btn-danger btn-xs col">Void</a>';
            }
        }
        ?>

    </div>
    <div class="col-sm text-right">
        <i class="text-danger"><?php echo $SystemNotePerTgl; ?></i>
    </div>
    <div class="col-sm-2 text-right">
        <?php
        if ($StatusPerTgl == 'a') {
            echo '<span class="badge badge-success text-sm col-sm-6">O P E N</span>';
        } else if ($StatusPerTgl == 'b') {
            echo '<span class="badge badge-info text-sm col-sm-6">SUBMITED</span>';
        } else if ($StatusPerTgl == 'c') {
            echo '<span class="badge badge-warning text-sm col-sm-6">POSTED</span>';
        } else if ($StatusPerTgl == 'd') {
            echo '<span class="badge badge-danger text-sm col-sm-6">PO Released</span>';
        } else if ($StatusPerTgl == 'g') {
            echo '<span class="badge badge-warning text-sm col-sm-6">On Reimburse</span>';
        } else if ($StatusPerTgl == 'h') {
            echo '<span class="badge badge-danger text-sm col-sm-6">Completed</span>';
        } else if ($StatusPerTgl == 'v') {
            echo '<span class="badge badge-danger text-sm col-sm-6">Void</span>';
        }
        ?>
    </div>
</div>

<br>

<!-- picture add -->
<div class="row">
    <?php
    if ($StatusPerTgl == 'a') {
        $TglTerakhir = date('Y-m-d', strtotime("-60 day", strtotime(date("Y-m-d"))));
    ?>
        <div class="col-sm">
            <div class="info-box">
                <div class="info-box-content">
                    <br>
                    <div class="row">
                        <div class="col-sm">
                            <form action="Pages/Project/ProjectPurchaseOrder/Material/MaterialPerProject/DirectPo/Kalender/UploadGambar.php" method="POST" enctype="multipart/form-data" autocomplete="off">
                                <div class="row">
                                    <div class="col-sm-6">
                                        <div class="form-group">
                                            <div class="input-group">
                                                <div class="custom-file">
                                                    <input type="file" class="custom-file-input" id="FotoPrelim" name="FotoPrelim" accept="image/*, .pdf" required />
                                                    <label class="custom-file-label" for="FotoPrelim">Upload Foto atau Document Bukti</label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-sm">
                                        <div class="form-group">
                                            <select class="form-control select2" id="NmPenerima" name="NmPenerima" style="width: 100%;">
                                                <option value="" hidden selected disabled>Vendor</option>
                                                <?php
                                                $q10 = mysqli_query($koneksi, "SELECT IdSupplier, NmSupplier FROM ms_supplier WHERE StatusSupplier = 'y' ORDER BY NmSupplier");
                                                while ($data_q10 = mysqli_fetch_assoc($q10)) {
                                                    $IdSupplier = $data_q10['IdSupplier'];
                                                    $NmSupplier = $data_q10['NmSupplier'];
                                                    echo "<option value=" . $IdSupplier . ">" . $NmSupplier . '-' . $IdSupplier . "</option>";
                                                }
                                                ?>
                                            </select>
                                        </div>
                                    </div>


                                    <div class="col-sm-1">
                                        <?php
                                        if (in_array('109_y', $ValidasiInput) and $TglDoc > $TglTerakhir) {
                                        ?>
                                            <button type="submit" class="btn btn-success col-sm">Add</button>
                                        <?php
                                        } else {
                                        ?>
                                            <a class="btn btn-success col-sm disabled">Add</a>
                                        <?php
                                        }
                                        ?>
                                    </div>

                                </div>

                                <!--
                                <input type="number" name="IdProject_viewAddGambar" value="<?php //echo $IdProject; 
                                                                                            ?>" readonly required hidden>
                                <input type="text" name="TglDoc_viewAddGambar" value="<?php //echo $TglDoc; 
                                                                                        ?>" readonly required hidden>
                                <input type="number" name="IdPrelimTgl_viewAddGambar" value="<?php //echo $IdPrelimTgl; 
                                                                                                ?>" readonly required>
                                -->

                                <input type="number" name="IdProject_viewAddGambar" value="<?php echo $IdProject; ?>" readonly required id="IdProject_viewAddGambar" hidden>
                                <input type="text" name="TglDoc_viewAddGambar" value="<?php echo $TglDoc; ?>" readonly required id="TglDoc_viewAddGambar" hidden>
                                <input type="number" name="IdPrelimTgl_viewAddGambar" value="<?php echo $IdPrelimTgl; ?>" readonly required id="IdPrelimTgl_viewAddGambar" hidden>
                                <input type="text" name="TglDocKata_viewAddGambar" value="<?php echo datetoindo($TglDoc); ?>" readonly required id="TglDocKata_viewAddGambar" hidden>
                                <input type="text" name="NmProject_viewAddGambar" value="<?php echo $NmProject ?>" readonly required id="NmProject_viewAddGambar" hidden>

                            </form>
                        </div>
                    </div>
                </div>
            </div>



        </div>
    <?php
    } else if ($StatusPerTgl == 'c') {
        //Rupiah Pengajuan
        $q5 = mysqli_query($koneksi, "SELECT
                                        Total AS TotalPengajuanViewHarian
                                    FROM
                                        tr_dpo_1
                                    WHERE
                                        IdProject = '" . $IdProject . "' AND
                                        IdDpo1  = '" . $IdPrelimTgl . "' AND
                                        StatusDpo1 = 'c'
                                ");
        $data_q5 = mysqli_fetch_assoc($q5);
        $TotalPengajuanViewHarian = $data_q5['TotalPengajuanViewHarian'];

        //Rupah dalam revisi
        $q6 = mysqli_query($koneksi, "SELECT
                                        SUM(tr_dpo_3.Totalkeluar) AS TotalRevisiViewHarian
                                        FROM
                                        tr_dpo_3,
                                        tr_dpo_2
                                        WHERE
                                        tr_dpo_3.IdProject = '" . $IdProject . "' AND
                                        tr_dpo_3.IdDpo2 = tr_dpo_2.IdDpo2 AND
                                        tr_dpo_2.StatusDpo2 = 'x'  AND
                                        tr_dpo_2.IdDpo1 = '" . $IdPrelimTgl . "' 
                                    ");
        $data_q6 = mysqli_fetch_assoc($q6);
        $TotalRevisiViewHarian = $data_q6['TotalRevisiViewHarian'];

        $TotalOnRevision = $TotalPengajuanViewHarian - $TotalRevisiViewHarian;


    ?>
        <div class="col-sm">
            <div class="card-footer">
                <div class="row">
                    <div class="col-sm-4 col-4">
                        <div class="description-block border-right">
                            <span class="description-header">Transaction</span><br>
                            <span class="description-text"><?php echo number_format($TotalOnRevision, 0, ',', '.'); ?></span>
                        </div>
                    </div>

                    <div class="col-sm-4 col-4">
                        <div class="description-block border-right">
                            <span class="description-header">On Submit</span><br>
                            <span class="description-text"><?php echo number_format($TotalPengajuanViewHarian, 0, ',', '.'); ?></span>
                        </div>
                    </div>

                    <div class="col-sm-4 col-4">
                        <div class="description-block">
                            <span class="description-header">On Revision</span><br>
                            <span class="description-text"><?php echo number_format($TotalRevisiViewHarian, 0, ',', '.'); ?></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    <?php
    }

    ?>

    <!-- code to show error message -->
    <div class="col-sm">
        <?php
        if (!empty($_SESSION['error'])) { ?>
            <div class="callout callout-danger">
                <p><i class="fa-regular fa-rectangle-xmark fa-beat text-danger"></i> &nbsp Last Query failed @ <?php echo date("Y-m-d H:i:s"); ?></p>
                <p><?php echo $_SESSION['error']; ?></p>
            </div>
        <?php unset($_SESSION['error']);
        }
        if (!empty($_SESSION['success'])) { ?>
            <div class="callout callout-success">
                <p><i class="fa-regular fa-square-check fa-beat text-success"></i> &nbsp Last Query Success @ <?php echo date("Y-m-d H:i:s"); ?></p>
                <p><?php echo $_SESSION['success']; ?></p>
            </div>
        <?php unset($_SESSION['success']);
        }
        ?>
        <div id="pesan-sukses" class="callout callout-success"></div>
    </div>

    <input type="number" name="IdProject_viewAddGambar" value="<?php echo $IdProject; ?>" readonly required id="IdProject_viewAddGambar" hidden>
    <input type="text" name="TglDoc_viewAddGambar" value="<?php echo $TglDoc; ?>" readonly required id="TglDoc_viewAddGambar" hidden>
    <input type="number" name="IdPrelimTgl_viewAddGambar" value="<?php echo $IdPrelimTgl; ?>" readonly required id="IdPrelimTgl_viewAddGambar" hidden>
    <input type="text" name="TglDocKata_viewAddGambar" value="<?php echo datetoindo($TglDoc); ?>" readonly required id="TglDocKata_viewAddGambar" hidden>
    <input type="text" name="NmProject_viewAddGambar" value="<?php echo $NmProject ?>" readonly required id="NmProject_viewAddGambar" hidden>
</div>

<!-- tampil foto kanan -->
<div class="row">
    <div class="col-sm">
        <?php
        $q1 = mysqli_query($koneksi, "SELECT
                                        tr_dpo_2.FotoDpo2,
                                        tr_dpo_2.IdDpo2,
                                        tr_dpo_2.IdSupplier,
                                        ms_supplier.NmSupplier AS NmPenerima
                                    FROM
                                        tr_dpo_1,
                                        tr_dpo_2,
                                        ms_supplier
                                    WHERE
                                        tr_dpo_1.IdDpo1 = tr_dpo_2.IdDpo1 AND
                                        tr_dpo_1.IdProject = '" . $IdProject . "'  AND
                                        tr_dpo_1.IdProject = tr_dpo_2.IdProject AND
                                        tr_dpo_1.TglDpo1 = '" . $TglDoc . "' AND
                                        tr_dpo_2.StatusDpo2 = 'a' AND
                                        tr_dpo_2.IdSupplier = ms_supplier.IdSupplier
                                    ORDER BY
                                        tr_dpo_2.IdDpo2 DESC
                                ");
        $ada_q1 = mysqli_num_rows($q1);

        if ($ada_q1 == 0) {
            echo '<br>';
            echo 'No Data Recorded';
        } else {
        ?>
            <div class="row">
                <div class="col-sm">
                    <?php
                    while ($data_q1 = mysqli_fetch_assoc($q1)) {
                        $FotoPrelim1 = $data_q1['FotoDpo2'];
                        $IdPrelim1 = $data_q1['IdDpo2'];
                        $NmPenerima = $data_q1['NmPenerima'];
                        $IdSupplier =  $data_q1['IdSupplier'];

                        //echo 'FotoPrelim1 = ' . $FotoPrelim1 . '<br>';
                        //echo 'IdPrelim1 = ' . $IdPrelim1 . '<br>';
                        //echo 'NmPenerima = ' . $NmPenerima . '<br>';
                        //echo 'IdSupplier = ' . $IdSupplier . '<br>';

                    ?>

                        <div class="card">
                            <div class="card-body">

                                <div class="row">
                                    <!-- gambar kiri -->
                                    <div class="col-sm">

                                        <div class="row">
                                            <div class="col-sm-2">

                                                <!-- form to delete image -->
                                                <form method="POST">
                                                    <div class="row">
                                                        <div class="col-sm">
                                                            <div class="form-group">
                                                                <i class="fa-solid fa-camera text-success"></i> <?php echo strtoupper($IdPrelim1); ?>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="row">
                                                        <div class="col-sm">
                                                            <div class="form-group">
                                                                <i class="fa-regular fa-user text-success"></i> <?php echo strtoupper($NmPenerima); ?>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <br>
                                                    <?php
                                                    if ($StatusPerTgl == 'a') {
                                                        //STATUS MASIH INPUT
                                                        if (in_array('109_y', $ValidasiInput)) {
                                                    ?>
                                                            <div class="row">
                                                                <div class="col-sm">
                                                                    <div class="form-group">
                                                                        <a data-toggle="modal" data-target="#Form_EditFoto" onclick="EditFoto(<?php echo $IdPrelim1; ?>);" class="btn btn-app bg-warning">
                                                                            <i class="fas fa-pen-to-square" style='font-size:15px'></i> Edit
                                                                        </a>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="row">
                                                                <div class="col-sm">
                                                                    <div class="form-group">
                                                                        <a data-toggle="modal" data-target="#Form_DelFoto" onclick="DelFoto(<?php echo $IdPrelim1; ?>);" class="btn btn-app bg-danger">
                                                                            <i class="fas fa-trash-alt" style='font-size:15px'></i> Delete
                                                                        </a>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        <?php
                                                        }
                                                    } else if ($StatusPerTgl == 'c' and in_array('109_y', $ValidasiApprove)) {
                                                        //STATUS VALIDASI
                                                        ?>
                                                        <!--
                                                    <div class="row">
                                                        <div class="col-sm">
                                                            <div class="form-group">
                                                                <a data-toggle="modal" data-target="#Form_GantiBukti" onclick="GantiBukti(<?php echo $IdPrelim1; ?>);" class="btn btn-app bg-warning col-sm">
                                                                    <i class="fas fa-pen-to-square" style='font-size:15px'></i> Ganti Bukti
                                                                </a>
                                                            </div>
                                                        </div>
                                                    </div>
                                                -->

                                                        <div class="row">
                                                            <div class="col-sm">
                                                                <div class="form-group">
                                                                    <a data-toggle="modal" data-target="#Form_Kembalikan" onclick="Kembalikan(<?php echo $IdPrelim1; ?>);" class="btn btn-app bg-danger">
                                                                        <i class="fas fa-solid fa-reply-all" style='font-size:15px'></i> Kembalikan
                                                                    </a>
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <!-- kembalikan disini
                                                    <div class="row">
                                                        <div class="col-sm">
                                                            <div class="form-group">
                                                                <a data-toggle="modal" data-target="#Form_KembaliKeProject" onclick="KembaliKeProject(<?php echo $IdPrelim1; ?>);" class="btn btn-app bg-warning col-sm disabled">
                                                                    <i class="fas fa-solid fa-reply-all" style='font-size:15px'></i>Kembalikan Gelondong
                                                                </a>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    -->
                                                    <?php
                                                    }
                                                    ?>

                                                    <input type="number" name="IdPrelim1_viewDelGambar-<?php echo $IdPrelim1; ?>" id="IdPrelim1_viewDelGambar-<?php echo $IdPrelim1; ?>" value="<?php echo $IdPrelim1; ?>" readonly hidden>
                                                    <input type="number" name="IdProject_viewDelGambar-<?php echo $IdPrelim1; ?>" id="IdProject_viewDelGambar-<?php echo $IdPrelim1; ?>" value="<?php echo $IdProject; ?>" readonly hidden>
                                                    <input type="text" name="TglDoc_viewDelGambar" id="TglDoc_viewDelGambar" value="<?php echo $TglDoc; ?>" readonly hidden>
                                                    <input type="text" name="NmPenerima_viewDelGambar-<?php echo $IdPrelim1; ?>" id="NmPenerima_viewDelGambar-<?php echo $IdPrelim1; ?>" value="<?php echo $NmPenerima; ?>" readonly hidden>
                                                    <input type="number" name="IdSupplier_viewDelGambar-<?php echo $IdPrelim1; ?>" id="IdSupplier_viewDelGambar-<?php echo $IdPrelim1; ?>" value="<?php echo $IdSupplier; ?>" readonly hidden>
                                                    <input type="text" name="FotoPrelim1_viewDelGambar-<?php echo $IdPrelim1; ?>" id="FotoPrelim1_viewDelGambar-<?php echo $IdPrelim1; ?>" value="<?php echo $FotoPrelim1; ?>" readonly hidden>
                                                </form>
                                            </div>
                                            <div class="col-sm text-center">
                                                <?php
                                                $uploadPath2 = "UploadFile/Project/Preliminaries/NotaProyek/$IdProject/$FotoPrelim1";
                                                $fileType2 = pathinfo($uploadPath2, PATHINFO_EXTENSION);

                                                if ($fileType2 == 'pdf' or $fileType2 == 'PDF') {
                                                ?>
                                                    <embed type="application/pdf" src="UploadFile/Project/Material/Dpo/<?php echo $IdProject; ?>/<?php echo $FotoPrelim1; ?>" class="col-sm" width="500px" height="700px"></embed>
                                                <?php
                                                } else {
                                                ?>
                                                    <!-- <img src="UploadFile/Project/Preliminaries/NotaProyek/<?php echo $IdProject; ?>/<?php echo $FotoPrelim1; ?>" width="500px" height="700px"> -->
                                                    <a class="example-image-link text-info" href="UploadFile/Project/Material/Dpo/<?php echo $IdProject; ?>/<?php echo $FotoPrelim1; ?>" data-lightbox="example-set"><img src="UploadFile/Project/Material/Dpo/<?php echo $IdProject; ?>/<?php echo $FotoPrelim1; ?>" width="500px" height="700px"></a>
                                                <?php
                                                }

                                                ?>
                                            </div>
                                        </div>
                                    </div>

                                    <!--detail -->
                                    <div class="col-sm">
                                        <div class="row">
                                            <div class="col-sm">
                                                <div class="card border-success border bg-default">
                                                    <div class="card-body ">
                                                        <form method="post" id="AddDetailId">

                                                            <div id="alert-<?php echo $IdPrelim1; ?>"></div>

                                                            <?php
                                                            if ($StatusPerTgl == 'a') {
                                                            ?>
                                                                <div class="row">
                                                                    <div class="col-sm">
                                                                        <div class="form-group">
                                                                            <select class="form-control select2" id="IdPrelimReqHd-<?php echo $IdPrelim1; ?>" name="IdPrelimReqHd-<?php echo $IdPrelim1; ?>" required style="width:100%">
                                                                                <option value="" hidden selected disabled>Choose One</option>
                                                                                <?php
                                                                                $q250 = mysqli_query($koneksi, "SELECT 
                                                                                                        ms_inventory_barang.IdBarang, 
                                                                                                        ms_inventory_barang.NmBarang,
                                                                                                        ms_inventory_merek.NmMsMerek
                                                                                                    FROM 
                                                                                                        ms_inventory_barang,
                                                                                                        ms_inventory_merek
                                                                                                    WHERE 
                                                                                                        ms_inventory_barang.StatusBarang = 'y' AND
                                                                                                        ms_inventory_merek.IdMsMerek = ms_inventory_barang.IdMsMerek 
                                                                                                    ORDER BY 
                                                                                                        ms_inventory_barang.IdBarang
                                                                                                        
                                                                                                ");

                                                                                while ($data_q250 = mysqli_fetch_assoc($q250)) {
                                                                                    $IdMsPrelim = $data_q250['IdBarang'];
                                                                                    $NmBarang = $data_q250['NmBarang'];
                                                                                    $NmMsMerek = $data_q250['NmMsMerek'];

                                                                                    echo '<option value=' . $IdMsPrelim . '>' . $IdMsPrelim . ' [' . $NmMsMerek . '] ' . $NmBarang . '</option>';
                                                                                }
                                                                                ?>
                                                                            </select>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            <?php
                                                            }
                                                            ?>

                                                            <?php
                                                            if ($StatusPerTgl == 'a') {
                                                            ?>
                                                                <div class="form-group">
                                                                    <div class="row">
                                                                        <div class="col-sm">
                                                                            <input type="text" class="form-control form-control-sm" placeholder="Qty" spellcheck="false" name="Qty-<?php echo $IdPrelim1; ?>" id="Qty-<?php echo $IdPrelim1; ?>">
                                                                        </div>
                                                                        <div class="col-sm">
                                                                            <input type="text" class="form-control form-control-sm" placeholder="Dpp unit price" spellcheck="false" name="NilaiDpp-<?php echo $IdPrelim1; ?>" id="NilaiDpp-<?php echo $IdPrelim1; ?>">
                                                                        </div>
                                                                        <div class="col-sm">
                                                                            <select name="IdPpn-<?php echo $IdPrelim1; ?>" id="IdPpn-<?php echo $IdPrelim1; ?>" class="form-control form-control-sm" style="pointer-events: none;">
                                                                                <option value="" disabled>Pilih PPN </option>
                                                                                <option value="100" selected>No PPN </option>
                                                                                <?php
                                                                                $q3 = mysqli_query($koneksi, "SELECT IdTax as IdPpn, NilaiTax AS PersenPpn, KetTax as KetPpn FROM ms_tax WHERE StatusTax = 'y' AND NmTax = 'PPN' AND IdTax != 100 ORDER BY NmTax");
                                                                                while ($data_q3 = mysqli_fetch_array($q3)) {
                                                                                    $IdPpn = $data_q3['IdPpn'];
                                                                                    $KetPpn = $data_q3['KetPpn'];
                                                                                    $PersenPpn = $data_q3['PersenPpn'];

                                                                                ?>
                                                                                    <option value="<?php echo $IdPpn; ?>,<?php echo $PersenPpn; ?>"><?php echo $KetPpn; ?></option>
                                                                                <?php
                                                                                }
                                                                                ?>
                                                                            </select>
                                                                        </div>
                                                                        <div class="col-sm">
                                                                            <select name="IdPph-<?php echo $IdPrelim1; ?>" id="IdPph-<?php echo $IdPrelim1; ?>" class="form-control form-control-sm" style="pointer-events: none;">
                                                                                <option value="" disabled>Pilih PPH </option>
                                                                                <option value="101" selected>No PPH </option>
                                                                                <?php
                                                                                $q4 = mysqli_query($koneksi, "SELECT IdTax as IdPph, KetTax as KetPph, NilaiTax AS PersenPph  FROM ms_tax WHERE StatusTax = 'y' AND NmTax = 'PPH' AND IdTax != 101 ORDER BY NmTax");
                                                                                while ($data_q4 = mysqli_fetch_array($q4)) {
                                                                                    $IdPph = $data_q4['IdPph'];
                                                                                    $KetPph = $data_q4['KetPph'];
                                                                                    $PersenPph = $data_q4['PersenPph'];

                                                                                ?>
                                                                                    <option value="<?php echo $IdPph; ?>,<?php echo $PersenPph; ?>"><?php echo $KetPph; ?></option>
                                                                                <?php
                                                                                }
                                                                                ?>
                                                                            </select>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            <?php
                                                            }
                                                            ?>

                                                            <?php
                                                            if ($StatusPerTgl == 'a') {
                                                            ?>
                                                                <div class="form-group">
                                                                    <textarea name="KetPrelimReq-<?php echo $IdPrelim1; ?>" id="KetPrelimReq-<?php echo $IdPrelim1; ?>" class="form-control form-control-sm" required spellcheck="false" placeholder="Description (optional)"></textarea>
                                                                </div>
                                                            <?php
                                                            }


                                                            if ($StatusPerTgl == 'a') {
                                                            ?>
                                                                <div class="form-group">
                                                                    <div class="form-group">
                                                                        <div class="input-group input-group-sm">
                                                                            <div class="custom-file">
                                                                                <input type="file" class="custom-file-input" id="FotoBarang-<?php echo $IdPrelim1; ?>" name="FotoBarang-<?php echo $IdPrelim1; ?>">
                                                                                <label class="custom-file-label" for="FotoBarang-<?php echo $IdPrelim1; ?>">Upload Foto Barang (Optional)</label>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            <?php
                                                            }
                                                            ?>

                                                            <input type="number" id="IdProject_FromAddDetail-<?php echo $IdPrelim1; ?>" value="<?php echo $IdProject; ?>" readonly hidden>
                                                            <input type="number" id="IdPrelim1_FromAddDetail-<?php echo $IdPrelim1; ?>" value="<?php echo $IdPrelim1; ?>" readonly hidden>
                                                            <input type="text" id="TglDoc_FromAddDetail-<?php echo $IdPrelim1; ?>" value="<?php echo $TglDoc; ?>" readonly hidden>
                                                            <input type="number" id="IdPrelimTgl_FromAddDetail-<?php echo $IdPrelim1; ?>" value="<?php echo $IdPrelimTgl; ?>" readonly hidden>
                                                            <input type="text" id="StatusPerTgl_FromAddDetail-<?php echo $IdPrelim1; ?>" value="<?php echo $StatusPerTgl; ?>" readonly hidden>

                                                            <div class="form-group">
                                                                <?php
                                                                if ($StatusPerTgl == 'a' and in_array('109_y', $ValidasiInput) and $TglDoc > $TglTerakhir) {
                                                                ?>
                                                                    <div class="row">
                                                                        <input type="button" class="btn btn-success btn-xs col-sm-9" id="submit-<?php echo $IdPrelim1; ?>" name="submit-<?php echo $IdPrelim1; ?>" value="ADD DATA">
                                                                        <button type="reset" id="BtnReset_AddDetail-<?php echo $IdPrelim1; ?>" class="btn btn-danger btn-xs col-sm-3">CLEAR</button>
                                                                    </div>
                                                                <?php
                                                                }
                                                                ?>
                                                            </div>

                                                        </form>
                                                    </div>
                                                </div>


                                                <div id="list">
                                                    <div id="DataList-<?php echo $IdPrelim1; ?>"></div>
                                                </div>

                                            </div>
                                        </div>

                                        <!-- submit detail data -->
                                        <script type="text/javascript">
                                            $('#submit-<?php echo $IdPrelim1; ?>').on('click', function() {
                                                var form_data = new FormData();

                                                form_data.append('IdPrelimReqHd', $("#IdPrelimReqHd-<?php echo $IdPrelim1; ?>").val());
                                                form_data.append('IdProject_FromAddDetail', $("#IdProject_FromAddDetail-<?php echo $IdPrelim1; ?>").val());
                                                form_data.append('IdPrelim1_FromAddDetail', $('#IdPrelim1_FromAddDetail-<?php echo $IdPrelim1; ?>').val());
                                                form_data.append('TglDoc_FromAddDetail', $('#TglDoc_FromAddDetail-<?php echo $IdPrelim1; ?>').val());
                                                form_data.append('IdPrelimTgl_FromAddDetail', $('#IdPrelimTgl_FromAddDetail-<?php echo $IdPrelim1; ?>').val());
                                                form_data.append('KetPrelimReq', $('#KetPrelimReq-<?php echo $IdPrelim1; ?>').val());
                                                form_data.append('Qty', $('#Qty-<?php echo $IdPrelim1; ?>').val());
                                                form_data.append('NilaiDpp', $('#NilaiDpp-<?php echo $IdPrelim1; ?>').val());
                                                form_data.append('IdPph', $('#IdPph-<?php echo $IdPrelim1; ?>').val());
                                                form_data.append('IdPpn', $('#IdPpn-<?php echo $IdPrelim1; ?>').val());

                                                form_data.append('file', $('#FotoBarang-<?php echo $IdPrelim1; ?>').prop('files')[0]);


                                                $.ajax({
                                                    url: 'Pages/Project/ProjectPurchaseOrder/Material/MaterialPerProject/DirectPo/Kalender/AddNewData/SaveDataHarian.php', // <-- point to server-side PHP script 
                                                    dataType: 'text', // <-- what to expect back from the PHP script, if anything
                                                    cache: false,
                                                    contentType: false,
                                                    processData: false,
                                                    data: form_data,
                                                    type: 'post',
                                                    success: function(data) {
                                                        if (data == 'kosong') {
                                                            $('#alert-<?php echo $IdPrelim1; ?>').html('<div class="text-danger"><i class="fa-solid fa-square-xmark"></i> FAILED (Empty Data !)</div><br>');
                                                        } else if (data == 'true') {
                                                            FetchRecord(<?php echo $IdPrelim1; ?>);
                                                            $('#alert-<?php echo $IdPrelim1; ?>').html('<div class="text-success"><i class="fa-solid fa-square-check"></i> Data successfully saved</div><br>');
                                                            $("#BtnReset_AddDetail-<?php echo $IdPrelim1; ?>").click();
                                                        } else if (data == 'StatusBerubah') {
                                                            $('#alert-<?php echo $IdPrelim1; ?>').html('<div class="text-danger"><i class="fa-solid fa-square-xmark"></i> FAILED (Status Tanggal Berubah)</div><br>');
                                                        } else if (data == 'StatusFotoBerubah') {
                                                            $('#alert-<?php echo $IdPrelim1; ?>').html('<div class="text-danger"><i class="fa-solid fa-square-xmark"></i> FAILED (Status Foto Berubah)</div><br>');
                                                        } else if (data == 'KasHabis') {
                                                            $('#alert-<?php echo $IdPrelim1; ?>').html('<div class="text-danger"><i class="fa-solid fa-square-xmark"></i> FAILED (Saldo Kas tidak tersedia)</div><br>');
                                                        } else if (data == 'StatusRapFail') {
                                                            $('#alert-<?php echo $IdPrelim1; ?>').html('<div class="text-danger"><i class="fa-solid fa-square-xmark"></i> FAILED (Budget tidak tersedia)</div><br>');
                                                        } else if (data == 'AdaBarangDouble') {
                                                            $('#alert-<?php echo $IdPrelim1; ?>').html('<div class="text-danger"><i class="fa-solid fa-square-xmark"></i> FAILED (Ada double barang dalam 1 PO)</div><br>');
                                                        } else if (data == 'PajakBeda') {
                                                            $('#alert-<?php echo $IdPrelim1; ?>').html('<div class="text-danger"><i class="fa-solid fa-square-xmark"></i> FAILED (Pajak tidak boleh beda dalam 1 nota)</div><br>');
                                                        } else {
                                                            $('#alert-<?php echo $IdPrelim1; ?>').html('<div class="text-danger">Add Data Failed</div><br>');
                                                        }

                                                    }
                                                });

                                            });
                                        </script>



                                        <!-- fetch data -->
                                        <script type="text/javascript">
                                            $(document).ready(function() {
                                                //menampilkan data saat load
                                                FetchRecord(<?php echo $IdPrelim1; ?>);
                                            })
                                        </script>


                                        <!-- DPP -->
                                        <script type="text/javascript">
                                            var rupiah_<?php echo $IdPrelim1; ?> = document.getElementById('NilaiDpp-<?php echo $IdPrelim1; ?>');
                                            rupiah_<?php echo $IdPrelim1; ?>.addEventListener('keyup', function(e) {
                                                // tambahkan 'Rp.' pada saat form di ketik
                                                // gunakan fungsi formatRupiah() untuk mengubah angka yang di ketik menjadi format angka
                                                rupiah_<?php echo $IdPrelim1; ?>.value = formatRupiah(this.value, '');
                                            });

                                            /* Fungsi formatRupiah */
                                            function formatRupiah(angka, prefix) {
                                                var number_string = angka.replace(/[^,\d]/g, '').toString(),
                                                    split = number_string.split(','),
                                                    sisa = split[0].length % 3,
                                                    rupiah_<?php echo $IdPrelim1; ?> = split[0].substr(0, sisa),
                                                    ribuan = split[0].substr(sisa).match(/\d{3}/gi);

                                                // tambahkan titik jika yang di input sudah menjadi angka ribuan
                                                if (ribuan) {
                                                    separator = sisa ? '.' : '';
                                                    rupiah_<?php echo $IdPrelim1; ?> += separator + ribuan.join('.');
                                                }

                                                rupiah_<?php echo $IdPrelim1; ?> = split[1] != undefined ? rupiah_<?php echo $IdPrelim1; ?> + ',' + split[1] : rupiah_<?php echo $IdPrelim1; ?>;
                                                return prefix == undefined ? rupiah_<?php echo $IdPrelim1; ?> : (rupiah_<?php echo $IdPrelim1; ?> ? '' + rupiah_<?php echo $IdPrelim1; ?> : '');
                                            }
                                        </script>

                                        <!-- Qty -->
                                        <script type="text/javascript">
                                            var rupiah_Qty<?php echo $IdPrelim1; ?> = document.getElementById('Qty-<?php echo $IdPrelim1; ?>');
                                            rupiah_Qty<?php echo $IdPrelim1; ?>.addEventListener('keyup', function(e) {
                                                // tambahkan 'Rp.' pada saat form di ketik
                                                // gunakan fungsi formatRupiah() untuk mengubah angka yang di ketik menjadi format angka
                                                rupiah_Qty<?php echo $IdPrelim1; ?>.value = formatRupiah(this.value, '');
                                            });

                                            /* Fungsi formatRupiah */
                                            function formatRupiah(angka, prefix) {
                                                var number_string = angka.replace(/[^,\d]/g, '').toString(),
                                                    split = number_string.split(','),
                                                    sisa = split[0].length % 3,
                                                    rupiah_Qty<?php echo $IdPrelim1; ?> = split[0].substr(0, sisa),
                                                    ribuan = split[0].substr(sisa).match(/\d{3}/gi);

                                                // tambahkan titik jika yang di input sudah menjadi angka ribuan
                                                if (ribuan) {
                                                    separator = sisa ? '.' : '';
                                                    rupiah_Qty<?php echo $IdPrelim1; ?> += separator + ribuan.join('.');
                                                }

                                                rupiah_Qty<?php echo $IdPrelim1; ?> = split[1] != undefined ? rupiah_Qty<?php echo $IdPrelim1; ?> + ',' + split[1] : rupiah_Qty<?php echo $IdPrelim1; ?>;
                                                return prefix == undefined ? rupiah_Qty<?php echo $IdPrelim1; ?> : (rupiah_Qty<?php echo $IdPrelim1; ?> ? '' + rupiah_Qty<?php echo $IdPrelim1; ?> : '');
                                            }
                                        </script>

                                    </div>
                                </div>
                            </div>
                        </div>


                    <?php
                        //echo 'IdPrelim1 = ' . $IdPrelim1;
                    }
                    ?>
                </div>
            </div>
        <?php
        }
        ?>
    </div>
</div>


<!-- RESPON-->
<?php
if ($StatusPerTgl == 'b' and in_array('109_y', $ValidasiPost)) {
    //APPROVAL PM
?>
    <div class="row">
        <div class="col-sm text-right">
            <a class="btn btn-success btn-solid col-3" data-toggle="modal" data-target="#Form_ResponPm" onclick="ResponPm();"><i class="fa-solid fa-bell fa-beat"></i> Response</a>
        </div>
    </div>
<?php
} else if ($StatusPerTgl == 'c' and in_array('109_y', $ValidasiApprove) and $TotalRevisiViewHarian == 0) {
    //APPROVAL PM
?>
    <div class="row">
        <div class="col-sm text-right">
            <a class="btn btn-success btn-solid col-3" data-toggle="modal" data-target="#Form_ResponOd" onclick="ResponOd();"><i class="fa-solid fa-bell fa-beat"></i> Response</a>
        </div>
    </div>
<?php
}
?>



<script type="text/javascript">
    //fetch menampilkan data detail
    function FetchRecord(id) {
        var IdProject_FromAddDetail = $('#IdProject_FromAddDetail-' + id).val();
        var IdPrelim1_FromAddDetail = $('#IdPrelim1_FromAddDetail-' + id).val();
        var IdPrelimTgl_FromAddDetail = $('#IdPrelimTgl_FromAddDetail-' + id).val();
        var StatusPerTgl_FromAddDetail = $('#StatusPerTgl_FromAddDetail-' + id).val();



        $.ajax({
            type: 'post',
            url: 'Pages/Project/ProjectPurchaseOrder/Material/MaterialPerProject/DirectPo/Kalender/AddNewData/GetDataHarian.php',
            data: {
                IdProject_FromAddDetail: IdProject_FromAddDetail,
                IdPrelim1_FromAddDetail: IdPrelim1_FromAddDetail,
                IdPrelimTgl_FromAddDetail: IdPrelimTgl_FromAddDetail,
                StatusPerTgl_FromAddDetail: StatusPerTgl_FromAddDetail,
            },

            success: function(data) {
                if (data != '') {
                    $('#DataList-' + id).html(data);
                }
            }
        })
    }

    //delete foto
    function DelFoto(id) {
        $("#PesanError_DelFoto, #BtnReset_DelFoto, #Loading_DelFoto").hide();
        $("#ModalTitle_DelFoto").html("Are you sure you want to delete this item ? ");
        $('#Form_DelFoto').modal({
            backdrop: 'static',
            keyboard: false
        });

        //default
        var IdPrelim1_viewDelGambar = $("#IdPrelim1_viewDelGambar-" + id).val();
        $("#IdPrelim1_FormDelFoto").val(IdPrelim1_viewDelGambar).attr("readonly", "readonly");

        var TglDoc_viewDelGambar = $("#TglDoc_viewDelGambar").val();
        $("#TglDoc_FormDelFoto").val(TglDoc_viewDelGambar).attr("readonly", "readonly");

        var IdProject_viewDelGambar = $("#IdProject_viewDelGambar-" + id).val();
        $("#IdProject_FormDelFoto").val(IdProject_viewDelGambar).attr("readonly", "readonly");

        var IdPrelimTgl_FromAddDetail = $("#IdPrelimTgl_FromAddDetail-" + id).val();
        $("#IdPrelimTgl_FormDelFoto").val(IdPrelimTgl_FromAddDetail).attr("readonly", "readonly");

    }

    //edit foto
    function EditFoto(id) {
        $("#PesanError_EditFoto, #BtnReset_EditFoto, #Loading_EditFoto").hide();
        $("#ModalTitle_EditFoto").html("Update Data ? ");
        $('#Form_EditFoto').modal({
            backdrop: 'static',
            keyboard: false
        });

        //default
        var IdPrelim1_viewDelGambar = $("#IdPrelim1_viewDelGambar-" + id).val();
        $("#IdPrelim1_FormEditFoto").val(IdPrelim1_viewDelGambar).attr("readonly", "readonly");

        var TglDoc_viewDelGambar = $("#TglDoc_viewDelGambar").val();
        $("#TglDoc_FormEditFoto").val(TglDoc_viewDelGambar).attr("readonly", "readonly");

        var IdProject_viewDelGambar = $("#IdProject_viewDelGambar-" + id).val();
        $("#IdProject_FormEditFoto").val(IdProject_viewDelGambar).attr("readonly", "readonly");

        var IdPrelimTgl_FromAddDetail = $("#IdPrelimTgl_FromAddDetail-" + id).val();
        $("#IdPrelimTgl_FormEditFoto").val(IdPrelimTgl_FromAddDetail).attr("readonly", "readonly");

        //content
        var IdSupplier_viewDelGambar = $("#IdSupplier_viewDelGambar-" + id).val();
        $("#NmPenerima_FormEditFoto").val(IdSupplier_viewDelGambar).select2();

        var FotoPrelim1_viewDelGambar = $("#FotoPrelim1_viewDelGambar-" + id).val();
        $("#FotoPrelim1_FormEditFoto").val(FotoPrelim1_viewDelGambar);

    }

    //respon PM
    function ResponPm() {
        $("#PesanError_ResponPm, #BtnReset_ResponPm, #Loading_ResponPm").hide();
        $("#ModalTitle_ResponPm").html("PM Approval");
        $('#Form_ResponPm').modal({
            backdrop: 'static',
            keyboard: false
        });

        //default
        var IdProject_viewAddGambar = $("#IdProject_viewAddGambar").val();
        $("#IdProject_FormResponPm").val(IdProject_viewAddGambar).attr("readonly", "readonly");

        var IdPrelimTgl_viewAddGambar = $("#IdPrelimTgl_viewAddGambar").val();
        $("#IdPrelimTgl_FormResponPm").val(IdPrelimTgl_viewAddGambar).attr("readonly", "readonly");


        var TglDoc_viewAddGambar = $("#TglDoc_viewAddGambar").val();
        $("#TglDoc_FormResponPm").val(TglDoc_viewAddGambar).attr("readonly", "readonly");


        //contertn
        var TglDocKata_viewAddGambar = $("#TglDocKata_viewAddGambar").val();
        $("#TglDocKata_FormResponPm").val(TglDocKata_viewAddGambar).attr("readonly", "readonly");

        var NmProject_viewAddGambar = $("#NmProject_viewAddGambar").val();
        $("#NmProject_FormResponPm").val(NmProject_viewAddGambar).attr("readonly", "readonly");




    }

    //respon OD
    function ResponOd() {
        $("#PesanError_ResponOd, #BtnReset_ResponOd, #Loading_ResponOd").hide();
        $("#ModalTitle_ResponOd").html("OD Approval");
        $('#Form_ResponOd').modal({
            backdrop: 'static',
            keyboard: false
        });

        //default
        var IdProject_viewAddGambar = $("#IdProject_viewAddGambar").val();
        $("#IdProject_FormResponOd").val(IdProject_viewAddGambar).attr("readonly", "readonly");

        var IdPrelimTgl_viewAddGambar = $("#IdPrelimTgl_viewAddGambar").val();
        $("#IdPrelimTgl_FormResponOd").val(IdPrelimTgl_viewAddGambar).attr("readonly", "readonly");


        var TglDoc_viewAddGambar = $("#TglDoc_viewAddGambar").val();
        $("#TglDoc_FormResponOd").val(TglDoc_viewAddGambar).attr("readonly", "readonly");


        //content
        var TglDocKata_viewAddGambar = $("#TglDocKata_viewAddGambar").val();
        $("#TglDocKata_FormResponOd").val(TglDocKata_viewAddGambar).attr("readonly", "readonly");

        var NmProject_viewAddGambar = $("#NmProject_viewAddGambar").val();
        $("#NmProject_FormResponOd").val(NmProject_viewAddGambar).attr("readonly", "readonly");




    }

    //VALIDASI --> ganti bukti
    function Kembalikan(id) {
        $("#PesanError_Kembalikan, #BtnReset_Kembalikan, #Loading_Kembalikan").hide();
        $("#ModalTitle_Kembalikan").html("Kembalikan bukti ke proyek");
        $('#Form_Kembalikan').modal({
            backdrop: 'static',
            keyboard: false
        });

        //default
        var IdProject_viewAddGambar = $("#IdProject_viewAddGambar").val();
        $("#IdProject_FormKembalikan").val(IdProject_viewAddGambar).attr("readonly", "readonly");

        var IdPrelimTgl_viewAddGambar = $("#IdPrelimTgl_viewAddGambar").val();
        $("#IdPrelimTgl_FormKembalikan").val(IdPrelimTgl_viewAddGambar).attr("readonly", "readonly");


        var TglDoc_viewAddGambar = $("#TglDoc_viewAddGambar").val();
        $("#TglDoc_FormKembalikan").val(TglDoc_viewAddGambar).attr("readonly", "readonly");


        //content
        var TglDocKata_viewAddGambar = $("#TglDocKata_viewAddGambar").val();
        $("#TglDocKata_FormKembalikan").val(TglDocKata_viewAddGambar).attr("readonly", "readonly");

        var NmProject_viewAddGambar = $("#NmProject_viewAddGambar").val();
        $("#NmProject_FormKembalikan").val(NmProject_viewAddGambar).attr("readonly", "readonly");

        var IdPrelim1_viewDelGambar = $("#IdPrelim1_viewDelGambar-" + id).val();
        $("#IdPrelim1_FormKembalikan").val(IdPrelim1_viewDelGambar).attr("readonly", "readonly");

        var NmPenerima_viewDelGambar = $("#NmPenerima_viewDelGambar-" + id).val();
        $("#NmPenerima_FormKembalikan").val(NmPenerima_viewDelGambar).attr("readonly", "readonly");

    }

    //Validate all
    function Validate(id) {
        $("#PesanError_Validate, #BtnReset_Validate, #Loading_Validate").hide();
        $("#ModalTitle_Validate").html("Validate All data");
        $('#Form_Validate').modal({
            backdrop: 'static',
            keyboard: false
        });

        //default
        var IdProject_viewAddGambar = $("#IdProject_viewAddGambar").val();
        $("#IdProject_FormFormValidate").val(IdProject_viewAddGambar).attr("readonly", "readonly");

        var IdPrelimTgl_viewAddGambar = $("#IdPrelimTgl_viewAddGambar").val();
        $("#IdPrelimTgl_FormValidate").val(IdPrelimTgl_viewAddGambar).attr("readonly", "readonly");


        var TglDoc_viewAddGambar = $("#TglDoc_viewAddGambar").val();
        $("#TglDoc_FormValidate").val(TglDoc_viewAddGambar).attr("readonly", "readonly");

        //content
        var TglDocKata_viewAddGambar = $("#TglDocKata_viewAddGambar").val();
        $("#TglDocKata_FormValidate").val(TglDocKata_viewAddGambar).attr("readonly", "readonly");

        var NmProject_viewAddGambar = $("#NmProject_viewAddGambar").val();
        $("#NmProject_FormValidate").val(NmProject_viewAddGambar).attr("readonly", "readonly");

    }

    //response posting validasi
    function PostValidateResponse(id) {
        $("#PesanError_PostValidateResponse, #BtnReset_PostValidateResponse, #Loading_PostValidateResponse").hide();
        $("#ModalTitle_PostValidateResponse").html("Response");
        $('#Form_PostValidateResponse').modal({
            backdrop: 'static',
            keyboard: false
        });

        //default
        var IdProject_viewAddGambar = $("#IdProject_viewAddGambar").val();
        $("#IdProject_FormPostValidateResponse").val(IdProject_viewAddGambar).attr("readonly", "readonly");

        var IdPrelimTgl_viewAddGambar = $("#IdPrelimTgl_viewAddGambar").val();
        $("#IdPrelimTgl_FormPostValidateResponse").val(IdPrelimTgl_viewAddGambar).attr("readonly", "readonly");


        var TglDoc_viewAddGambar = $("#TglDoc_viewAddGambar").val();
        $("#TglDoc_FormPostValidateResponse").val(TglDoc_viewAddGambar).attr("readonly", "readonly");

        //content
        var TglDocKata_viewAddGambar = $("#TglDocKata_viewAddGambar").val();
        $("#TglDocKata_FormPostValidateResponse").val(TglDocKata_viewAddGambar).attr("readonly", "readonly");

        var NmProject_viewAddGambar = $("#NmProject_viewAddGambar").val();
        $("#NmProject_FormPostValidateResponse").val(NmProject_viewAddGambar).attr("readonly", "readonly");

    }

    //kembalikan ke proyek gelomndongan
    function KembaliKeProject(id) {
        $("#PesanError_KembaliKeProject, #BtnReset_KembaliKeProject, #Loading_KembaliKeProject").hide();
        $("#ModalTitle_KembaliKeProject").html("Kembalikan ke proyek");
        $('#Form_KembaliKeProject').modal({
            backdrop: 'static',
            keyboard: false
        });

        //default
        var IdProject_viewAddGambar = $("#IdProject_viewAddGambar").val();
        $("#IdProject_FormKembaliKeProject").val(IdProject_viewAddGambar).attr("readonly", "readonly");

        var IdPrelimTgl_viewAddGambar = $("#IdPrelimTgl_viewAddGambar").val();
        $("#IdPrelimTgl_FormKembaliKeProject").val(IdPrelimTgl_viewAddGambar).attr("readonly", "readonly");


        var TglDoc_viewAddGambar = $("#TglDoc_viewAddGambar").val();
        $("#TglDoc_FormKembaliKeProject").val(TglDoc_viewAddGambar).attr("readonly", "readonly");


        //content
        var TglDocKata_viewAddGambar = $("#TglDocKata_viewAddGambar").val();
        $("#TglDocKata_FormKembaliKeProject").val(TglDocKata_viewAddGambar).attr("readonly", "readonly");

        var NmProject_viewAddGambar = $("#NmProject_viewAddGambar").val();
        $("#NmProject_FormKembaliKeProject").val(NmProject_viewAddGambar).attr("readonly", "readonly");

        var IdPrelim1_viewDelGambar = $("#IdPrelim1_viewDelGambar-" + id).val();
        $("#IdPrelim1_FormKembaliKeProject").val(IdPrelim1_viewDelGambar).attr("readonly", "readonly");

        var NmPenerima_viewDelGambar = $("#NmPenerima_viewDelGambar-" + id).val();
        $("#NmPenerima_FormKembaliKeProject").val(NmPenerima_viewDelGambar).attr("readonly", "readonly");

    }
</script>

<!-- select2 -->
<script>
    $(function() {
        $('.select2').select2({})
    })
</script>

<!-- submit harian -->
<script>
    function SubmitKalender(id) {
        $("#PesanError_SubmitKalender, #BtnReset_SubmitKalender, #Loading_SubmitKalender").hide();
        $("#ModalTitle_SubmitKalender").html("Submit data");
        $('#Form_SubmitKalender').modal({
            backdrop: 'static',
            keyboard: false
        });

        //default
        var IdProject_view = $("#IdProject_view").val();
        $("#IdProject_FormSubmitKalender").val(IdProject_view).attr("readonly", "readonly");


        //content
        var IdPrelimTgl_viewAddGambar = $("#IdPrelimTgl_viewAddGambar").val();
        $("#IdPrelimTgl_FormSubmitKalender").val(IdPrelimTgl_viewAddGambar).attr("readonly", "readonly");

        var TglDoc_view = $("#TglDoc_view").val();
        $("#TglDoc_FormSubmitKalender").val(TglDoc_view).attr("readonly", "readonly");

        var TglDocKata_viewAddGambar = $("#TglDocKata_viewAddGambar").val();
        $("#TglDocTampil_FormSubmitKalender").val(TglDocKata_viewAddGambar).attr("readonly", "readonly");

        var NmProject_viewAddGambar = $("#NmProject_viewAddGambar").val();
        $("#NmProject_FormSubmitKalender").val(NmProject_viewAddGambar).attr("readonly", "readonly");
    }
</script>

<!-- Void DPO statius yang sudah di approve od -->
<script>
    function VoidDpo(id) {
        $("#PesanError_VoidDpo, #BtnReset_VoidDpo, #Loading_VoidDpo").hide();
        $("#ModalTitle_VoidDpo").html("Void DPO");
        $('#Form_VoidDpo').modal({
            backdrop: 'static',
            keyboard: false
        });

        //default
        var IdProject_view = $("#IdProject_view").val();
        $("#IdProject_FormVoidDpo").val(IdProject_view).attr("readonly", "readonly");


        //content
        var IdPrelimTgl_viewAddGambar = $("#IdPrelimTgl_viewAddGambar").val();
        $("#IdPrelimTgl_FormVoidDpo").val(IdPrelimTgl_viewAddGambar).attr("readonly", "readonly");

        var TglDoc_view = $("#TglDoc_view").val();
        $("#TglDoc_FormVoidDpo").val(TglDoc_view).attr("readonly", "readonly");

        var TglDocKata_viewAddGambar = $("#TglDocKata_viewAddGambar").val();
        $("#TglDocTampil_FormVoidDpo").val(TglDocKata_viewAddGambar).attr("readonly", "readonly");

        var NmProject_viewAddGambar = $("#NmProject_viewAddGambar").val();
        $("#NmProject_FormVoidDpo").val(NmProject_viewAddGambar).attr("readonly", "readonly");
    }
</script>