<?php
$BackFromTask = $_GET['BackFromTask'];
if ($BackFromTask) {
    
    include 'Function/DatePendek.php';


    //memotong request url depan
    $var4 = substr(($_SERVER['REQUEST_URI']), 0, 25);
    //echo 'var4 = '.$var4.'<br>';

    //memotong REQUEST_URI belakang
    $var2 = substr(($_SERVER['REQUEST_URI']), 35);
    //echo 'var2 = '.$var2.'<br>';

    //menggabungkan url
    $var5 = $var4 . $var2;
    //echo 'var5 = '.$var5.'<br>';	

    //untuk mendecode url yang di enrypsi
    $IdTaskHd = $_GET['detail_1'];
    $JenisTransaksi = $_GET['detail_2'];
    $IdPoHd_cek = $_GET['detail_3'];
    $IdPoHd = substr($IdPoHd_cek, 0, 18);


?>
    <div class="callout callout-warning">
        <p>
            <i class="fa-solid fa-circle-info fa-beat text-warning"></i> Your last view : <br>
            Task #<?php echo $IdTaskHd; ?> | Transaction No : <?php echo $IdPoHd; ?> | Transaksi <?php echo $JenisTransaksi; ?>
        </p>
    </div>
<?php
}

$MyIdJabatan  = $IdUserLevel;
//echo 'MyIdDivision = ' . $MyIdDivision . '<br>';
//echo 'IdUserLevel = ' . $IdUserLevel . '<br>';
//echo 'MyIdJabatan = ' . $MyIdJabatan . '<br>';

?>
<div class="card card-primary card-outline">
    <div class="card-header">
        <h3 class="card-title text-sm">Your Task List</h3>
        <div class="card-tools">
            <button type="button" class="btn btn-tool" data-card-widget="maximize">
                <i class="fas fa-expand"></i>
            </button>
            <button type="button" class="btn btn-tool" data-card-widget="collapse">
                <i class="fas fa-minus"></i>
            </button>
            <button type="button" class="btn btn-tool" data-card-widget="remove">
                <i class="fas fa-times"></i>
            </button>
        </div>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-sm">
                <table class="table table-sm table-hover" id="TableIdTask">
                    <thead>
                        <tr>
                            <th>Task #</th>
                            <th>From</th>
                            <th>Description</th>
                            <th>Vendor</th>
                            <th>Status</th>
                            <th>Transaction No</th>
                            <th class="text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        include 'Function/datetimeFunc.php';
                        $q1 = mysqli_query($koneksi, "SELECT
                                                                tr_task_hd.IdTaskHd,
                                                                tr_task_hd.InputBy,
                                                                tr_task_hd.InputDate,
                                                                sys_division.NmDivision AS NmDivPengirim,
                                                                tr_task_hd.KetTaskHd,
                                                                tr_task_hd.IdProject AS IdProjectPengirim,
                                                                tr_project.NmProject AS NmProjectPengirim,
                                                                tr_task_hd.TypeTransaksi,
                                                                tr_task_hd.NoTransaksi,
                                                                tr_task_hd.StatustaskHd,
                                                                tr_task_hd.IdJabatan_Tujuan
                                                            FROM
                                                                tr_task_hd,
                                                                sys_division,
                                                                tr_project,
                                                                tr_project_team_new
                                                            WHERE
                                                                tr_task_hd.IdDiv_Tujuan = '" . $MyIdDivision . "' AND
                                                                StatusTaskHd != 'c' AND
                                                                tr_task_hd.IdDiv_Asal = sys_division.IdDivison AND
                                                                tr_task_hd.IdProject = tr_project.IdProject AND
                                                                tr_task_hd.IdProject = tr_project_team_new.IdProject AND
                                                                tr_project_team_new.UserId = '" . $UserId . "'
                                                            GROUP BY
                                                                tr_task_hd.IdTaskHd
                                                            "); //GROUP BY

                        while ($data_q1 = mysqli_fetch_assoc($q1)) {
                            $IdTaskHd = $data_q1['IdTaskHd'];
                            $InputDate = $data_q1['InputDate'];

                            $InputBy = $data_q1['InputBy'];
                            $NmDivPengirim = $data_q1['NmDivPengirim'];

                            $KetTaskHd = $data_q1['KetTaskHd'];
                            $IdProjectPengirim = $data_q1['IdProjectPengirim'];
                            $NmProjectPengirim = $data_q1['NmProjectPengirim'];

                            $TypeTransaksi = $data_q1['TypeTransaksi'];
                            $NoTransaksi  = $data_q1['NoTransaksi'];

                            $StatustaskHd  = $data_q1['StatustaskHd'];
                            $IdJabatan_Tujuan = $data_q1['IdJabatan_Tujuan'];

                            //echo 'IdJabatan_Tujuan = '.$IdJabatan_Tujuan;

                            if ($IdJabatan_Tujuan == 100 or ($IdJabatan_Tujuan == $MyIdJabatan)) {


                                //Pembuat task
                                $q2 = mysqli_query($koneksi, "SELECT
                                                                        UserName AS NmPengirimTask
                                                                    FROM
                                                                        ms_user
                                                                    WHERE
                                                                        UserId = '" . $InputBy . "'
                                                                    ");
                                $data_q2 = mysqli_fetch_assoc($q2);
                                $NmPengirimTask = $data_q2['NmPengirimTask'];

                                //type transaksi
                                if ($TypeTransaksi == 'SOS' or $TypeTransaksi == 'SP1') {
                                    $TypeTransaksiKata = '<quote class="text-muted">Transaksi Subkon</quote>';

                                    $q5 = mysqli_query($koneksi, "SELECT
                                                                        ms_supplier.NmSupplier AS NmVendorss,
                                                                        tr_spk_subkon_hd.IdSupplier AS IdVendorss
                                                                        FROM
                                                                            tr_spk_subkon_hd,
                                                                            ms_supplier
                                                                        WHERE
                                                                            tr_spk_subkon_hd.IdSpkSubkonHd = '" . $NoTransaksi . "' AND
                                                                            tr_spk_subkon_hd.IdProject = '" . $IdProjectPengirim . "' AND
                                                                            ms_supplier.IdSupplier = tr_spk_subkon_hd.IdSupplier
                                                                    ");
                                } else if ($TypeTransaksi == 'MPO') {
                                    $TypeTransaksiKata = '<quote class="text-muted">Transaksi Materials</quote>';

                                    //Vendor
                                    $q5 = mysqli_query($koneksi, "SELECT
                                                                        ms_supplier.NmSupplier AS NmVendorss,
                                                                        tr_po_hd.IdSupplier AS IdVendorss
                                                                    FROM
                                                                        tr_po_hd,
                                                                        ms_supplier
                                                                    WHERE
                                                                        tr_po_hd.IdPoHd = '" . $NoTransaksi . "' AND
                                                                        tr_po_hd.IdProject = '" . $IdProjectPengirim . "' AND
                                                                        ms_supplier.IdSupplier = tr_po_hd.IdSupplier
                                                                    ");
                                } else if ($TypeTransaksi == 'DPO') {
                                    $TypeTransaksiKata = '<quote class="text-muted">Transaksi Materials Langsung</quote>';
                                } else if ($TypeTransaksi == 'SPU' or $TypeTransaksi == 'SOU' or $TypeTransaksi == 'MSU') {
                                    $TypeTransaksiKata = '<quote class="text-muted">Transaksi Mandor borong</quote>';


                                    //Vendor
                                    $q5 = mysqli_query($koneksi, "SELECT
                                                                        ms_mandor.NmMandor AS NmVendorss,
                                                                        tr_spk_upah_hd.IdMandor AS IdVendorss
                                                                    FROM
                                                                        tr_spk_upah_hd,
                                                                        ms_mandor
                                                                    WHERE
                                                                        tr_spk_upah_hd.IdSpkUpahHd = '" . $NoTransaksi . "' AND
                                                                        tr_spk_upah_hd.IdProject = '" . $IdProjectPengirim . "' AND
                                                                        ms_mandor.IdMandor = tr_spk_upah_hd.IdMandor
                                                                    ");
                                } else if ($TypeTransaksi == 'SSA') {
                                    $TypeTransaksiKata = '<quote class="text-muted">Transaksi Sewa Alat</quote>';

                                    //Vendor
                                    $q5 = mysqli_query($koneksi, "SELECT
                                                                        ms_supplier.NmSupplier AS NmVendorss,
                                                                        tr_spk_finalsewaalat_hd.IdSupplier AS IdVendorss
                                                                    FROM
                                                                        tr_spk_finalsewaalat_hd,
                                                                        ms_supplier
                                                                    WHERE
                                                                        tr_spk_finalsewaalat_hd.IdSpkSewaHd = '" . $NoTransaksi . "' AND
                                                                        tr_spk_finalsewaalat_hd.IdProject = '" . $IdProjectPengirim . "' AND
                                                                        ms_supplier.IdSupplier = tr_spk_finalsewaalat_hd.IdSupplier
                                                                    ");
                                } else if ($TypeTransaksi == 'PPO') {
                                    $TypeTransaksiKata = '<quote class="text-muted">Transaksi Preliminaries</quote>';
                                } else if ($TypeTransaksi == 'SBA') {
                                    $TypeTransaksiKata = '<quote class="text-muted">Transaksi Pembelian Asset</quote>';
                                    $q5 = mysqli_query($koneksi, "SELECT
                                                                        ms_supplier.NmSupplier AS NmVendorss,
                                                                        tr_spk_alatbeli_hd.IdSupplier AS IdVendorss
                                                                    FROM
                                                                        tr_spk_alatbeli_hd,
                                                                        ms_supplier
                                                                    WHERE
                                                                        tr_spk_alatbeli_hd.IdSpkAlatbeliHd  = '" . $NoTransaksi . "' AND
                                                                        tr_spk_alatbeli_hd.IdProject = '" . $IdProjectPengirim . "' AND
                                                                        ms_supplier.IdSupplier = tr_spk_alatbeli_hd.IdSupplier
                                                                    ");
                                } else if ($TypeTransaksi == 'SPS') {
                                    $TypeTransaksiKata = '<quote class="text-muted">Transaksi Subkon</quote>';
                                    //DRAFT SUBKJON
                                    $q5 = mysqli_query($koneksi, "SELECT
                                                                        ms_supplier.NmSupplier AS NmVendorss,
                                                                        tr_subkon_komp_hd.IdSupplier AS IdVendorss
                                                                    FROM
                                                                        tr_subkon_komp_hd,
                                                                        ms_supplier
                                                                    WHERE
                                                                        tr_subkon_komp_hd.IdSpkSubkonHd = '" . $NoTransaksi . "' AND
                                                                        ms_supplier.IdSupplier = tr_subkon_komp_hd.IdSupplier AND
                                                                        tr_subkon_komp_hd.StatusSubkonKompHd = 'b'
                                                                    ");
                                } else if ($TypeTransaksi == 'SMA') {
                                    $TypeTransaksiKata = '<quote class="text-muted">Service&Maintainance Alat</quote>';

                                    //Vendor
                                    $q5 = mysqli_query($koneksi, "SELECT
                                                                        ms_supplier.NmSupplier AS NmVendorss,
                                                                        tr_spk_maintainalat_hd.IdSupplier AS IdVendorss
                                                                    FROM
                                                                        tr_spk_maintainalat_hd,
                                                                        ms_supplier
                                                                    WHERE
                                                                        tr_spk_maintainalat_hd.IdSpkMainAlatHd = '" . $NoTransaksi . "' AND
                                                                        tr_spk_maintainalat_hd.IdProject = '" . $IdProjectPengirim . "' AND
                                                                        ms_supplier.IdSupplier = tr_spk_maintainalat_hd.IdSupplier
                                                                    ");
                                } else if ($TypeTransaksi == 'ASD') {
                                    $TypeTransaksiKata = '<quote class="text-muted">Asset Disposal</quote>';

                                    $q5 = mysqli_query($koneksi, "SELECT
                                                                        ms_asset_coa.IdSupplier AS IdVendorss,
                                                                        ms_supplier.NmSupplier AS NmVendorss
                                                                    FROM
                                                                        ms_asset_coa
                                                                        JOIN ms_supplier ON ms_asset_coa.IdSupplier = ms_supplier.IdSupplier
                                                                    WHERE
                                                                        Tipe = 'AssetDisposal' AND
                                                                        StatusAssetCoa = 'y'
                                                                ");
                                }

                                //status
                                if ($StatustaskHd == 'a') {
                                    $StatusKata = '<quote class="text-info">New</quote>';
                                } else if ($StatustaskHd == 'b') {
                                    $StatusKata = '<quote class="text-warning">On Process</quote>';
                                }

                                //vendor
                                if ($TypeTransaksi == 'PPO' or $TypeTransaksi == 'DPO') {
                                    $NmVendorss = 00;
                                    $IdVendorss = 'Internal Process';
                                } else {
                                    $data_q5 = mysqli_fetch_assoc($q5);
                                    $NmVendorss = $data_q5['NmVendorss'];
                                    $IdVendorss = $data_q5['IdVendorss'];
                                }

                        ?>
                                <tr>
                                    <td class="align-middle"><?php echo $IdTaskHd; ?></td>
                                    <td>
                                        <quote class="text-muted"><?php echo $NmDivPengirim; ?></quote><br>
                                        <?php echo $NmPengirimTask . ' - ' . DatetimeFunc($InputDate); ?>
                                    </td>
                                    <td class="align-middle">
                                        <quote class="text-muted"><?php echo '#' . $IdProjectPengirim . '-' . $NmProjectPengirim; ?></quote><br>
                                        <?php echo $KetTaskHd; ?>
                                    </td>
                                    <td>
                                        <quote class="text-muted"><?php echo '# ' . $IdVendorss; ?></quote><br>
                                        <?php echo $NmVendorss; ?>
                                    </td>
                                    <td class="align-middle">
                                        <?php echo $StatusKata; ?>
                                    </td>
                                    <td>
                                        <?php echo $TypeTransaksiKata; ?><br>
                                        <?php echo $NoTransaksi; ?>
                                    </td>
                                    <td class="text-right align-middle">
                                        <?php
                                        //Mandor 4000
                                        if ($TypeTransaksi == 'SPU') { //mandor borong --> ke draft
                                        ?>
                                            <a href="media?page=c252&<?php echo ('detail_1=' . $IdProjectPengirim . '&detail_2=' . $NoTransaksi . '&detail_3=1&detail_4=Tax&detail_5=' . $IdTaskHd); ?>" class="btn btn-outline-danger btn-xs"><i class="fa-solid fa-paper-plane"></i></a>
                                        <?php
                                        } else if ($TypeTransaksi == 'SOU') { //opname mandor borong
                                        ?>
                                            <a href="media?page=c257&<?php echo ('detail_1=' . $IdProjectPengirim . '&detail_2=' . $NoTransaksi . '&detail_3=4&detail_5=' . $IdTaskHd); ?>" class="btn btn-outline-danger btn-xs"><i class="fa-solid fa-paper-plane"></i></a>
                                        <?php
                                        } else if ($TypeTransaksi == 'MSU') { //opname mandor borong --> ke monitoring
                                        ?>
                                            <a href="media?page=c268&<?php echo ('detail_1=' . $IdProjectPengirim . '&detail_2=' . $NoTransaksi . '&detail_3=Finance&detail_4=' . $IdTaskHd); ?>" class="btn btn-outline-danger btn-xs"><i class="fa-solid fa-paper-plane"></i></a>
                                        <?php
                                        }

                                        //Subkon 3000
                                        if ($TypeTransaksi == 'SPS') {
                                            //draft
                                        ?>
                                            <a href="media?page=s201&<?php echo ('detail_1=' . $IdProjectPengirim . '&detail_2=' . $NoTransaksi . '&detail_5=' . $IdTaskHd); ?>" class="btn btn-outline-danger btn-xs"><i class="fa-solid fa-paper-plane"></i></a>
                                        <?php
                                        } else if ($TypeTransaksi == 'SOS') {
                                            //Opname
                                        ?>
                                            <a href="media?page=s401&<?php echo ('detail_1=' . $IdProjectPengirim . '&detail_2=' . $NoTransaksi . '&detail_3=2&detail_5=' . $IdTaskHd); ?>" class="btn btn-outline-danger btn-xs"><i class="fa-solid fa-paper-plane"></i></a>
                                        <?php
                                        } else if ($TypeTransaksi == 'SP1') {
                                            //subkon monitoring
                                        ?>
                                            <a href="media?page=s301&<?php echo ('detail_1=' . $IdProjectPengirim . '&detail_2=' . $NoTransaksi . '&detail_3=Finance&detail_4=' . $IdTaskHd . '&detail_5=2'); ?>" class="btn btn-outline-danger btn-xs"><i class="fa-solid fa-paper-plane"></i></a>
                                        <?php
                                        }

                                        //prelim 1000
                                        if ($TypeTransaksi == 'PPO') {
                                        ?>
                                            <a href="media?page=c233&<?php echo ('detail_1=' . $IdProjectPengirim . '&detail_2=' . $NoTransaksi . '&detail_3=Finance&detail_5=' . $IdTaskHd); ?>" class="btn btn-outline-danger btn-xs"><i class="fa-solid fa-paper-plane"></i></a>
                                        <?php
                                        }

                                        //material 2000
                                        if ($TypeTransaksi == 'MPO') {
                                        ?>
                                            <a href="media?page=J201&<?php echo ('detail_1=' . $IdProjectPengirim . '&detail_2=' . $NoTransaksi . '&detail_3=Finance&detail_4=' . $IdTaskHd); ?>" class="btn btn-outline-danger btn-xs"><i class="fa-solid fa-paper-plane"></i></a>
                                        <?php
                                        }

                                        //pembelian langsumng 
                                        if ($TypeTransaksi == 'DPO') {
                                        ?>
                                            <a href="media?page=J001&<?php echo ('detail_1=' . $IdProjectPengirim . '&detail_2=' . $NoTransaksi . '&detail_3=Finance&detail_4=' . $IdTaskHd); ?>" class="btn btn-outline-danger btn-xs"><i class="fa-solid fa-paper-plane"></i></a>
                                        <?php
                                        }

                                        //5000 //sewa alat
                                        if ($TypeTransaksi == 'SSA') {
                                        ?>
                                            <a href="media?page=C287&<?php echo ('detail_2=' . $IdProjectPengirim . '&detail_1=' . $NoTransaksi . '&detail_3=Finance&detail_4=' . $IdTaskHd); ?>" class="btn btn-outline-danger btn-xs"><i class="fa-solid fa-paper-plane"></i></a>
                                        <?php
                                        }

                                        //5000 //beli alat
                                        if ($TypeTransaksi == 'SBA') {
                                        ?>
                                            <a href="media?page=c297&<?php echo ('detail_2=' . $IdProjectPengirim . '&detail_1=' . $NoTransaksi . '&detail_3=Finance&detail_4=' . $IdTaskHd); ?>" class="btn btn-outline-danger btn-xs"><i class="fa-solid fa-paper-plane"></i></a>
                                        <?php
                                        }

                                        //5000 maintain alat
                                        if ($TypeTransaksi == 'SMA') {
                                        ?>
                                            <a href="media?page=c293&<?php echo ('detail_2=' . $IdProjectPengirim . '&detail_1=' . $NoTransaksi . '&detail_3=Finance&detail_4=' . $IdTaskHd); ?>" class="btn btn-outline-danger btn-xs"><i class="fa-solid fa-paper-plane"></i></a>
                                        <?php
                                        }

                                        //asset dispoisal
                                        if ($TypeTransaksi == 'ASD') {
                                        ?>
                                            <a href="media?page=k211&<?php echo ('detail_1=' . $NoTransaksi . '&detail_2=2'); ?>" class="btn btn-outline-danger btn-xs" target="windowtargettask"><i class="fa-solid fa-paper-plane"></i></a>
                                        <?php
                                        }

                                        ?>
                                    </td>
                                </tr>
                        <?php
                            }
                        }

                        ?>

                    </tbody>
                </table>
            </div>
        </div>

    </div>
</div>

<script>
    $(function() {
        $('#TableIdTask').DataTable({
            "paging": true,
            "lengthChange": true,
            "searching": true,
            "ordering": true,
            "info": true,
            "autoWidth": true,
            "responsive": true,
            "order": [
                [4, "asc"],
            ],
        });
    });
</script>