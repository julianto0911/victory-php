<?php
if (!in_array('99_y', $ValidasiAccess)) {
    echo '<div class="error-content text-center">';
    echo '<br><br>';
    echo '<h3><i class="fas fa-exclamation-triangle text-warning"></i> Oops! You Do Not Have Permission To Access This Page</h3>';
    echo '<p>If you are team member of any project, Please contact your team leader immediately.</p>';
    echo '</div>';
} else {
    $IdProject = $_GET['detail_1'];
    $TabWindow = $_GET['detail_2']; 
    $TabWindow = $var6['detail_6'];
    $TabDpo = $var6['detail_7'];

    if (!in_array($IdProject, $IdProjectAccess)) {
        echo '<div class="error-content text-center">';
        echo '<br><br>';
        echo '<h3><i class="fas fa-exclamation-triangle text-warning"></i> Oops! You Do Not Have Permission To Access This Project</h3>';
        echo '<p>If you are team member of any project, Please contact your team leader immediately.</p>';
    } else {
        $q1 = mysqli_query($koneksi, "SELECT 
                                                tr_project.NmProject,
                                                tr_project.AlmtProject,
                                                tr_project_setting.TelegramNotif
                                            FROM 
                                                tr_project,
                                                tr_project_setting
                                            WHERE 
                                                tr_project.IdProject = tr_project_setting.IdProject AND
                                                tr_project.IdProject = '" . $IdProject . "'
                                    ");


        $data_q1 = mysqli_fetch_array($q1);

        $NmProject = $data_q1['NmProject'];
        $AlmtProject = $data_q1['AlmtProject'];
        $TelegramNotif = $data_q1['TelegramNotif'];

        //MENGAMBIL DETAIL TRANSASI
        $q2 = mysqli_query($koneksi, "SELECT
                                        tr_dpo_reim_hd.StatusDpoReimHd,
                                        tr_dpo_reim_hd.TglReim,
                                        tr_dpo_reim_hd.TotalReim,
                                        tr_dpo_reim_hd.PengajuanBy,
                                        tr_dpo_reim_hd.PengajuanDate,
                                        tr_dpo_reim_hd.ValidateBy,
                                        tr_dpo_reim_hd.ValidateDate
                                    FROM
                                        tr_dpo_reim_hd
                                    WHERE
                                        IdDpoReimHd = '$IdPrelimReqHd' AND
                                        IdProject = '$IdProject'
                                    ");
        $data_q2 = mysqli_fetch_assoc($q2);
        $StatusDpoReimHd = $data_q2['StatusDpoReimHd'];
        $TglReim = $data_q2['TglReim'];
        $TotalReim = $data_q2['TotalReim'];
        $PengajuanBy = $data_q2['PengajuanBy'];
        $PengajuanDate = $data_q2['PengajuanDate'];
        $ValidateBy = $data_q2['ValidateBy'];
        $ValidateDate = $data_q2['ValidateDate'];

        if ($StatusDpoReimHd == 'b') {
            $StatusDpoReimHdKata = '<span class="badge badge-warning text-sm">Menunggu Validate</span>';
        } else if ($StatusDpoReimHd == 'c') {
            $StatusDpoReimHdKata = '<span class="badge badge-warning text-sm">Menunggu Pembayaran</span>';
        } else if ($StatusDpoReimHd == 'e') {
            $StatusDpoReimHdKata = '<span class="badge badge-danger text-sm">completed</span>';
        }



?>
        <!DOCTYPE html>
        <html lang="en">

        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>Reimburse <?php echo $IdPrelimReqHd; ?></title>
            <script src="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/jquery/jquery.min.js"></script>
        </head>

        <body>
            <section class="content-header">
                <div class="container-fluid">
                    <div class="row mb-2">
                        <div class="col-sm-6 ">
                            <?php echo $NmProject; ?><br>
                            <quote class="text-muted"><?php echo $AlmtProject; ?></quote>
                        </div>
                        <div class="col-sm-6 text-right">
                            <h4>
                                <small>REIMBURSE <?php echo $IdPrelimReqHd; ?></small>
                            </h4>

                        </div>
                        <div class="col-sm-12">
                            <ol class="breadcrumb float-sm-right">
                                <li class="breadcrumb-item"><a style='text-decoration: none; color:white'>Transaction</a></li>
                                <li class="breadcrumb-item"><a style='text-decoration: none; color:aqua' href="media?page=J000">Material</a></li>
                                <li class="breadcrumb-item"><a style='text-decoration: none; color:aqua' href="media?page=J001&<?php echo ('detail_1=' . $IdProject . '&detail_2=5&detail_3=2'); ?>"><?php echo $NmProject; ?></a></li>
                                <li class="breadcrumb-item active"><?php echo $IdPrelimReqHd; ?></li>
                            </ol>
                        </div>
                    </div>
                </div>
            </section>

            <section class="content">
                <div class="container-fluid">
                    <form action="Pages/Project/ProjectPurchaseOrder/Material/MaterialPerProject/DirectPo/Kalender/Finance/SaveValidate.php" method="POST" autocomplete="off">


                        <div class="row">
                            <div class="col-sm">
                                <a class="btn btn-secondary btn-solid btn-xs col-sm-2" href="media?page=J001&<?php echo ('detail_1=' . $IdProject . '&detail_2=5&detail_3=2'); ?>">Back</a>
                            </div>
                            <div class="col-sm-2 text-right">

                                <?php echo $StatusDpoReimHdKata; ?>
                            </div>
                        </div>

                        <br>

                        <div class="card">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-sm">
                                        <div class="row">
                                            <div class="col-sm">
                                                Transaction No <br>
                                                Document Date <br>
                                                Amount
                                            </div>
                                            <div class="col-sm">
                                                : <?php echo $IdPrelimReqHd; ?><br>
                                                : <?php echo datetoindo($TglReim); ?> <br>
                                                : Rp. <?php echo number_format($TotalReim, 2, ',', '.'); ?>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-sm">
                                        <div class="row">
                                            <div class="col-sm">
                                                Project <br>
                                                Input <br>
                                                Matching & Validate
                                            </div>
                                            <div class="col-sm">
                                                : <?php echo '#' . $IdProject . ' - ' . $NmProject; ?><br>
                                                : <?php echo $PengajuanBy . ' @ ' . $PengajuanDate; ?><br>
                                                : <?php echo $ValidateBy . ' @ ' . $ValidateDate; ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>


                        <?php
                        $JumlahMatch = 0;
                        $JumlahBarang = 0;

                        $All_Keluar = 0;
                        $All_Dpp = 0;
                        $All_Ppn = 0;
                        $All_Pph = 0;

                        $q3 = mysqli_query($koneksi, "SELECT
                                                        tr_dpo_1.IdDpo1,
                                                        tr_dpo_1.TglDpo1,
                                                        tr_dpo_1.Total
                                                    FROM
                                                        tr_dpo_1
                                                    WHERE
                                                        tr_dpo_1.IdDpoReimHd = '$IdPrelimReqHd' AND
                                                        tr_dpo_1.IdProject = '$IdProject' 
                                                    ");
                        while ($data_q3 = mysqli_fetch_assoc($q3)) {
                            $IdDpo1 = $data_q3['IdDpo1'];
                            $TglDpo1 = $data_q3['TglDpo1'];
                            $Total = $data_q3['Total'];



                        ?>
                            <div class="callout callout-info bg-dark">
                                <span class="badge badge-success text-sm"><?php echo datetoindo($TglDpo1); ?></span>

                                <?php
                                //mengambil tr_dpo_2


                                $q4 = mysqli_query($koneksi, "SELECT
                                                            tr_dpo_2.IdDpo2,
                                                            tr_dpo_2.FotoDpo2,
                                                            ms_supplier.NmSupplier
                                                        FROM
                                                            tr_dpo_2,
                                                            ms_supplier
                                                        WHERE
                                                            tr_dpo_2.IdDpo1 = '$IdDpo1' AND
                                                            tr_dpo_2.StatusDpo2 = 'a' AND
                                                            tr_dpo_2.IdSupplier = ms_supplier.IdSupplier
                                                    ");
                                while ($data_q4 = mysqli_fetch_assoc($q4)) {
                                    $IdDpo2 = $data_q4['IdDpo2'];
                                    $FotoDpo2 = $data_q4['FotoDpo2'];
                                    $NmSupplier = $data_q4['NmSupplier'];
                                    
                                    $fileType = pathinfo($FotoDpo2, PATHINFO_EXTENSION);
                                    
                                     if ($fileType == 'pdf' or $fileType == 'PDF') {
                                         ?>
                                            <div class="row">
                                                <div class="col-sm text-right">
                                                   <a href="UploadFile/Project/Material/Dpo/<?php echo $IdProject; ?>/<?php echo $FotoDpo2; ?>" class='text-warning' target='_new'> Invoice</a>
                                                </div>
                                            </div>
                                         <?php
                                     }
                                     else {
                                        ?>
                                            <div class="row">
                                                <div class="col-sm text-right">
                                                    <?php echo $NmSupplier; ?> <a class="example-image-link text-info" href="UploadFile/Project/Material/Dpo/<?php echo $IdProject; ?>/<?php echo $FotoDpo2; ?> " data-lightbox="example-set"> Invoice</a>
                                                </div>
                                            </div>
                                        <?php
                                     }
                                     ?>
                                            


                                    <div class="row">
                                        <div class="col-sm">
                                            <table class="table table-sm table-hover" style="width: 100%;">
                                                <thead>
                                                    <tr>
                                                        <th style="width: 5%;">No</th>
                                                        <th style="width: 5%;">Item Code</th>
                                                        <th style="width: 5%;">Brand</th>
                                                        <th>Name</th>
                                                        <th class="text-right" style="width: 5%;">Oty</th>
                                                        <th class="text-right" style="width: 10%;">Unit Price</th>
                                                        <th class="text-right" style="width: 10%;">Total Dpp</th>
                                                        <th class="text-right" style="width: 10%;">Ppn</th>
                                                        <th class="text-right" style="width: 10%;">Pph</th>
                                                        <th class="text-right" style="width: 10%;">Subtotal</th>
                                                        <th class="text-right" style="width: 5%;">GR</th>
                                                        <th class="text-right" style="width: 5%;">Match</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php
                                                    $NoBrg = 1;

                                                    $GtDpp3 = 0;
                                                    $GtPpn3 = 0;
                                                    $GtPph3 = 0;
                                                    $GtTotalKeluar3 = 0;

                                                    $q5 = mysqli_query($koneksi, "SELECT
                                                                                    tr_dpo_3.IdDpo3,
                                                                                    tr_dpo_3.IdBarang,
                                                                                    ms_inventory_merek.NmMsMerek,
                                                                                    ms_inventory_barang.NmBarang,
                                                                                    tr_dpo_3.Qty AS QtyPo,
                                                                                    tr_dpo_3.NilaiDpp,
                                                                                    tr_dpo_3.NilaiPpn,
                                                                                    tr_dpo_3.NilaiPph,
                                                                                    tr_dpo_3.TotalKeluar,
                                                                                    tr_dpo_3.SubtotalDpp
                                                                                FROM
                                                                                    tr_dpo_3,
                                                                                    ms_inventory_barang,
                                                                                    ms_inventory_merek
                                                                                WHERE
                                                                                    tr_dpo_3.IdDpo2 = '$IdDpo2' AND
                                                                                    tr_dpo_3.StatusDpo3 = 'a' AND
                                                                                    tr_dpo_3.IdBarang = ms_inventory_barang.IdBarang AND
                                                                                    ms_inventory_barang.IdMsMerek = ms_inventory_merek.IdMsMerek
                                                                            ");

                                                    while ($data_q5 = mysqli_fetch_assoc($q5)) {
                                                        $IdDpo3 = $data_q5['IdDpo3'];
                                                        $IdBarang = $data_q5['IdBarang'];
                                                        $NmMsMerek  = $data_q5['NmMsMerek'];
                                                        $NmBarang  = $data_q5['NmBarang'];
                                                        $QtyPo = $data_q5['QtyPo'];

                                                        $JumlahBarang++;

                                                        $NilaiDpp = $data_q5['NilaiDpp'];
                                                        $NilaiPpn = $data_q5['NilaiPpn'];
                                                        $NilaiPph = $data_q5['NilaiPph'];
                                                        $TotalKeluar = $data_q5['TotalKeluar'];
                                                        $SubtotalDpp  = $data_q5['SubtotalDpp'];


                                                        //mengeambil GR
                                                        $q6 = mysqli_query($koneksi, "SELECT
                                                                                        rpt_stockcard.Qty AS QtyGr,
                                                                                        rpt_stockcard.Hpp AS HppGr
                                                                                    FROM
                                                                                        rpt_stockcard
                                                                                    WHERE
                                                                                        rpt_stockcard.IdBarang = '$IdBarang' AND
                                                                                        rpt_stockcard.DocNo = 'VUK/DPO/$IdProject/$IdDpo3' AND
                                                                                        rpt_stockcard.KeluarMasuk = 'i' AND
                                                                                        rpt_stockcard.IdProject = '$IdProject'
                                                                                ");
                                                        $data_q6 = mysqli_fetch_assoc($q6);
                                                        $QtyGr = $data_q6['QtyGr'];

                                                        if ($QtyPo == $QtyGr) {
                                                            $MatchCek = '<input type="checkbox" name= "MatchCek" value="true" checked required onclick="return false;">';
                                                            $JumlahMatch++;
                                                            $StatusKata = '<span class="badge badge-success">Match</span>';
                                                        } else {
                                                            $MatchCek = '<input type="checkbox" name= "MatchCek" value="" required onclick="return false;">';
                                                            $StatusKata = '<span class="badge badge-danger">Unmatch</span>';
                                                        }

                                                        $GtDpp3 = $GtDpp3 + $SubtotalDpp;
                                                        $GtPpn3 = $GtPpn3 + $NilaiPpn;
                                                        $GtPph3 = $GtPph3 + $NilaiPph;
                                                        $GtTotalKeluar3 = $GtTotalKeluar3 + $TotalKeluar;



                                                    ?>
                                                        <tr>
                                                            <td><?php echo $NoBrg; ?></td>
                                                            <td>
                                                                <?php echo $IdBarang; ?>

                                                            </td>
                                                            <td><?php echo $NmMsMerek; ?></td>
                                                            <td><?php echo $NmBarang; ?></td>
                                                            <td class="text-right"><?php echo number_format($QtyPo, 2, ',', '.'); ?></td>
                                                            <td class="text-right"><?php echo number_format($NilaiDpp, 2, ',', '.'); ?></td>
                                                            <td class="text-right"><?php echo number_format($SubtotalDpp, 2, ',', '.'); ?></td>
                                                            <td class="text-right"><?php echo number_format($NilaiPpn, 2, ',', '.'); ?></td>
                                                            <td class="text-right"><?php echo number_format($NilaiPph, 2, ',', '.'); ?></td>
                                                            <td class="text-right"><?php echo number_format($TotalKeluar, 2, ',', '.'); ?></td>
                                                            <td class="text-right"><?php echo number_format($QtyGr, 2, ',', '.'); ?></td>
                                                            <td class="text-right"><?php echo $MatchCek; ?></td>
                                                        </tr>
                                                    <?php
                                                        $NoBrg++;
                                                    }
                                                    ?>
                                                </tbody>
                                                <tfoot>
                                                    <tr>
                                                        <th colspan="6">Total</th>
                                                        <th class="text-right"><?php echo number_format($GtDpp3, 2, ',', '.'); ?></th>
                                                        <th class="text-right"><?php echo number_format($GtPpn3, 2, ',', '.'); ?></th>
                                                        <th class="text-right"><?php echo number_format($GtPph3, 2, ',', '.'); ?></th>
                                                        <th class="text-right"><?php echo number_format($GtTotalKeluar3, 2, ',', '.'); ?></th>
                                                        <th></th>
                                                        <th></th>
                                                    </tr>
                                                </tfoot>
                                            </table>
                                        </div>
                                    </div>

                                <?php
                                    $All_Dpp = $All_Dpp + $GtDpp3;
                                    $All_Keluar = $All_Keluar + $GtTotalKeluar3;
                                    $All_Ppn = $All_Ppn + $GtPpn3;
                                    $All_Pph = $All_Pph + $GtPph3;
                                }
                                ?>
                            </div>
                        <?php
                        }
                        ?>


                        <div class="card">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-sm  text-right">TOTAL DPP</div>
                                    <div class="col-sm-3 text-right"><?php echo number_format($All_Dpp, 2, ',', '.'); ?></div>
                                </div>
                                <div class="row">
                                    <div class="col-sm  text-right">TOTAL PPN</div>
                                    <div class="col-sm-3 text-right"><?php echo number_format($All_Ppn, 2, ',', '.'); ?></div>
                                </div>
                                <div class="row">
                                    <div class="col-sm text-right">TOTAL PPH</div>
                                    <div class="col-sm-3 text-right"><?php echo number_format($All_Pph, 2, ',', '.'); ?></div>
                                </div>
                                <div class="row text-bold">
                                    <div class="col-sm text-right">TOTAL REIMBURSE</div>
                                    <div class="col-sm-3 text-right"><?php echo number_format($All_Keluar, 2, ',', '.'); ?></div>
                                </div>
                            </div>
                        </div>

                        <!-- FORM INPUT -->
                        <input type="text" name="IdDpoReimHd" value="<?php echo $IdPrelimReqHd; ?>" required hidden>
                        <input type="number" name="IdProject" value="<?php echo $IdProject; ?>" required hidden>


                        <div class="row">

                            <div class="col-sm text-right">
                                <?php
                                if ($JumlahBarang == $JumlahMatch and $StatusDpoReimHd == 'b' and in_array('58_y',$ValidasiInput)) {
                                    echo '<input type="submit" name="Save_ValidateAll" value="Validate All" class="btn btn-success btn-xs col-2" onclick="return confirm(`Apakah anda yakin akan Validate data ini ?`);" />';
                                } else {
                                    echo '<a class="btn btn-success btn-xs col-2 disabled">Validate</a>';
                                }
                                ?>
                            </div>
                        </div>

                    </form>
                </div>
            </section>

        </body>

        </html>
<?php

    }
}
