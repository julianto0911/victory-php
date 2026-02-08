<!-- task info -->
<div class="row">
    <div class="col-sm">
        <?php
        //mengecek status transaksi per tanggal -->
        $q0 = mysqli_query($koneksi, "SELECT
                                        tr_prelim.StatusTrPrelim AS StatusPerTgl
                                    FROM
                                        tr_prelim
                                    WHERE
                                        tr_prelim.IdProject = '" . $IdProject . "' AND
                                        tr_prelim.IdPrelimTgl = '" . $IdPrelimTgl . "'
                                    ");
        $data_q0 = mysqli_fetch_assoc($q0);
        $StatusPerTgl = $data_q0['StatusPerTgl'];

        //echo 'StatusPerTgl = ' . $StatusPerTgl . '<br>';

        //cek task apa sudah close
        $q200 = mysqli_query($koneksi, "SELECT
                                        IdTaskHd AS IdTaskHdCek,
                                        KetTaskHd AS KetTaskAwal,
                                        NoTransaksi AS NoTransaksiAwal
                                    from
                                        tr_task_hd
                                    where
                                        IdTaskHd = '" . $IdTaskHdInduk . "' AND
                                        StatusTaskHd != 'c'
                                    ");
        $ada_q200 = mysqli_num_rows($q200);
        $data_q200 = mysqli_fetch_assoc($q200);
        $KetTaskAwalDetail = $data_q200['KetTaskAwal'];


        //echo 'StatusPerTgl = ' . $StatusPerTgl . '<br>';
        //echo 'IdTaskHdInduk = ' . $IdTaskHdInduk . '<br>';
        //echo 'ada_q200 = ' . $ada_q200 . '<br>';


        if ($StatusPerTgl != 'a') {
            if ($IdTaskHdInduk != 0 and $ada_q200 != 0) {
        ?>
                <div class="row text-center">
                    <div class="col-sm">
                        <i class="fa-solid fa-bell  text-warning"></i> &nbsp; &nbsp; <span class="badge badge-warning text-sm"> YOU ARE IN TASK NO #<?php echo $IdTaskHdInduk; ?> | <?php echo ucwords($KetTaskAwalDetail); ?> </span>
                    </div>
                </div>
                <br>
            <?php
            } else if ($IdTaskHdInduk != 0 and $ada_q200 == 0) {
            ?>
                <div class="row text-center">
                    <div class="col-sm">
                        <i class="fa-solid fa-bell  text-danger"></i> &nbsp; &nbsp; <span class="badge badge-danger text-sm"> YOU ARE IN TASK NO #<?php echo $IdTaskHdInduk; ?> | Task Closed</span>
                    </div>
                </div>
                <br>
        <?php
            }
        }
        ?>
    </div>
</div>

<!-- picture add -->
<div class="row">
    <?php
    if ($StatusPerTgl == 'a') {
        $TglTerakhir = date('Y-m-d', strtotime("-360 day", strtotime(date("Y-m-d"))));
    ?>
        <div class="col-sm">
            <div class="info-box">
                <div class="info-box-content">
                    <br>
                    <div class="row">
                        <div class="col-sm">
                            <form action="Pages/Project/ProjectPurchaseOrder/Preliminaries/PrelimPerProject/AddNewData/UploadGambar" method="POST" enctype="multipart/form-data" autocomplete="off">
                                <div class="row">
                                    <div class="col-sm-7">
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
                                            <input type="text" id="NmPenerima" name="NmPenerima" class="form-control" spellcheck="false" required placeholder="Dibayar Kepada">
                                        </div>
                                    </div>


                                    <div class="col-sm-2">
                                        <?php
                                        if (in_array('96_y', $ValidasiInput) and $TglDoc > $TglTerakhir) {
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
    } else if ($StatusPerTgl == 'd') {
        //Rupiah Pengajuan
        $q5 = mysqli_query($koneksi, "SELECT
                                        TotalRupiahPengajuan AS TotalPengajuanViewHarian
                                    FROM
                                        tr_prelim
                                    WHERE
                                        IdProject = '" . $IdProject . "' AND
                                        IdPrelimTgl = '" . $IdPrelimTgl . "' AND
                                        StatusTrPrelim = 'd'
                                ");
        $data_q5 = mysqli_fetch_assoc($q5);
        $TotalPengajuanViewHarian = $data_q5['TotalPengajuanViewHarian'];

        //Rupah dalam revisi
        $q6 = mysqli_query($koneksi, "SELECT
                                        SUM(tr_prelim_request_dt.JumlahKeluar) AS TotalRevisiViewHarian
                                        FROM
                                        tr_prelim_request_dt,
                                        tr_prelim_1
                                        WHERE
                                        tr_prelim_request_dt.Idproject = '" . $IdProject . "' AND
                                        tr_prelim_request_dt.IdPrelim1 = tr_prelim_1.IdPrelim1 AND
                                        tr_prelim_1.StatusPrelim1 = 'x'  AND
                                        tr_prelim_1.IdPrelimTgl = '" . $IdPrelimTgl . "'
                                    ");
        $data_q6 = mysqli_fetch_assoc($q6);
        $TotalRevisiViewHarian = $data_q6['TotalRevisiViewHarian'];


    ?>
        <div class="col-sm">
            <div class="card-footer">
                <div class="row">
                    <div class="col-sm-6 col-6">
                        <div class="description-block border-right">
                            <span class="description-header">REIMBURSE</span><br>
                            <span class="description-text"><?php echo number_format($TotalPengajuanViewHarian, 0, ',', '.'); ?></span>
                        </div>
                    </div>

                    <div class="col-sm-6 col-6">
                        <div class="description-block">
                            <span class="description-header">ON REVISION</span><br>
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

<?php
if (($StatusPerTgl == 'f') and in_array('98_y', $ValidasiApprove)) {
    echo '<div class="row text-right">';
    echo '  <div class="col-sm">';
    echo "      <a data-toggle='modal' data-target='#Form_VoidDaily' onclick='VoidDaily();' class='btn btn-danger btn-xs'>Void</a><br>";
    echo '  </div>';
    echo '</div>';

    echo '<br>';
    //echo 'StatusPerTgl = ' . $StatusPerTgl . '<br>';
    //echo 'IdPrelimTgl = ' . $IdPrelimTgl . '<br>';

    $q23 = mysqli_query($koneksi, "SELECT
                                        IdVoucherHd
                                        FROM
                                            tr_finance_invtagihan
                                        WHERE
                                            IdTransaksi  = 'IdPrelimTgl/" . $IdPrelimTgl . "' AND
                                            InvNo ='PPOPC'
                                    ");
    $data_q23 = mysqli_fetch_assoc($q23);
    $IdVoucherHd = $data_q23['IdVoucherHd'];

    $q24 = mysqli_query($koneksi, "SELECT
                                            IdGlHd
                                        FROM
                                            tr_gl_hd
                                        WHERE
                                            NoRef  = '$IdVoucherHd'
                                    ");
    $data_q24 = mysqli_fetch_assoc($q24);
    $IdGlHd = $data_q24['IdGlHd'];


    $q25 = mysqli_query($koneksi, "SELECT
                                            IdTrCashBankHd
                                        FROM
                                            tr_cashbank_hd
                                        WHERE
                                            IdReferensi  = '$IdVoucherHd' AND
                                            NoReferensi = 'IdPrelimTgl/" . $IdPrelimTgl . "' 
                                    ");
    $data_q25 = mysqli_fetch_assoc($q25);
    $IdTrCashBankHd = $data_q25['IdTrCashBankHd'];



    echo "<input type='text' id='IdVoucherHd_view' value='$IdVoucherHd' hidden readonly>";
    echo "<input type='text' id='IdGlHd_view' value='$IdGlHd' hidden readonly>";
    echo "<input type='text' id='IdTrCashBankHd_view' value='$IdTrCashBankHd' hidden readonly>";
}
?>

<!-- tampil -->
<div class="row">
    <div class="col-sm">
        <?php
        $q1 = mysqli_query($koneksi, "SELECT
                                        tr_prelim_1.FotoPrelim1,
                                        tr_prelim_1.IdPrelim1,
                                        tr_prelim_1.NmPenerima
                                    FROM
                                        tr_prelim,
                                        tr_prelim_1
                                    WHERE
                                        tr_prelim.IdPrelimTgl = tr_prelim_1.IdPrelimTgl AND
                                        tr_prelim.IdProject = '" . $IdProject . "'  AND
                                        tr_prelim.IdProject = tr_prelim_1.IdProject AND
                                        tr_prelim.TglDoc = '" . $TglDoc . "' AND
                                        tr_prelim_1.StatusPrelim1 = 'a'
                                    ORDER BY
                                        tr_prelim_1.IdPrelim1 DESC
                                ");

        ?>
        <div class="row">
            <div class="col-sm">
                <?php
                while ($data_q1 = mysqli_fetch_assoc($q1)) {
                    $FotoPrelim1 = $data_q1['FotoPrelim1'];
                    $IdPrelim1 = $data_q1['IdPrelim1'];
                    $NmPenerima = $data_q1['NmPenerima'];

                    //echo 'IdPrelim1 = ' . $IdPrelim1 . '<br>';
                    //echo 'FotoPrelim1 = '.$FotoPrelim1.'<br>';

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
                                                    if (in_array('96_y', $ValidasiInput)) {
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
                                                } else if ($StatusPerTgl == 'd' and in_array('98_y', $ValidasiInput)) {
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
                                                                <a data-toggle="modal" data-target="#Form_Kembalikan" onclick="Kembalikan(<?php echo $IdPrelim1; ?>);" class="btn btn-app bg-danger col-sm">
                                                                    <i class="fas fa-pen-to-square" style='font-size:15px'></i> Ganti Bukti
                                                                </a>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <!-- kembalikan disini -->
                                                    <div class="row">
                                                        <div class="col-sm">
                                                            <div class="form-group">
                                                                <a data-toggle="modal" data-target="#Form_KembaliKeProject" onclick="KembaliKeProject(<?php echo $IdPrelim1; ?>);" class="btn btn-app bg-warning col-sm ">
                                                                    <i class="fas fa-solid fa-reply-all" style='font-size:15px'></i>Kembalikan
                                                                </a>
                                                            </div>
                                                        </div>
                                                    </div>

                                                <?php
                                                }
                                                ?>

                                                <input type="number" name="IdPrelim1_viewDelGambar-<?php echo $IdPrelim1; ?>" id="IdPrelim1_viewDelGambar-<?php echo $IdPrelim1; ?>" value="<?php echo $IdPrelim1; ?>" readonly hidden>
                                                <input type="number" name="IdProject_viewDelGambar-<?php echo $IdPrelim1; ?>" id="IdProject_viewDelGambar-<?php echo $IdPrelim1; ?>" value="<?php echo $IdProject; ?>" readonly hidden>
                                                <input type="text" name="TglDoc_viewDelGambar" id="TglDoc_viewDelGambar" value="<?php echo $TglDoc; ?>" readonly hidden>
                                                <input type="text" name="NmPenerima_viewDelGambar-<?php echo $IdPrelim1; ?>" id="NmPenerima_viewDelGambar-<?php echo $IdPrelim1; ?>" value="<?php echo $NmPenerima; ?>" readonly hidden>
                                                <input type="text" name="FotoPrelim1_viewDelGambar-<?php echo $IdPrelim1; ?>" id="FotoPrelim1_viewDelGambar-<?php echo $IdPrelim1; ?>" value="<?php echo $FotoPrelim1; ?>" readonly hidden>
                                            </form>
                                        </div>
                                        <div class="col-sm text-center">
                                            <?php
                                            $uploadPath2 = "UploadFile/Project/Preliminaries/NotaProyek/$IdProject/$FotoPrelim1";
                                            $fileType2 = pathinfo($uploadPath2, PATHINFO_EXTENSION);


                                            if ($fileType2 == 'pdf' or $fileType2 == 'PDF') {
                                            ?>
                                                <embed type="application/pdf" src="UploadFile/Project/Preliminaries/NotaProyek/<?php echo $IdProject; ?>/<?php echo $FotoPrelim1; ?>" class="col-sm" width="500px" height="700px"></embed>
                                            <?php
                                            } else {
                                            ?>
                                                <!-- <img src="UploadFile/Project/Preliminaries/NotaProyek/<?php echo $IdProject; ?>/<?php echo $FotoPrelim1; ?>" width="500px" height="700px"> -->
                                                <a class="example-image-link text-info" href="UploadFile/Project/Preliminaries/NotaProyek/<?php echo $IdProject; ?>/<?php echo $FotoPrelim1; ?>" data-lightbox="example-set"><img src="UploadFile/Project/Preliminaries/NotaProyek/<?php echo $IdProject; ?>/<?php echo $FotoPrelim1; ?>" width="500px" height="700px"></a>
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
                                                            <div class="form-group">
                                                                <select class="form-control select2" id="IdPrelimReqHd-<?php echo $IdPrelim1; ?>" name="IdPrelimReqHd-<?php echo $IdPrelim1; ?>" required style="width:100%">
                                                                    <option value="" hidden selected disabled>Choose One</option>
                                                                    <?php
                                                                    $q2 = mysqli_query($koneksi, "SELECT IdMsPrelim, NmMsPrelim, KdCoaDetail AS KdCoaAcc, KdMsCoaProjectDt AS KdCoaBudget  FROM ms_project_prelim WHERE StatusMsPrelim = 'y'  ORDER BY NmMsPrelim");
                                                                    while ($data_q2 = mysqli_fetch_assoc($q2)) {
                                                                        $IdMsPrelim = $data_q2['IdMsPrelim'];
                                                                        $NmMsPrelim = $data_q2['NmMsPrelim'];

                                                                        $KdCoaAcc = $data_q2['KdCoaAcc'];
                                                                        $KdCoaBudget = $data_q2['KdCoaBudget'];

                                                                    ?>
                                                                        <option value='<?php echo $IdMsPrelim; ?>'><?php echo $IdMsPrelim . ' - ' . $NmMsPrelim; ?></option>
                                                                    <?php
                                                                    }
                                                                    ?>
                                                                </select>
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
                                                                        <input type="text" class="form-control form-control-sm" placeholder="DPP / NET" spellcheck="false" name="NilaiDpp-<?php echo $IdPrelim1; ?>" id="NilaiDpp-<?php echo $IdPrelim1; ?>">
                                                                    </div>
                                                                    <div class="col-sm">
                                                                        <select name="IdPpn-<?php echo $IdPrelim1; ?>" id="IdPpn-<?php echo $IdPrelim1; ?>" class="form-control form-control-sm">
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
                                                                        <select name="IdPph-<?php echo $IdPrelim1; ?>" id="IdPph-<?php echo $IdPrelim1; ?>" class="form-control form-control-sm">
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
                                                            <div class=" form-group">
                                                                <textarea name="KetPrelimReq-<?php echo $IdPrelim1; ?>" id="KetPrelimReq-<?php echo $IdPrelim1; ?>" class="form-control form-control-sm" required spellcheck="false" placeholder="Description (optional)"></textarea>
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
                                                            if ($StatusPerTgl == 'a' and in_array('96_y', $ValidasiInput) and $TglDoc > $TglTerakhir) {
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
                                        $(document).ready(function() {
                                            $('#submit-<?php echo $IdPrelim1; ?>').click(function() {
                                                var IdPrelimReqHd = $('#IdPrelimReqHd-<?php echo $IdPrelim1; ?>').val();
                                                var IdProject_FromAddDetail = $('#IdProject_FromAddDetail-<?php echo $IdPrelim1; ?>').val();
                                                var IdPrelim1_FromAddDetail = $('#IdPrelim1_FromAddDetail-<?php echo $IdPrelim1; ?>').val();
                                                var TglDoc_FromAddDetail = $('#TglDoc_FromAddDetail-<?php echo $IdPrelim1; ?>').val();
                                                var IdPrelimTgl_FromAddDetail = $('#IdPrelimTgl_FromAddDetail-<?php echo $IdPrelim1; ?>').val();

                                                var KetPrelimReq = $('#KetPrelimReq-<?php echo $IdPrelim1; ?>').val();

                                                var NilaiDpp = $('#NilaiDpp-<?php echo $IdPrelim1; ?>').val();
                                                var IdPph = $('#IdPph-<?php echo $IdPrelim1; ?>').val();
                                                var IdPpn = $('#IdPpn-<?php echo $IdPrelim1; ?>').val();


                                                if (IdPrelimReqHd == '') {
                                                    $('#alert-<?php echo $IdPrelim1; ?>').html('<div class="text-danger">Data Biaya tidak boleh kosong</div><br>');
                                                } else {
                                                    $.ajax({
                                                        type: 'post',
                                                        url: 'Pages/Project/ProjectPurchaseOrder/Preliminaries/PrelimPerProject/AddNewData/SaveDataHarian.php',
                                                        data: {
                                                            IdPrelimReqHd: IdPrelimReqHd,
                                                            IdProject_FromAddDetail: IdProject_FromAddDetail,
                                                            IdPrelim1_FromAddDetail: IdPrelim1_FromAddDetail,
                                                            TglDoc_FromAddDetail: TglDoc_FromAddDetail,
                                                            IdPrelimTgl_FromAddDetail: IdPrelimTgl_FromAddDetail,
                                                            NilaiDpp: NilaiDpp,
                                                            IdPpn: IdPpn,
                                                            IdPph: IdPph,
                                                            KetPrelimReq: KetPrelimReq,
                                                        },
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
                                                            } else {
                                                                $('#alert-<?php echo $IdPrelim1; ?>').html('<div class="text-danger">Add Data Failed</div><br>');
                                                            }

                                                        }
                                                    })
                                                }


                                            })
                                        })
                                    </script>

                                    <!-- fetch data -->
                                    <script type="text/javascript">
                                        $(document).ready(function() {
                                            //menampilkan data saat load
                                            FetchRecord(<?php echo $IdPrelim1; ?>);
                                        })
                                    </script>


                                    <!-- number format -->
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
    </div>
</div>


<!-- RESPON-->
<?php
if ($StatusPerTgl == 'b' and in_array('96_y', $ValidasiPost)) {
    //APPROVAL PM
?>
    <div class="row">
        <div class="col-sm text-right">
            <a class="btn btn-success btn-solid col-3" data-toggle="modal" data-target="#Form_ResponPm" onclick="ResponPm();"><i class="fa-solid fa-bell fa-beat"></i> Response</a>
        </div>
    </div>
<?php
} else if ($StatusPerTgl == 'c' and in_array('96_y', $ValidasiApprove)) {
    //APPROVAL PM
?>
    <div class="row">
        <div class="col-sm text-right">
            <a class="btn btn-success btn-solid col-3" data-toggle="modal" data-target="#Form_ResponOd" onclick="ResponOd();"><i class="fa-solid fa-bell fa-beat"></i> Response</a>
        </div>
    </div>
    <?php
} else if ($StatusPerTgl == 'd' and in_array('98_y', $ValidasiInput)) {
    //VALIDATE

    if ($TotalRevisiViewHarian == 0) {
    ?>
        <div class="row">
            <div class="col-sm text-right">
                <a class="btn btn-success btn-solid col-3" data-toggle="modal" data-target="#Form_Validate" onclick="Validate();"><i class="fa-solid fa-bell fa-beat"></i> Validate All</a>
            </div>
        </div>
    <?php
    } else {
    ?>
        <div class="row">
            <div class="col-sm text-right">
                <a class="btn btn-success btn-solid col-3 disabled"> Validate All</a>
            </div>
        </div>
    <?php
    }
} else if ($StatusPerTgl == 'e' and in_array('98_y', $ValidasiPost)) {
    ?>
    <div class="row">
        <div class="col-sm text-right">
            <a class="btn btn-success btn-solid col-3" data-toggle="modal" data-target="#Form_PostValidateResponse" onclick="PostValidateResponse();"><i class="fa-solid fa-bell fa-beat"></i> Response</a>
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
            url: 'Pages/Project/ProjectPurchaseOrder/Preliminaries/PrelimPerProject/AddNewData/GetDataHarian.php',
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
        var NmPenerima_viewDelGambar = $("#NmPenerima_viewDelGambar-" + id).val();
        $("#NmPenerima_FormEditFoto").val(NmPenerima_viewDelGambar);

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

        var IdTaskHdDetailKalender_view = $("#IdTaskHdDetailKalender_view").val();
        $("#IdTaskHdDetailKalender_FormResponPm").val(IdTaskHdDetailKalender_view).attr("readonly", "readonly");

        var IdTaskHdInduk_view = $("#IdTaskHdInduk_view").val();
        $("#IdTaskHdInduk_FormResponPm").val(IdTaskHdInduk_view).attr("readonly", "readonly");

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

        var IdTaskHdDetailKalender_view = $("#IdTaskHdDetailKalender_view").val();
        $("#IdTaskHdDetailKalender_FormResponOd").val(IdTaskHdDetailKalender_view).attr("readonly", "readonly");

        var IdTaskHdInduk_view = $("#IdTaskHdInduk_view").val();
        $("#IdTaskHdInduk_FormResponOd").val(IdTaskHdInduk_view).attr("readonly", "readonly");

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

        var IdTaskHdDetailKalender_view = $("#IdTaskHdDetailKalender_view").val();
        $("#IdTaskHdDetailKalender_FormKembalikan").val(IdTaskHdDetailKalender_view).attr("readonly", "readonly");

        var IdTaskHdInduk_view = $("#IdTaskHdInduk_view").val();
        $("#IdTaskHdInduk_FormKembalikan").val(IdTaskHdInduk_view).attr("readonly", "readonly");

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

        var IdTaskHdDetailKalender_view = $("#IdTaskHdDetailKalender_view").val();
        $("#IdTaskHdDetailKalender_FormValidate").val(IdTaskHdDetailKalender_view).attr("readonly", "readonly");

        var IdTaskHdInduk_view = $("#IdTaskHdInduk_view").val();
        $("#IdTaskHdInduk_FormValidate").val(IdTaskHdInduk_view).attr("readonly", "readonly");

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

        var IdTaskHdDetailKalender_view = $("#IdTaskHdDetailKalender_view").val();
        $("#IdTaskHdDetailKalender_FormPostValidateResponse").val(IdTaskHdDetailKalender_view).attr("readonly", "readonly");

        var IdTaskHdInduk_view = $("#IdTaskHdInduk_view").val();
        $("#IdTaskHdInduk_FormPostValidateResponse").val(IdTaskHdInduk_view).attr("readonly", "readonly");

        var TglDoc_viewAddGambar = $("#TglDoc_viewAddGambar").val();
        $("#TglDoc_FormPostValidateResponse").val(TglDoc_viewAddGambar).attr("readonly", "readonly");

        //content
        var TglDocKata_viewAddGambar = $("#TglDocKata_viewAddGambar").val();
        $("#TglDocKata_FormPostValidateResponse").val(TglDocKata_viewAddGambar).attr("readonly", "readonly");

        var NmProject_viewAddGambar = $("#NmProject_viewAddGambar").val();
        $("#NmProject_FormPostValidateResponse").val(NmProject_viewAddGambar).attr("readonly", "readonly");

    }

    //kembalikan ke proyek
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

        var IdTaskHdDetailKalender_view = $("#IdTaskHdDetailKalender_view").val();
        $("#IdTaskHdDetailKalender_FormKembaliKeProject").val(IdTaskHdDetailKalender_view).attr("readonly", "readonly");

        var IdTaskHdInduk_view = $("#IdTaskHdInduk_view").val();
        $("#IdTaskHdInduk_FormKembaliKeProject").val(IdTaskHdInduk_view).attr("readonly", "readonly");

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

    //void yang sudah di post validate finance
    function VoidDaily(id) {
        $("#PesanError_VoidDaily, #BtnReset_VoidDaily, #Loading_VoidDaily").hide();
        $("#ModalTitle_VoidDaily").html("Response");
        $('#Form_VoidDaily').modal({
            backdrop: 'static',
            keyboard: false
        });

        //default
        var IdProject_viewAddGambar = $("#IdProject_viewAddGambar").val();
        $("#IdProject_FormVoidDaily").val(IdProject_viewAddGambar).attr("readonly", "readonly");

        var IdPrelimTgl_viewAddGambar = $("#IdPrelimTgl_viewAddGambar").val();
        $("#IdPrelimTgl_FormVoidDaily").val(IdPrelimTgl_viewAddGambar).attr("readonly", "readonly");

        var IdTaskHdDetailKalender_view = $("#IdTaskHdDetailKalender_view").val();
        $("#IdTaskHdDetailKalender_FormVoidDaily").val(IdTaskHdDetailKalender_view).attr("readonly", "readonly");

        var IdTaskHdInduk_view = $("#IdTaskHdInduk_view").val();
        $("#IdTaskHdInduk_FormVoidDaily").val(IdTaskHdInduk_view).attr("readonly", "readonly");

        var TglDoc_viewAddGambar = $("#TglDoc_viewAddGambar").val();
        $("#TglDoc_FormVoidDaily").val(TglDoc_viewAddGambar).attr("readonly", "readonly");

        //content
        var TglDocKata_viewAddGambar = $("#TglDocKata_viewAddGambar").val();
        $("#TglDocKata_FormVoidDaily").val(TglDocKata_viewAddGambar).attr("readonly", "readonly");

        var NmProject_viewAddGambar = $("#NmProject_viewAddGambar").val();
        $("#NmProject_FormVoidDaily").val(NmProject_viewAddGambar).attr("readonly", "readonly");

        var IdVoucherHd_view = $("#IdVoucherHd_view").val();
        $("#IdVoucherHd_FormVoidDaily").val(IdVoucherHd_view).attr("readonly", "readonly");

        var IdGlHd_view = $("#IdGlHd_view").val();
        $("#IdGlHd_FormVoidDaily").val(IdGlHd_view).attr("readonly", "readonly");

        var IdTrCashBankHd_view = $("#IdTrCashBankHd_view").val();
        $("#Tcb_FormVoidDaily").val(IdTrCashBankHd_view).attr("readonly", "readonly");






    }
</script>

<script>
    $(function() {
        //Initialize Select2 Elements
        $('.select2').select2();
    })
</script>