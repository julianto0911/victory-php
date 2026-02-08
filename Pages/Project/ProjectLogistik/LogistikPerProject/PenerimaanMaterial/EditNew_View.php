<?php
//mengambil data tr_gr_hd
$q100 = mysqli_query($koneksi, "SELECT 
                                    tr_gr_hd.StatusGrHd,
                                    tr_gr_hd.IdSupplier,
                                    ms_supplier.NmSupplier,
                                    tr_gr_hd.IdPoHd,
                                    tr_gr_hd.TglGrHd,
                                    tr_gr_hd.TglSuratJalan,
                                    tr_gr_hd.NoSuratJalan,
                                    tr_gr_hd.Doc1 AS FotoSuratJalan
                                FROM
                                    tr_gr_hd,
                                    ms_supplier
                                WHERE
                                    tr_gr_hd.IdGrHd  = '" . $IdGrHd . "' AND
                                    tr_gr_hd.IdProject = '" . $IdProject . "' AND
                                    tr_gr_hd.IdSupplier = ms_supplier.IdSupplier 

                            ");
$data_q100 = mysqli_fetch_assoc($q100);
$StatusGrHd = $data_q100['StatusGrHd'];
$IdSupplier = $data_q100['IdSupplier'];
$NmSupplier = $data_q100['NmSupplier'];
$IdPoHd = $data_q100['IdPoHd'];
$TglGrHd = $data_q100['TglGrHd'];
$TglSuratJalan  = $data_q100['TglSuratJalan'];
$NoSuratJalan = $data_q100['NoSuratJalan'];
$FotoSuratJalan = $data_q100['FotoSuratJalan'];

$FileLokasiSj = 'UploadFile/Logistik/PenerimaanMaterial/Document/' . $IdProject . '/' . $FotoSuratJalan;

?>
<div class="row">
    <?php
    if ($StatusGrHd == 'a') {
        if (in_array('29_y', $ValidasiInput)) {
    ?>
            <div class="col-sm-2">
                <div class="form-group">
                    <input type="submit" name="Save_EditNew" value="Save Data" class='btn btn-success btn-xs col-sm' onclick="return confirm('Apakah anda yakin akan save data ini ?');" />
                </div>
            </div>
            <div class="col-sm-2">
                <div class="form-group">
                    <input type="submit" name="Save_SumbitNew" value="Sumbit Now" class='btn btn-info btn-xs col-sm' onclick="return confirm('Apakah anda yakin akan sumbit data ini dan meminta kepala gudang untuk menjalankan ?');" />
                </div>
            </div>
        <?php
        }
    } else if ($StatusGrHd == 'e') {
        if (in_array('29_y', $ValidasiInput) or in_array('29_y', $ValidasiPost)) {
        ?>
            <div class="col-sm-2">
                <div class="form-group">
                    <input type="submit" name="Save_Reopen" value="Reopen" class='btn btn-outline-info btn-xs col-sm' onclick="return confirm('Apakah anda yakin akan membuka kembali data ini ?');" />
                </div>
            </div>
        <?php
        }
        if (in_array('29_y', $ValidasiPost)) {
        ?>
            <div class="col-sm-2">
                <div class="form-group">
                    <input type="submit" name="Save_Posting" value="Posting" class='btn btn-success btn-xs col-sm' onclick="return confirm('Apakah anda yakin akan melakukan posting ?. Transaksi yang sudah diposting tidak dapat direvisi kembali');" />
                </div>
            </div>
        <?php
        }
        ?>
    <?php
    }
    ?>

    <div class="col-sm-1 text-right">
        <?php
        if ($StatusGrHd == 'b') {
            if (in_array('29_y', $ValidasiApprove)) {
                echo '<div class="col-sm">';
                echo '<input type="submit" name="Save_Revoke" value="Revoke" class="btn btn-danger btn-xs col-sm form-group" onclick="return confirm(`Transaksi ini akan membalikan jurnal. Apakah anda yakin akan melanjutkan ?`);" />';
                echo ' </div>';
            }
        }
        ?>
    </div>

    <div class="col-sm text-right">
        <?php
        if ($StatusGrHd == 'a') {
            echo '<i class="fa-solid fa-lock-open text-success"></i> &nbsp; OPEN';
        } else if ($StatusGrHd == 'e') {
            echo '<i class="fa-solid fa-lock text-warning"></i> &nbsp; MENUNGGU POSTING';
        } else if ($StatusGrHd == 'b') {
            echo '<i class="fa-solid fa-lock text-warning"></i> &nbsp; MENUNGGU MATCHING';
        } else if ($StatusGrHd == 'c') {
            echo '<i class="fa-solid fa-lock text-danger"></i> &nbsp;  COMPLETED';
        } else if ($StatusGrHd == 'v') {
            echo '<i class="fa-solid fa-ban text-danger"></i> &nbsp; REVOKE';
        }
        ?>
    </div>
</div>

<div class="row">
    <!-- DETAIL PENERIMAAN BARANG -->
    <div class="col-sm">
        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col-sm">
                        <table class="table table-sm table-hover" style="width: 100%;">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Do</th>
                                    <th>Item Code</th>
                                    <th>Item Name</th>
                                    <th>Brand</th>
                                    <th>Uom</th>
                                    <th class="text-right">Purchase</th>
                                    <th class="text-right">Parsial</th>
                                    <th class="col-2 text-right">Received</th>
                                    <th class="col-2 text-center">Photo</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $FileLokasiBarang = 'UploadFile/Logistik/PenerimaanMaterial/Barang/' . $IdProject . '/';
                                $no = 1;
                                $q3 = mysqli_query($koneksi, "SELECT
                                                    tr_po_dt.IdBarang,
                                                    ms_inventory_barang.NmBarang,
                                                    ms_inventory_merek.NmMsMerek,
                                                    ms_item_satuan.NmMsItemSat,
                                                    tr_po_dt.QtyOrder AS Qty_po,
                                                    tr_po_request_dt.IdPoReqDt,
                                                    tr_po_hd.StatusPoHd,
                                                    tr_po_request_dt.QtyPoReq,
                                                    tr_po_dt.IdPoDt,
                                                    tr_po_dt.QtyOrder
                                                FROM
                                                    tr_po_dt,
                                                    ms_inventory_barang,
                                                    ms_inventory_merek,
                                                    ms_item_satuan,
                                                    tr_po_request_dt,
                                                    tr_po_hd
                                                WHERE
                                                    tr_po_dt.IdPoHd = '" . $IdPoHd . "' AND
                                                    tr_po_dt.StatusPoDt in('a','b','c') AND
                                                    ms_inventory_barang.IdBarang = tr_po_dt.IdBarang AND
                                                    ms_inventory_barang.IdMsMerek = ms_inventory_merek.IdMsMerek AND
                                                    ms_inventory_barang.IdMsItemSat = ms_item_satuan.IdMsItemSat AND
                                                    tr_po_dt.IdPoReqDt = tr_po_request_dt.IdPoReqDt AND
                                                    tr_po_hd.IdPoHd = tr_po_dt.IdPoHd 
                                            ");

                                while ($data_q3 = mysqli_fetch_array($q3)) {
                                    $IdBarang = $data_q3['IdBarang'];
                                    $NmBarang = $data_q3['NmBarang'];
                                    $NmMsMerek =  $data_q3['NmMsMerek'];
                                    $NmMsItemSat =  $data_q3['NmMsItemSat'];
                                    $IdPoReqDt  =  $data_q3['IdPoReqDt']; // id po request
                                    $QtyPoReq =  $data_q3['QtyPoReq'];
                                    $StatusPoHd =  $data_q3['StatusPoHd'];
                                    $Qty_po = $data_q3['Qty_po'];

                                    $IdPoDt = $data_q3['IdPoDt']; //id po detail
                                    $QtyOrder = $data_q3['QtyOrder'];


                                    //mengambiul gr ini
                                    $q5 = mysqli_query($koneksi, "SELECT
                                                                            tr_gr_dt.QtyTerima AS QtyTerima_ThisGr,
                                                                            tr_gr_dt.FotoBarang AS FotoBarang_ThisGr,
                                                                            tr_gr_dt.IdGrDt as IdGrDt_ThisGr
                                                                        FROM
                                                                            tr_gr_dt
                                                                        WHERE
                                                                            tr_gr_dt.IdGrHd = '" . $IdGrHd . "' AND
                                                                            tr_gr_dt.IdPoReqDt = '" . $IdPoReqDt . "' AND
                                                                            tr_gr_dt.IdBarang = '" . $IdBarang . "'
                                                                    ");
                                    $data_q5 = mysqli_fetch_assoc($q5);
                                    $QtyTerima_ThisGr = $data_q5['QtyTerima_ThisGr'];
                                    $FotoBarang_ThisGr = $data_q5['FotoBarang_ThisGr'];
                                    $IdGrDt_ThisGr = $data_q5['IdGrDt_ThisGr'];

                                    //cek penerimaan sebeumbnya
                                    if ($StatusPoHd == 'c' or $StatusPoHd == 'e' or $StatusPoHd == 'd') {
                                        //echo 'IdPoHd = ' . $IdPoHd . '<br>';
                                        //echo 'IdPoReqDt = ' . $IdPoReqDt . '<br>';

                                        // barng sudah diterima sebagian
                                        $q4 = mysqli_query($koneksi, "SELECT 
                                                                            sum(tr_gr_dt.QtyTerima) AS Qty_terimaSebelumnya
                                                                        FROM
                                                                            tr_gr_dt,
                                                                            tr_gr_hd
                                                                        WHERE
                                                                            tr_gr_dt.IdGrHd = tr_gr_hd.IdGrHd AND
                                                                            tr_gr_hd.IdPoHd = '" . $IdPoHd . "' AND
                                                                            tr_gr_dt.IdPoReqDt = '" . $IdPoReqDt . "' AND
                                                                            tr_gr_hd.StatusGrHd != 'v'
                                                                    ");
                                        $data_q4 = mysqli_fetch_array($q4);

                                        $Qty_terimaSebelumnya = round($data_q4['Qty_terimaSebelumnya'], 2);
                                    }

                                    $QtyParsial = $Qty_terimaSebelumnya - $QtyTerima_ThisGr;
                                    //$Qty_backOrder = number_format(($QtyOrder - $QtyParsial),2);
                                    $Qty_backOrder = $QtyOrder - $QtyParsial;


                                ?>
                                    <tr>
                                        <td><?php echo $no; ?></td>
                                        <td><?php echo $IdPoReqDt; ?></td>
                                        <td><?php echo $IdBarang; ?></td>
                                        <td><?php echo $NmBarang; ?></td>
                                        <td><?php echo $NmMsMerek; ?></td>
                                        <td><?php echo $NmMsItemSat; ?></td>
                                        <td class="text-right"><?php echo $QtyOrder; ?></td>
                                        <td class="text-right"><?php echo $QtyParsial; ?></td>
                                        <td class="text-right">
                                            <?php
                                            if ($StatusGrHd == 'a') {
                                            ?>
                                                <input type='number' id='QtyTerima-<?php echo $no; ?>' class="form-control form-control-sm text-right" placeholder="Max <?php echo $Qty_backOrder; ?>" required='true' name='QtyTerima-<?php echo $no; ?>' max='<?php echo $Qty_backOrder; ?>' min='0' step="any" value="<?php echo $QtyTerima_ThisGr; ?>">
                                                <input type='number' id='Qty_backOrder-<?php echo $no; ?>' value="<?php echo $Qty_backOrder; ?>" readonly name='Qty_backOrder-<?php echo $no; ?>' hidden>
                                            <?php
                                            } else {
                                                echo $QtyTerima_ThisGr;
                                            }
                                            ?>

                                        </td>
                                        <td class="text-center">
                                            <?php
                                            if ($FotoBarang_ThisGr) {
                                            ?>
                                                <div class="form-group">
                                                    <?php
                                                    $fileType_ThisGr = pathinfo($FotoBarang_ThisGr, PATHINFO_EXTENSION);

                                                    if ($fileType_ThisGr == 'pdf' or $fileType == 'PDF') {
                                                    ?>
                                                        <a href="<?php echo $FileLokasiBarang . '/' . $FotoBarang_ThisGr; ?>" target="_new">Zoom</a>
                                                        <embed type="application/pdf" src="<?php echo $FileLokasiBarang . '/' . $FotoBarang_ThisGr; ?>" class="col-sm"></embed>
                                                    <?php
                                                    } else {
                                                    ?>
                                                        <a href="<?php echo $FileLokasiBarang . '/' . $FotoBarang_ThisGr; ?>" target="_new"><img src="<?php echo $FileLokasiBarang . '/' . $FotoBarang_ThisGr; ?>" width="100%"></a>
                                                    <?php
                                                    }
                                                    ?>
                                                </div>
                                            <?php
                                            } else {
                                            ?>
                                                <div class="form-group">
                                                    <img src="<?php echo IMAGES_BASE_PATH; ?>/NoImageRed.jpg" width="100%">
                                                </div>
                                            <?php
                                            }
                                            ?>

                                            <?php
                                            if ($StatusGrHd == 'a') {
                                            ?>
                                                <div class="input-group small text-left">
                                                    <div class="custom-file">
                                                        <input type="file" class="custom-file-input" id="FotoBarang-<?php echo $no; ?>" name="FotoBarang-<?php echo $no; ?>">
                                                        <label class="custom-file-label" for="FotoBarang-<?php echo $no; ?>">Ganti Foto ?</label>
                                                    </div>
                                                </div>
                                            <?php
                                            }
                                            ?>
                                        </td>
                                    </tr>



                                    <input type='number' id='IdPoReqDt-<?php echo $no; ?>' value="<?php echo $IdPoReqDt; ?>" readonly name='IdPoReqDt-<?php echo $no; ?>' hidden>
                                    <input type='number' id='IdPoDt-<?php echo $no; ?>' value="<?php echo $IdPoDt; ?>" readonly name='IdPoDt-<?php echo $no; ?>' hidden>
                                    <input type="text" id="IdBarang_FormAdd-<?php echo $no; ?>" value="<?php echo $IdBarang; ?>" name="IdBarang_FormAdd-<?php echo $no; ?>" hidden>
                                    <input type="text" id="FotoBarang_ThisGr-<?php echo $no; ?>" value="<?php echo $FotoBarang_ThisGr; ?>" name="FotoBarang_ThisGr-<?php echo $no; ?>" hidden>
                                    <input type="number" id="IdGrDt_ThisGr-<?php echo $no; ?>" value="<?php echo $IdGrDt_ThisGr; ?>" name="IdGrDt_ThisGr-<?php echo $no; ?>" hidden>


                                <?php
                                    $no++;
                                }
                                ?>
                                <input type="text" id="JumlahData" value="<?php echo $no - 1; ?>" hidden readonly name="JumlahData" hidden>
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <!-- SURAT JALAN -->
    <div class="col-sm-3">
        <!-- HEADER -->
        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col-sm-4">
                        Vendor
                    </div>
                    <div class="col-sm">
                        : <?php echo $NmSupplier; ?>
                    </div>
                </div>
                <div class="row">
                    <div class="col-sm-4">
                        PO No
                    </div>
                    <div class="col-sm">
                        : <?php echo $IdPoHd; ?>
                    </div>
                </div>
                <div class="row">
                    <div class="col-sm-4">
                        Input Date
                    </div>
                    <div class="col-sm">
                        : <?php echo datetoindo($TglGrHd); ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- DETAIL DOKUMENT -->
        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col-sm">
                        <div class="form-group">
                            SURAT JALAN
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-sm">
                        <div class="form-group">
                            <div class="progress progress-xxs">
                                <div class="progress-bar bg-success progress-bar-striped" role="progressbar" aria-valuenow="40" aria-valuemin="0" aria-valuemax="100" style="width: 100%"></div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-sm">
                        <div class="form-group">
                            <?php
                            if ($StatusGrHd == 'a') {
                            ?>
                                <div class="input-group date" id="TglSj" data-target-input="nearest">
                                    <input type="text" class="form-control datepicker-input form-control-sm" data-target="#TglSj" id="TglSj_FormEdit" name="TglSj_FormEdit" placeholder="Tanggal Surat Jalan" required value="<?php echo DatePendek($TglSuratJalan); ?>" />
                                    <div class="input-group-append" data-target="#TglSj" data-toggle="datetimepicker">
                                        <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                    </div>
                                </div>
                            <?php
                            } else {
                            ?>
                                <div class="row">
                                    <div class="col-sm-4">
                                        Document Date
                                    </div>
                                    <div class="col-sm">
                                        : <?php echo datetoindo($TglSuratJalan); ?>
                                    </div>
                                </div>
                            <?php
                            }
                            ?>
                        </div>
                    </div>
                </div>


                <div class="row">
                    <div class="col-sm">
                        <div class="form-group">
                            <?php
                            if ($StatusGrHd == 'a') {
                            ?>
                                <input type="text" id="NoSj_FormEdit" name="NoSj_FormEdit" class="form-control form-control-sm" required placeholder="Nomor Surat Jalan" required value="<?php echo $NoSuratJalan; ?>">
                            <?php
                            } else {
                            ?>
                                <div class="row">
                                    <div class="col-sm-4">
                                        Document No
                                    </div>
                                    <div class="col-sm">
                                        : <?php echo strtoupper($NoSuratJalan); ?>
                                    </div>
                                </div>
                            <?php
                            }
                            ?>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-sm">
                        <div class="form-group">
                            <?php
                            $fileType = pathinfo($FotoSuratJalan, PATHINFO_EXTENSION);

                            if ($fileType == 'pdf' or $fileType == 'PDF') {
                            ?>
                                <a href="<?php echo $FileLokasiSj; ?>" target="_new">Zoom</a>
                                <embed type="application/pdf" src="<?php echo $FileLokasiSj; ?>" class="col-sm"></embed>
                            <?php
                            } else {
                            ?>
                                <a href="<?php echo $FileLokasiSj; ?>" target="_new"><img src="<?php echo $FileLokasiSj; ?>" width="100%"></a>

                            <?php
                            }
                            ?>
                        </div>
                    </div>
                </div>

                <?php
                if ($StatusGrHd == 'a') {
                ?>
                    <div class="row">
                        <div class="col-sm">
                            <div class="form-group">
                                <div class="input-group small">
                                    <div class="custom-file">
                                        <input type="file" class="custom-file-input" id="Doc1_FormEdit" name="Doc1_FormEdit">
                                        <label class="custom-file-label" for="Doc1_FormEdit">Ganti Surat Jalan</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php
                }
                ?>

            </div>
        </div>


        <input type="number" name="IdSupplier_edit" value="<?php echo $IdSupplier; ?>" hidden>
        <input type="number" name="IdProject_edit" value="<?php echo $IdProject; ?>" hidden>
        <input type="text" name="IdPoHd_edit" value="<?php echo $IdPoHd; ?>" hidden>
        <input type="text" name="IdGrHd_edit" value="<?php echo $IdGrHd; ?>" hidden>
        <input type="text" name="FotoSuratJalan_edit" value="<?php echo $FotoSuratJalan; ?>" hidden>




    </div>


</div>

<script>
    $('#TglSj').datetimepicker({
        format: 'DD-MM-YYYY',
        autoclose: true,
        todayHighlight: true
    });
</script>

<!-- remove arrow @ input text -->
<style>
    /* Chrome, Safari, Edge, Opera */
    input::-webkit-outer-spin-button,
    input::-webkit-inner-spin-button {
        -webkit-appearance: none;
        margin: 0;
    }

    /* Firefox */
    input[type=number] {
        -moz-appearance: textfield;
    }
</style>

<style>
    .custom-file-label {
        height: 30px;
    }
</style>