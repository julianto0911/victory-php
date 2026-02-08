<?php session_start(); ?>
<div id="DetailItems_div">
    <?php
    $UserId = $_SESSION['UserId'];
    $UserName = $_SESSION['UserName'];
    $IdUserLevel = $_SESSION['IdUserLevel'];
    $IdSysUserLoc = $_SESSION['IdSysUserLoc'];

    $IdMenu = $_SESSION['IdMenu'];
    $ValidasiAccess = $_SESSION['ValidasiAccess'];
    $ValidasiInput = $_SESSION['ValidasiInput'];
    $ValidasiPost = $_SESSION['ValidasiPost'];
    $ValidasiApprove = $_SESSION['ValidasiApprove'];
    $IdProjectAccess = $_SESSION['IdProjectAccess'];

    $MyIdDivision = $_SESSION['MyIdDivision'];
    $IdUserLevel = $_SESSION['IdUserLevel'];
    $MyIdJabatan  = $IdUserLevel;

    $StaffAccess = $_SESSION['StaffAccess'];
    $ManagerAccess = $_SESSION['ManagerAccess'];
    $DirectorAccess = $_SESSION['DirectorAccess'];

    include('../../../../../../Connection/DbaConnection.php');
    include('../../../../../../Library/inc.session.php');
    include('../../../../../../Function/DateToIndo.php');
    include('../../../../../../Function/TglMysql_Vuk.php');
    include('../../../../../../Function/Enkripsi/function.php');
    include('../../../../../../Function/DatePendek.php');


    date_default_timezone_set('Asia/Jakarta');
    

    $NilaiValidasi_DetailItems = trim($_POST['NilaiValidasi_DetailItems']);


    if ($NilaiValidasi_DetailItems == 1) {
        $IdPoHd_form_approve = trim($_POST['IdPoHd_form_approve']);
        $IdProject = trim($_POST['IdProject']);

        $q4 = mysqli_query($koneksi, "SELECT
                                            Ppn AS IdPpnCek,
                                            PphId AS IdPphCek
                                        FROM
                                            tr_po_hd
                                        WHERE
                                            IdPoHd = '" . $IdPoHd_form_approve . "' AND
                                            IdProject = '" . $IdProject . "'
                                    ");
        $data_q4 = mysqli_fetch_assoc($q4);
        $IdPpnCek = $data_q4['IdPpnCek'];
        $IdPphCek = $data_q4['IdPphCek'];

        //echo 'IdPpnCek = ' . $IdPpnCek . '<br>';


    ?>

        <div class="callout callout-info">
            <div class="row">
                <div class="col-sm">
                    <?php

                    if ($IdPpnCek == 100) {
                        echo '<i class="fa-solid fa-square-xmark text-danger"></i> &nbsp; Faktur pajak tidak dapat diterbitkan oleh supplier.';
                    } else {
                        echo '<i class="fa-solid fa-square-check text-success"></i> &nbsp; Faktur pajak dapat diterbitkan oleh supplier';
                    }
                    ?>
                </div>
            </div>
            <div class="row">
                <div class="col-sm">
                    <?php
                    if ($IdPphCek == '101') {
                        echo '<i class="fa-solid fa-square-xmark text-danger"></i> &nbsp; PO ini tidak terdapat unsur PPh';
                    } else {
                        echo '<i class="fa-solid fa-square-check text-success"></i> &nbsp; PO ini terdapat unsur PPh.';
                    }
                    ?>
                </div>
            </div>
        </div>

        <br>

        <?php
        //mengambil ppn aktive
        $q212 = mysqli_query($koneksi, "SELECT
                                            NilaiTax AS PersenPpnActive
                                        FROM
                                            ms_tax
                                        WHERE
                                            NmTax = 'PPN' AND
                                            Utama = 'y' AND
                                            StatusTax = 'y'
                                        ");
        $data_q212 = mysqli_fetch_assoc($q212);
        $PersenPpnActive = $data_q212['PersenPpnActive'];

        //echo 'PersenPpnActive = ' . $PersenPpnActive . '<br>';


        //ambil detail barang
        $no = 1;
        $q1 = mysqli_query($koneksi, "SELECT
                                                        tr_po_dt.IdBarang,
                                                        ms_inventory_barang.NmBarang,
                                                        ms_inventory_merek.NmMsMerek,
                                                        tr_po_dt.QtyOrder,
                                                        tr_po_dt.HargaSatuan,
                                                        tr_po_dt.IdPoReqDt,
                                                        tr_po_dt.Subtotal,
                                                        ms_item_satuan.NmMsItemSat,
                                                        tr_po_dt.IdPoDt,
                                                        tr_po_request_dt.KetPoReq,
                                                        tr_po_komparasi.IdPpn AS IdPpnKomparasi
                                                    FROM
                                                        tr_po_dt,
                                                        ms_inventory_barang,
                                                        ms_inventory_merek,
                                                        ms_item_satuan,
                                                        tr_po_request_dt,
                                                        tr_po_komparasi
                                                    WHERE
                                                        tr_po_dt.IdPoHd = '" . $IdPoHd_form_approve . "' AND
                                                        tr_po_dt.IdBarang = ms_inventory_barang.IdBarang AND
                                                        ms_inventory_barang.IdMsMerek = ms_inventory_merek.IdMsMerek AND
                                                        ms_inventory_barang.IdMsItemSat  = ms_item_satuan.IdMsItemSat AND
                                                        tr_po_request_dt.IdPoReqDt = tr_po_dt.IdPoReqDt AND
                                                        tr_po_dt.IdPoReqDt = tr_po_komparasi.IdPoReqDt AND
                                                        tr_po_komparasi.Dipilih = 'y'

                                                ");

        while ($data_q1 = mysqli_fetch_array($q1)) {
            $IdBarang = $data_q1['IdBarang'];
            $NmBarang = $data_q1['NmBarang'];
            $NmMsMerek = $data_q1['NmMsMerek'];
            $QtyOrder = $data_q1['QtyOrder'];
            $HargaSatuan = $data_q1['HargaSatuan'];
            $Subtotal = $data_q1['Subtotal'];
            $IdPoReqDt = $data_q1['IdPoReqDt'];
            $NmMsItemSat = $data_q1['NmMsItemSat'];

            $IdPoDt  = $data_q1['IdPoDt'];
            $KetPoReq = $data_q1['KetPoReq'];

            $NilaiPpn_Atas = ($HargaSatuan * $PersenPpnActive) / 100;

            $IdPpnKomparasi = $data_q1['IdPpnKomparasi'];
            //echo 'IdPpnKomparasi = ' . $IdPpnKomparasi . '<br>';

            if ($IdPpnCek != 100) {
                if ($IdPpnKomparasi == 0) {
                    $IdPpnKomparasiKata = '<span class="badge badge-danger fa-beat">DPP</span>';
                    $HargaSatuanAtas = $HargaSatuan;
                } else {
                    $IdPpnKomparasiKata = '<span class="badge badge-success fa-beat">Incl Ppn</span>';
                    $HargaSatuanAtas = $HargaSatuan + $NilaiPpn_Atas;
                }
            } else {
                if ($IdPpnKomparasi == 0) {
                    $IdPpnKomparasiKata = '<span class="badge badge-danger fa-beat">DPP</span>';
                    $HargaSatuanAtas = $HargaSatuan + $NilaiPpn_Atas;
                } else {
                    $IdPpnKomparasiKata = '<span class="badge badge-success fa-beat">Incl Ppn</span>';
                    $HargaSatuanAtas = $HargaSatuan;
                }
            }

            $Subtotal_atas = $HargaSatuanAtas*$QtyOrder;
            //echo '$IdPpnKomparasiKata = ' . $IdPpnKomparasiKata . '<br>';

        ?>
            <div class="card card-primary collapsed-card">
                <div class="card-header">
                    <h5 class="card-title"><?php echo $IdBarang . ' | ' . $NmMsMerek . ' | ' . $NmBarang; ?><br>
                        <small class="text-warning"><i class="fa-solid fa-circle-info"></i> <?php echo ucfirst(strtolower($KetPoReq)); ?></small>
                    </h5>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="collapse">
                            <i class="fas fa-plus fa-xs"></i>
                        </button>
                        <button type="button" class="btn btn-tool" data-card-widget="maximize">
                            <i class="fas fa-expand fa-xs"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <table class="table table-sm table-hover" style="width: 100%;">
                        <tbody>
                            <tr>
                                <td>
                                    <quote class="text-muted">Item Code</quote><br>
                                    <?php echo $IdBarang; ?>
                                </td>
                                <td>
                                    <quote class="text-muted">Brand</quote><br>
                                    <?php echo $NmMsMerek; ?>
                                </td>
                                <td>
                                    <quote class="text-muted">Item Name</quote><br>
                                    <?php echo $NmBarang; ?>
                                </td>
                                <td class="text-right">
                                    <quote class="text-muted">Order Qty</quote> <br>
                                    <?php echo number_format($QtyOrder, 2, ',', '.') . '&nbsp;' . $NmMsItemSat; ?>
                                </td>
                                <td class="text-right">
                                    <quote class="text-muted">Unit Price </quote> <?php echo $IdPpnKomparasiKata; ?><br>
                                    <?php
                                    echo number_format($HargaSatuanAtas, 2, ',', '.');
                                    ?>
                                </td>
                                <td class="text-right">
                                    <quote class="text-muted">Subtotal</quote><br>
                                    <?php echo number_format($Subtotal_atas, 2, ',', '.'); ?>
                                </td>
                            </tr>

                            <tr>
                                <td colspan="6"><br>
                                    <b class="text-lime">BUDGETING</b><br>
                                    <?php
                                    //mengambil coa barang
                                    $q5 = mysqli_query($koneksi, "SELECT 
                                                                                                        ms_inventory_barang.KdMsCoaProjectDt,
                                                                                                        ms_coa_project_dt.NmMsCoaProjectDt
                                                                                                    FROM
                                                                                                        ms_inventory_barang,
                                                                                                        ms_coa_project_dt
                                                                                                    WHERE
                                                                                                        ms_inventory_barang.IdBarang = '" . $IdBarang . "' AND
                                                                                                        ms_inventory_barang.KdMsCoaProjectDt = ms_coa_project_dt.KdMsCoaProjectDt
                                                                                                    ");

                                    $data_q5 = mysqli_fetch_array($q5);
                                    $KdMsCoaProjectDt = $data_q5['KdMsCoaProjectDt'];
                                    $NmMsCoaProjectDt  = $data_q5['NmMsCoaProjectDt'];

                                    //mengambil budget rap
                                    $q2 = mysqli_query($koneksi, "SELECT
                                                                                                    SUM(tr_project_rap_dt.SubtotalRapDetail) as TotalRap
                                                                                                FROM
                                                                                                    tr_project_rap_dt,
                                                                                                    tr_project_rap_hd
                                                                                                WHERE
                                                                                                    tr_project_rap_hd.IdTrRapHd = tr_project_rap_dt.IdTrRapHd AND
                                                                                                    tr_project_rap_hd.IdProject = '" . $IdProject . "' AND
                                                                                                    tr_project_rap_hd.StatusTrRapHd = 'd' AND
                                                                                                    tr_project_rap_dt.KdMsCoaProjectDt = '" . $KdMsCoaProjectDt . "'
                                                                                                ");

                                    $data_q2 = mysqli_fetch_array($q2);
                                    $TotalRap_Dba = $data_q2['TotalRap'];

                                    if ($TotalRap_Dba == '') {
                                        $TotalRap = 0;
                                    } else {
                                        $TotalRap = $TotalRap_Dba;
                                    }

                                    //mengambil budget yang sudah terpakai di tr_po_dt
                                    $TotalBudgetTerpakai_dba = 0;
                                    $q3 = mysqli_query($koneksi, "SELECT
                                                                                                        SUM(tr_po_dt.Subtotal) AS BudgetTerpakai,
                                                                                                        tr_po_hd.Ppn As PpnTerpakai
                                                                                                    FROM
                                                                                                        tr_po_dt,
                                                                                                        ms_inventory_barang,
                                                                                                        tr_po_hd
                                                                                                    WHERE
                                                                                                        tr_po_dt.IdBarang = ms_inventory_barang.IdBarang AND
                                                                                                        ms_inventory_barang.KdMsCoaProjectDt = '" . $KdMsCoaProjectDt . "' AND
                                                                                                        tr_po_dt.IdPoHd = tr_po_hd.IdPoHd AND
                                                                                                        tr_po_hd.IdProject = '" . $IdProject . "' AND
                                                                                                        tr_po_dt.IdPoDt < '" . $IdPoDt . "'
                                                                                                    ORDER BY
                                                                                                        tr_po_dt.IdPoDt
                                                                                                ");

                                    $data_q3 = mysqli_fetch_array($q3);
                                    $TotalBudgetTerpakai_dba = $data_q3['BudgetTerpakai'];

                                    if ($TotalBudgetTerpakai_dba == '') {
                                        $TotalBudgetTerpakai = 0;
                                    } else {
                                        $TotalBudgetTerpakai = $TotalBudgetTerpakai_dba;
                                    }

                                    $LimitBudget = $TotalRap - $TotalBudgetTerpakai;
                                    $SelisihPemakaian = $LimitBudget - $Subtotal;
                                    ?>

                                    <div class="row">
                                        <div class="col-sm"></div>
                                        <div class="col-sm">
                                            <li>Coa Connected
                                        </div>
                                        <div class="col-sm text-right">
                                            : <?php echo $KdMsCoaProjectDt . ' (' . $NmMsCoaProjectDt . ')'; ?></li>
                                        </div>
                                        <div class="col-sm"></div>
                                    </div>
                                    <div class="row">
                                        <div class="col-sm"></div>
                                        <div class="col-sm">
                                            <li>RAP Full Budget
                                        </div>
                                        <div class="col-sm text-right">
                                            : <?php echo number_format($TotalRap, 2, ',', '.'); ?></li>
                                        </div>
                                        <div class="col-sm"></div>
                                    </div>
                                    <div class="row">
                                        <div class="col-sm"></div>
                                        <div class="col-sm">
                                            <li>RAP Budget Used
                                        </div>
                                        <div class="col-sm text-right">
                                            : <?php echo number_format($TotalBudgetTerpakai, 2, ',', '.'); ?></li>
                                        </div>
                                        <div class="col-sm"></div>
                                    </div>
                                    <div class="row">
                                        <div class="col-sm"></div>
                                        <div class="col-sm">
                                            <li>Open RAP Limit
                                        </div>
                                        <div class="col-sm text-right">
                                            : <?php echo number_format($LimitBudget, 2, ',', '.'); ?></li>
                                        </div>
                                        <div class="col-sm"></div>
                                    </div>
                                    <div class="row">
                                        <div class="col-sm"></div>
                                        <div class="col-sm">
                                            <li>Total This Order
                                        </div>
                                        <div class="col-sm text-right">
                                            : <?php echo number_format($Subtotal, 2, ',', '.'); ?></li>
                                        </div>
                                        <div class="col-sm"></div>
                                    </div>
                                    <div class="row">
                                        <div class="col-sm"></div>
                                        <div class="col-sm">
                                            <li>Open Limit(After This Order)
                                        </div>
                                        <div class="col-sm text-right">
                                            : <?php echo number_format($SelisihPemakaian, 2, ',', '.'); ?></li>
                                        </div>
                                        <div class="col-sm"></div>
                                    </div>
                                    <div class="row">
                                        <div class="col-sm"></div>
                                        <div class="col-sm">
                                            <?php
                                            if ($SelisihPemakaian >= 0) {
                                                echo '<li><i class="fa-solid fa-square-check text-success"></i> <i class = "text-success">Validation Passed !!</i></li>';
                                            } else {
                                                echo '<li><i class="fa-solid fa-circle-xmark text-danger"></i> <i class = "text-danger">Validation Failed !!</i></li>';
                                            }
                                            ?>
                                        </div>
                                        <div class="col-sm text-right">

                                        </div>
                                        <div class="col-sm"></div>
                                    </div>
                                </td>
                            </tr>

                            <tr>
                                <td colspan="6"><br>
                                    <b class="text-lime">KOMPARASI YANG DIKERJAKAN PADA PO INI</b><br><br>
                                    <div class="row">
                                        <div class="col-sm">
                                            <quote class="text-muted">Date</quote>
                                        </div>
                                        <div class="col-sm">
                                            <quote class="text-muted">Supplier</quote>
                                        </div>
                                        <div class="col-sm text-right">
                                            <quote class="text-muted">Qty</quote>
                                        </div>
                                        <div class="col-sm text-right">
                                            <quote class="text-muted"><span class="badge badge-danger text-xs">DPP</span></quote>
                                        </div>
                                        <div class="col-sm text-right">
                                            <quote class="text-muted"><span class="badge badge-success text-xs">Incl PPN</span></quote>
                                        </div>
                                        <div class="col-sm text-right">
                                            <quote class="text-muted">Link</quote>
                                        </div>
                                        <div class="col-sm text-right">
                                            <quote class="text-muted">Picked</quote>
                                        </div>
                                    </div>

                                    <?php
                                    $q2 = mysqli_query($koneksi, "SELECT
                                                                                                tr_po_komparasi.HargaSatKomparasi,
                                                                                                ms_supplier.NmSupplier,
                                                                                                tr_po_komparasi.TglKomparasi,
                                                                                                tr_po_komparasi.LinkBarangKomparasi,
                                                                                                tr_po_komparasi.Dipilih,
                                                                                                tr_po_komparasi.QtyKomparasi,
                                                                                                tr_po_komparasi.IdPpn AS IdPpnKomparasiSamaPo
                                                                                            FROM
                                                                                                tr_po_komparasi,
                                                                                                ms_supplier
                                                                                            WHERE
                                                                                                tr_po_komparasi.IdPoReqDt = '" . $IdPoReqDt . "' AND
                                                                                                tr_po_komparasi.IdSupplier = ms_supplier.IdSupplier
                                                                                            ");

                                    while ($data_q2 = mysqli_fetch_array($q2)) {
                                        $TglKomparasi  = $data_q2['TglKomparasi'];
                                        $HargaSatKomparasi = $data_q2['HargaSatKomparasi'];
                                        $NmSupplier = $data_q2['NmSupplier'];
                                        $LinkBarangKomparasi  = $data_q2['LinkBarangKomparasi'];
                                        $Dipilih  = $data_q2['Dipilih'];
                                        $QtyKomparasi = $data_q2['QtyKomparasi'];

                                        if ($LinkBarangKomparasi != '') {
                                            $LinkNow = "<a href='$LinkBarangKomparasi' target='_new' class = 'text-white'>Click Here</a>";
                                        } else {
                                            $LinkNow = '<quote class = "">Not Available Link</quote>';
                                        }

                                        if ($Dipilih == 'y') {
                                            $DipilihTableNow = '<i class="fa-solid fa-check  text-success text-bold"></i>';
                                        } else {
                                            $DipilihTableNow = '<i class="fa-solid fa-ban text-danger"></i>';
                                        }

                                        $NilaiPpnSamaPo = ($HargaSatKomparasi * $PersenPpnActive) / 100;

                                        $IdPpnKomparasiSamaPo =  $data_q2['IdPpnKomparasiSamaPo'];


                                        //echo 'IdPpnKomparasiSamaPo = '.$IdPpnKomparasiSamaPo.'<br>';
                                        //echo 'IdPpnCek = '.$IdPpnCek;

                                        /*
                                            komparasi == 1 : include ppn,
                                            komparasi == 2 : exclude ppn,
                                            
                                            
                                            PO == 0     : po ada ppn,
                                            PO == 100   : po tak ada pppn,
                                        
                                        */


                                        if ($IdPpnKomparasiSamaPo == 0) {
                                            //harga database = harga dpp
                                            $NilaiPpnSamaPo = ($HargaSatKomparasi * $PersenPpnActive) / 100;
                                            $HargaDppSamaPo = $HargaSatKomparasi;
                                            $HargaPpnSamaPo = $HargaSatKomparasi + $NilaiPpnSamaPo;
                                        } else {
                                            //harga database sudah include ppn
                                            $NilaiPpnSamaPo = $HargaSatKomparasi - ($HargaSatKomparasi / (($PersenPpnActive / 100) + 1));
                                            $HargaPpnSamaPo = $HargaSatKomparasi;
                                            $HargaDppSamaPo = $HargaSatKomparasi - $NilaiPpnSamaPo;
                                        }





                                        //echo 'IdPpnKomparasiSamaPo = ' . $IdPpnKomparasiSamaPo;

                                    ?>

                                        <div class="row">
                                            <div class="col-sm">
                                                <li><?php echo datetoindo($TglKomparasi); ?>
                                            </div>
                                            <div class="col-sm"><?php echo $NmSupplier; ?></div>
                                            <div class="col-sm text-right"><?php echo number_format($QtyKomparasi, 2, ',', '.'); ?></div>
                                            <div class="col-sm text-right"><?php echo number_format($HargaDppSamaPo, 2, ',', '.'); ?></div>
                                            <div class="col-sm text-right"><?php echo number_format($HargaPpnSamaPo, 2, ',', '.'); ?></div>
                                            <div class="col-sm text-right"><?php echo $LinkNow; ?></div>
                                            <div class="col-sm text-right"><?php echo $DipilihTableNow; ?></div>
                                        </div>
                                    <?php

                                    }
                                    ?>
                                </td>
                            </tr>

                            <tr>
                                <td colspan="6"><br>
                                    <b class="text-lime">HISTORICAL KOMPARASI HARGA YANG DILAKUKAN SEBELUM PO INI</b><br><br>
                                    <div class="row">
                                        <div class="col-sm">
                                            <quote class="text-muted">Date</quote>
                                        </div>
                                        <div class="col-sm">
                                            <quote class="text-muted">Supplier</quote>
                                        </div>
                                        <div class="col-sm text-right">
                                            <quote class="text-muted">Qty</quote>
                                        </div>
                                        <div class="col-sm text-right">
                                            <quote class="text-muted"><span class="badge badge-danger text-xs">DPP</span></quote>
                                        </div>
                                        <div class="col-sm text-right">
                                            <quote class="text-muted"><span class="badge badge-success text-xs">Incl PPN</span></quote>
                                        </div>
                                        <div class="col-sm text-right">
                                            <quote class="text-muted">Link</quote>
                                        </div>
                                        <div class="col-sm text-right">
                                            <quote class="text-muted">Picked</quote>
                                        </div>
                                    </div>

                                    <?php
                                    $q3 = mysqli_query($koneksi, "SELECT
                                                                                            tr_po_komparasi.TglKomparasi,
                                                                                            tr_po_komparasi.HargaSatKomparasi,
                                                                                            tr_po_komparasi.LinkBarangKomparasi,
                                                                                            ms_supplier.NmSupplier,
                                                                                            tr_po_komparasi.Dipilih,
                                                                                            tr_po_komparasi.QtyKomparasi,
                                                                                            tr_po_komparasi.IdPpn AS IdPpnHistory
                                                                                        from
                                                                                            tr_po_komparasi,
                                                                                            ms_supplier
                                                                                        where
                                                                                            tr_po_komparasi.IdBarang = '" . $IdBarang . "' AND
                                                                                            tr_po_komparasi.IdSupplier = ms_supplier.IdSupplier AND
                                                                                            tr_po_komparasi.IdPoReqDt != '" . $IdPoReqDt . "'
                                                                                    ");
                                    while ($data_q3 = mysqli_fetch_array($q3)) {
                                        $TglKomparasi_history = $data_q3['TglKomparasi'];
                                        $NmSupplier_history = $data_q3['NmSupplier'];
                                        $HargaSatKomparasi_history = $data_q3['HargaSatKomparasi'];
                                        $LinkBarangKomparasi_history = $data_q3['LinkBarangKomparasi'];
                                        $Dipilih_history = $data_q3['Dipilih'];
                                        $QtyKomparasiHistrory = $data_q3['QtyKomparasi'];

                                        if ($LinkBarangKomparasi_history != '') {
                                            $Link = "<a href='$LinkBarangKomparasi_history' target='_new' class = 'text-white'>Click Here</a>";
                                        } else {
                                            $Link = '<quote class = "text-danger">Not Available Link</quote>';
                                        }

                                        if ($Dipilih_history == 'y') {
                                            $DipilihTable = '<i class="fa-solid fa-check  text-success text-bold"></i>';
                                        } else {
                                            $DipilihTable = '<i class="fa-solid fa-ban text-danger"></i>';
                                        }


                                        $IdPpnHistory = $data_q3['IdPpnHistory'];
                                        $NilaiPpnHistory = $HargaSatKomparasi_history - ($HargaSatKomparasi_history / (($PersenPpnActive / 100) + 1));

                                        if ($IdPpnHistory == 0) {
                                            //harga database = harga dpp
                                            $NilaiPpnHistory = ($HargaSatKomparasi_history * $PersenPpnActive) / 100;
                                            $HargaDppHistory = $HargaSatKomparasi_history;
                                            $HargaPpnHistory = $HargaSatKomparasi_history + $NilaiPpnHistory;
                                        } else {
                                            //harga database sudah include ppn
                                            $NilaiPpnHistory = $HargaSatKomparasi_history - ($HargaSatKomparasi_history / (($PersenPpnActive / 100) + 1));
                                            $HargaDppHistory = $HargaSatKomparasi_history - $NilaiPpnHistory;
                                            $HargaPpnHistory = $HargaSatKomparasi_history;
                                        }







                                    ?>
                                        <div class="row">
                                            <div class="col-sm">
                                                <li><?php echo datetoindo($TglKomparasi_history); ?>
                                            </div>
                                            <div class="col-sm"><?php echo $NmSupplier_history; ?></div>
                                            <div class="col-sm text-right"><?php echo number_format($QtyKomparasiHistrory, 2, ',', '.'); ?></div>
                                            <div class="col-sm text-right"><?php echo number_format($HargaDppHistory, 2, ',', '.'); ?></div>
                                            <div class="col-sm text-right"><?php echo number_format($HargaPpnHistory, 2, ',', '.'); ?></div>
                                            <div class="col-sm text-right"><?php echo $Link; ?></div>
                                            <div class="col-sm text-right"><?php echo $DipilihTable; ?></div>
                                        </div>
                                    <?php
                                    }

                                    //dari dpo
                                    $q39 = mysqli_query($koneksi, "SELECT
                                                                        tr_dpo_3.NilaiDpp AS NilaiDpp_Dpo,
                                                                        tr_dpo_3.Qty AS Qty_Dpo,
                                                                        tr_dpo_3.IdPpn AS IdPpn_Dpo,
                                                                        tr_dpo_3.LastUpdateDate AS Tgl_Dpo,
                                                                        ms_supplier.NmSupplier AS NmSupplier_Dpo,
                                                                        tr_dpo_3.LastUpdateBy AS Compare_Dpo
                                                                    FROM
                                                                        tr_dpo_3,
                                                                        tr_dpo_2,
                                                                        ms_supplier
                                                                    WHERE
                                                                        IdBarang = '$IdBarang' AND
                                                                        StatusDpo3 = 'a' AND
                                                                        tr_dpo_3.IdDpo2 = tr_dpo_2.IdDpo2 AND
                                                                        ms_supplier.IdSupplier = tr_dpo_2.IdSupplier

                                                                    ");
                                    while ($data_q39 = mysqli_fetch_assoc($q39)) {

                                        $Qty_Dpo = $data_q39['Qty_Dpo'];

                                        $Tgl_Dpo = $data_q39['Tgl_Dpo'];
                                        $Compare_Dpo = $data_q39['Compare_Dpo'];
                                        $NmSupplier_Dpo  = $data_q39['NmSupplier_Dpo'];

                                        $IdPpnDpo = $data_q39['IdPpnDpo'];
                                        $HargaSatuan_Dpo = $data_q39['NilaiDpp_Dpo'];

                                        $NilaiPpn_Dpo = ($HargaSatuan_Dpo * $PersenPpnActive) / 100;

                                        if ($IdPpnDpo == 100) {
                                            //harga database = harga dpp
                                            $HargaDpp_Dpo = $HargaSatuan_Dpo;
                                            $HargaPpn_Dpo = $HargaSatuan_Dpo + $NilaiPpn_Dpo;
                                        } else {
                                            //harga database sudah include ppn
                                            $HargaPpn_Dpo = $HargaSatuan_Dpo;
                                            $HargaDpp_Dpo = $HargaSatuan_Dpo - $NilaiPpn_Dpo;
                                        }
                                    ?>
                                        <div class="row">
                                            <div class="col-sm">
                                                <li><?php echo datetoindo($Tgl_Dpo); ?>
                                            </div>
                                            <div class="col-sm"><?php echo $NmSupplier_Dpo; ?></div>
                                            <div class="col-sm text-right"><?php echo number_format($Qty_Dpo, 2, ',', '.'); ?></div>
                                            <div class="col-sm text-right"><?php echo number_format($HargaDpp_Dpo, 2, ',', '.'); ?></div>
                                            <div class="col-sm text-right"><?php echo number_format($HargaPpn_Dpo, 2, ',', '.'); ?></div>
                                            <div class="col-sm text-right">Direct</div>
                                            <div class="col-sm text-right"><i class="fa-solid fa-check  text-success text-bold"></i></div>
                                        </div>

                                    <?php
                                    }
                                    ?>

                                </td>
                            </tr>
                        </tbody>
                    </table>

                </div>
            </div>

        <?php
        }
        ?>


        <!-- mengambil biaya -->
        <div class="card card-warning collapsed-card">
            <div class="card-header">
                <h3 class="card-title">Other Cost</h3>
                <div class="card-tools">
                    <button type="button" class="btn btn-tool" data-card-widget="collapse">
                        <i class="fas fa-plus fa-xs"></i>
                    </button>
                    <button type="button" class="btn btn-tool" data-card-widget="maximize">
                        <i class="fas fa-expand fa-xs"></i>
                    </button>
                </div>
            </div>
            <div class="card-body">

                <?php
                $noCost = 1;
                $Gt_Cost = 0;
                $Gt_Kotor = 0;
                $q6 = mysqli_query($koneksi, "SELECT
                                                                        ms_general_cost.NmGeneralCost,
                                                                        tr_po_cost_dt.JumlahKotor,
                                                                        ms_tax.KetTax AS KetTaxCost,
                                                                        tr_po_cost_dt.JumlahTax AS JumlahTaxCost,
                                                                        tr_po_cost_dt.IdPoCostDt,
                                                                        tr_po_cost_dt.KetCostDt
                                                                    FROM
                                                                        tr_po_cost_dt,
                                                                        ms_general_cost,
                                                                        ms_tax
                                                                    WHERE
                                                                        tr_po_cost_dt.IdPoHd = '" . $IdPoHd_form_approve . "' AND
                                                                        tr_po_cost_dt.IdGeneralCost = ms_general_cost.IdGeneralCost AND
                                                                        tr_po_cost_dt.IdTax = ms_tax.IdTax
                                                                    ");

                $ada_q6 = mysqli_num_rows($q6);

                if ($ada_q6 == 0) {
                    echo '<i class="fa-solid fa-circle-info"></i> No Additional Cost for this transaction';
                    $SelisihPemakaianAkhir = $SelisihPemakaian;
                } else {
                ?>
                    <div class="row">
                        <div class="col-sm">
                            <table class="table table-sm table-hover text-nowrap">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Description</th>
                                        <th>Notes</th>
                                        <th>Tax</th>
                                        <th class="text-right">Cost Amount</th>
                                        <th class="text-right">Tax Amount</th>
                                        <th class="text-right">Net Cost</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    while ($data_q6 = mysqli_fetch_array($q6)) {
                                        $NmGeneralCost = $data_q6['NmGeneralCost'];
                                        $JumlahKotor = $data_q6['JumlahKotor'];
                                        $KetTaxCost = $data_q6['KetTaxCost'];
                                        $JumlahTaxCost = $data_q6['JumlahTaxCost'];

                                        $IdPoCostDt = $data_q6['IdPoCostDt'];
                                        $KetCostDt = $data_q6['KetCostDt'];

                                        $NetCost = $JumlahKotor + $JumlahTaxCost;
                                        $Gt_Cost = $Gt_Cost + $NetCost;

                                        $Gt_Kotor = $Gt_Kotor + $JumlahKotor;



                                    ?>
                                        <tr>
                                            <td><?php echo $noCost; ?></td>
                                            <td><?php echo $NmGeneralCost; ?></td>
                                            <td><?php echo $KetCostDt; ?></td>
                                            <td><?php echo $KetTaxCost; ?></td>
                                            <td class="text-right"><?php echo number_format($JumlahKotor, 2, ',', '.'); ?></td>
                                            <td class="text-right"><?php echo number_format($JumlahTaxCost, 2, ',', '.'); ?></td>
                                            <td class="text-right"><?php echo number_format($NetCost, 2, ',', '.'); ?></td>

                                        </tr>
                                    <?php
                                        $noCost++;
                                    }

                                    ?>

                                </tbody>
                                <tfoot>
                                    <tr>
                                        <th colspan="3"></th>
                                        <th class="text-left">Total Cost</th>
                                        <th class="text-right"><?php echo number_format($Gt_Kotor, 2, ',', '.'); ?></th>
                                        <th colspan="2"></th>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-sm">
                            <table class="table-sm table-hover no-bordered">
                                <thead>
                                    <tr>
                                        <th class="text-lime">BUDGETING</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    //mengambil coa dari tr_po_cost_dt
                                    $q7 = mysqli_query($koneksi, "SELECT
                                                                                                    tr_po_cost_dt.KdMsCoaProjectDt AS KdMsCoaProjectDt_Cost,
                                                                                                    ms_coa_project_dt.NmMsCoaProjectDt AS NmMsCoaProjectDt_Cost
                                                                                                FROM
                                                                                                    tr_po_cost_dt,
                                                                                                    ms_coa_project_dt
                                                                                                WHERE
                                                                                                    tr_po_cost_dt.IdPoHd = '" . $IdPoHd_form_approve . "' AND
                                                                                                    tr_po_cost_dt.KdMsCoaProjectDt = ms_coa_project_dt.KdMsCoaProjectDt
                                                                                                ");
                                    $data_q7 = mysqli_fetch_array($q7);
                                    $KdMsCoaProjectDt_Cost = $data_q7['KdMsCoaProjectDt_Cost'];
                                    $NmMsCoaProjectDt_Cost  = $data_q7['NmMsCoaProjectDt_Cost'];

                                    $OpenLimitCost = $TotalRap - $SelisihPemakaian;
                                    $SelisihPemakaianAkhir = $OpenLimitCost - $Gt_Kotor;


                                    //echo 'IdPoHd_form_approve = '.$;


                                    ?>
                                    <tr>
                                        <td class="col-4 text-right">Coa Connected :</td>
                                        <td class="col-4 text-right"> <?php echo $KdMsCoaProjectDt_Cost . ' (' . $NmMsCoaProjectDt_Cost . ')'; ?></td>
                                    </tr>
                                    <tr>
                                        <td class="col-4 text-right">RAP Full Budget :</td>
                                        <td class="col-4 text-right"> <?php echo number_format($TotalRap, 2, ',', '.'); ?></td>
                                    </tr>
                                    <tr>
                                        <td class="col-4 text-right">RAP Budget Used :</td>
                                        <td class="col-4 text-right"> <?php echo number_format($SelisihPemakaian, 2, ',', '.'); ?></td>
                                    </tr>
                                    <tr>
                                        <td class="col-4 text-right">Open RAP Limit :</td>
                                        <td class="col-4 text-right"> <?php echo number_format($OpenLimitCost, 2, ',', '.'); ?></td>
                                    </tr>
                                    <tr>
                                        <td class="col-4 text-right">This Transaction :</td>
                                        <td class="col-4 text-right"> <?php echo number_format($Gt_Kotor, 2, ',', '.'); ?></td>
                                    </tr>
                                    <tr>
                                        <td class="col-4 text-right">Open Limit(After This Order) :</td>
                                        <td class="col-4 text-right"> <?php echo number_format($SelisihPemakaianAkhir, 2, ',', '.'); ?></td>
                                    </tr>
                                    <tr class="col-8 text-right">
                                        <td colspan="2">
                                            <?php
                                            if ($SelisihPemakaianAkhir >= 0) {
                                                echo '<i class="fa-solid fa-square-check text-success"></i> <i class = "text-success">Validation Passed !!</i>';
                                            } else {
                                                echo '<i class="fa-solid fa-circle-xmark text-danger"></i> <i class = "text-danger">Validation Failed !!</i>';
                                            }
                                            ?>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                <?php
                }
                ?>
            </div>
        </div>

        <?php

        ?>

        <input type="number" Id="SisaBudget_form_posting" value="<?php echo $SelisihPemakaianAkhir; ?>" hidden>
    <?php

    } else {
        echo '';
    }
    ?>

</div>