<?php session_start(); ?>
<div id='Detail_History_Div'>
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

    //$StaffAccess = $_SESSION['StaffAccess'];
    //$ManagerAccess = $_SESSION['ManagerAccess'];
    //$DirectorAccess = $_SESSION['DirectorAccess'];

    include('../../../../../../Connection/DbaConnection.php');
    include('../../../../../../Library/inc.session.php');
    include('../../../../../../Function/DateToIndo.php');
    include('../../../../../../Function/TglMysql_Vuk.php');
    include('../../../../../../Function/Enkripsi/function.php');

    date_default_timezone_set('Asia/Jakarta');
    

    $NilaiValidasi10 = trim($_POST['NilaiValidasi']);


    if ($NilaiValidasi10 == 1) {
        $IdBarang  = trim($_POST['IdBarang']);
        $IdPoReqDtView_FormKomparasi = trim($_POST['IdPoReqDtView_FormKomparasi']);

        //mengambil ppn aktive
        $q2 = mysqli_query($koneksi, "SELECT
                                        NilaiTax AS PersenPpn
                                    FROM
                                        ms_tax
                                    WHERE
                                        NmTax = 'PPN' AND
                                        Utama = 'y' AND
                                        StatusTax = 'y'
                                    ");
        $data_q2 = mysqli_fetch_assoc($q2);
        $PersenPpn = $data_q2['PersenPpn'];

        //$JumlahDataHist = mysqli_num_rows($q1);

    ?>
        <table id="" class="table table-sm table-hover" style="width: 100%;">
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Supplier</th>
                    <th class='text-right'>Qty</th>
                    <th class='text-right'><span class="badge badge-danger text-xs">DPP</span></th>
                    <th class='text-right'><span class="badge badge-success text-xs">Incl PPN</span></th>
                    <th class='text-center'>Link</th>
                    <th class='text-center'>Compare</th>
                    <th class='text-center'>Picked</th>
                </tr>
            </thead>
            <tbody>
                <?php
                //cek data history dari tr_po_komparasi
                $q1 = mysqli_query($koneksi, "SELECT
                                                    tr_po_komparasi.TglKomparasi,
                                                    ms_supplier.NmSupplier,
                                                    tr_po_komparasi.HargaSatKomparasi,
                                                    tr_po_komparasi.LinkBarangKomparasi,
                                                    tr_po_komparasi.Dipilih,
                                                    tr_po_komparasi.LastUpdataBy,
                                                    tr_po_komparasi.QtyKomparasi,
                                                    tr_po_komparasi.IdPpn,
                                                    tr_po_komparasi.IdKomparasi
                                                FROM
                                                    tr_po_komparasi,
                                                    ms_supplier
                                                WHERE
                                                    tr_po_komparasi.IdBarang = '" . $IdBarang . "' AND
                                                    tr_po_komparasi.IdSupplier = ms_supplier.IdSupplier AND
                                                    tr_po_komparasi.IdPoReqDt != '" . $IdPoReqDtView_FormKomparasi . "' 
                                            ");

                while ($data_q1 = mysqli_fetch_array($q1)) {
                    $TglKomparasi = $data_q1['TglKomparasi'];
                    $NmSupplier = $data_q1['NmSupplier'];

                    $QtyKomparasi  = $data_q1['QtyKomparasi'];

                    $IdKomparasi = $data_q1['IdKomparasi'];

                    $LinkBarangKomparasi = $data_q1['LinkBarangKomparasi'];
                    if ($LinkBarangKomparasi) {
                        $LinkTamnpil = "<a href='$LinkBarangKomparasi' target='_new'>Klik Disini</a>";
                    } else {
                        $LinkTamnpil = "No Link";
                    }

                    $CompareBy = $data_q1['LastUpdataBy'];

                    $Dipilih = $data_q1['Dipilih'];
                    if ($Dipilih == 'y') {
                        $DipilihTampil = '<i class="fa-solid fa-circle-check text-success"></i>';
                    } else {
                        $DipilihTampil = '<i class="fa-solid fa-circle-xmark text-danger"></i>';
                    }

                    $IdPpn = $data_q1['IdPpn'];

                    $HargaSatKomparasi = $data_q1['HargaSatKomparasi']; //harga default
                    //$NilaiPpn = ($HargaSatKomparasi * $PersenPpn) / 100;


                    if ($IdPpn == 0) {
                        //harga database = harga dpp
                        $NilaiPpn = ($HargaSatKomparasi * $PersenPpn) / 100;
                        $HargaDpp = $HargaSatKomparasi;
                        $HargaPpn = $HargaSatKomparasi + $NilaiPpn;
                    } else {
                        //harga database sudah include ppn
                        $NilaiPpn = $HargaSatKomparasi - ($HargaSatKomparasi / (1 + ($PersenPpn / 100)));
                        $HargaPpn = $HargaSatKomparasi;
                        $HargaDpp = $HargaSatKomparasi - $NilaiPpn;
                    }

                    /*
                    echo 'HargaSatKomparasi = ' . $HargaSatKomparasi . '<br>'; //harga default
                    echo 'PersenPpn = ' . $PersenPpn . '<br>';
                    echo 'NilaiPpn = ' . $NilaiPpn . '<br>';
                    echo 'IdPpn = ' . $IdPpn . '<br>'; //1: diinput inciluit ppn ; 0: exclude ppn
                    echo 'HargaDpp = ' . $HargaDpp . '<br>';
                    echo 'HargaPpn = ' . $HargaPpn . '<br>';
                    echo '<br>';
                    */


                ?>
                    <tr>
                        <td><?php echo datetoindo($TglKomparasi); ?></td>
                        <td><?php echo $NmSupplier; ?></td>
                        <td class='text-right'><?php echo number_format($QtyKomparasi, 0, ',', '.'); ?></td>
                        <td class='text-right'><?php echo number_format($HargaDpp, 0, ',', '.'); ?></td>
                        <td class='text-right'><?php echo number_format($HargaPpn, 0, ',', '.'); ?></td>
                        <td class='text-center'><?php echo $LinkTamnpil; ?></td>
                        <td class='text-center'><?php echo $CompareBy; ?></td>
                        <td class='text-center'><?php echo $DipilihTampil; ?></td>
                    </tr>
                <?php
                }


                //FROM DPO
                $q3 = mysqli_query($koneksi, "SELECT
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

                while ($data_q3 = mysqli_fetch_assoc($q3)) {

                    $Qty_Dpo = $data_q3['Qty_Dpo'];

                    $Tgl_Dpo = $data_q3['Tgl_Dpo'];
                    $Compare_Dpo = $data_q3['Compare_Dpo'];
                    $NmSupplier_Dpo  = $data_q3['NmSupplier_Dpo'];

                    $IdPpnDpo = $data_q3['IdPpnDpo'];
                    $HargaSatuan_Dpo = $data_q3['NilaiDpp_Dpo'];

                    $NilaiPpn_Dpo = ($HargaSatuan_Dpo * $PersenPpn) / 100;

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
                    <tr>
                        <td><?php echo datetoindo($Tgl_Dpo); ?></td>
                        <td><?php echo $NmSupplier_Dpo; ?></td>
                        <td class='text-right'><?php echo number_format($Qty_Dpo, 0, ',', '.'); ?></td>
                        <td class='text-right'><?php echo number_format($HargaDpp_Dpo, 0, ',', '.'); ?></td>
                        <td class='text-right'><?php echo number_format($HargaPpn_Dpo, 0, ',', '.'); ?></td>
                        <td class='text-center'><?php echo 'Direct'; ?></td>
                        <td class='text-center'><?php echo $Compare_Dpo; ?></td>
                        <td class='text-center'><?php echo '<i class="fa-solid fa-circle-check text-success"></i>'; ?></td>
                    </tr>

                <?php
                }


                ?>


            </tbody>
        </table>
    <?php
    }

    ?>

</div>

<!-- table properties 
<script>
    $(function() {
        $('#example5').DataTable({
            "paging": false,
            "lengthChange": true,
            "searching": true,
            "ordering": true,
            "info": false,
            "autoWidth": true,
            "responsive": true,
            "language": {
                "decimal": ",",
                "thousands": "."
            },
        });
    });
</script>
-->