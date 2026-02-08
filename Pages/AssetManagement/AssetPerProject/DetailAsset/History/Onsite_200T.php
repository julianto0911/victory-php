<table class="table table-sm table-hover" style="width: 100%;">
    <thead>
        <tr>
            <th>Code</th>
            <th>Items</th>
            <th>Shipper</th>
            <th>Consignee</th>
            <th class="text-right">Qty</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $q300 = mysqli_query($koneksi, "SELECT
                                            tr_mac_dt.IdBarang,
                                            tr_mac_hd.IdProjectAsal AS IdProjectPenerima,
                                            tr_mac_hd.IdProjectTujuan AS IdProjectPengirim,
                                            tr_Project.NmProject AS NmProjectPenerima,
                                            ms_inventory_barang.NmBarang,
                                            ms_inventory_merek.NmMsMerek,
                                            tr_mac_dt.Qty
                                        FROM
                                            tr_mac_dt
                                            JOIN tr_mac_hd ON tr_mac_dt.IdMacHd = tr_mac_hd.IdMacHd
                                            JOIN tr_Project ON tr_mac_hd.IdProjectAsal = tr_Project.IdProject
                                            JOIN ms_inventory_barang ON tr_mac_dt.IdBarang = ms_inventory_barang.IdBarang
                                            JOIN ms_inventory_merek ON ms_inventory_barang.IdMsMerek = ms_inventory_merek.IdMsMerek
                                        WHERE
                                            tr_mac_dt.KetMacDt like '$DescHistory%' AND
                                            tr_mac_dt.StatusMacDt = 'b'
                                    ");

        while ($data_q300 = mysqli_fetch_assoc($q300)) {
            $IdBarang = $data_q300['IdBarang'];
            $IdProjectPenerima = $data_q300['IdProjectPenerima'];
            $NmProjectPenerima = $data_q300['NmProjectPenerima'];

            $NmBarang = $data_q300['NmBarang'];
            $NmMsMerek = $data_q300['NmMsMerek'];

            $Qty = $data_q300['Qty'];

            $IdProjectPengirim = $data_q300['IdProjectPengirim'];

            //proyek tujuan
            $q301 = mysqli_query($koneksi, "SELECT
                                                tr_project.NmProject AS NmProjectPengirim
                                            FROM
                                                tr_project
                                            WHERE
                                                tr_project.IdProject = '$IdProjectPengirim'
                                            ");
            $data_q301 = mysqli_fetch_assoc($q301);
            $NmProjectPengirim = $data_q301['NmProjectPengirim'];

            echo '
                    <tr>
                        <td>' . $IdBarang . '</td>
                        <td>' . $NmMsMerek . '<br>' . $NmBarang . '</td>
                        <td>#' . $IdProjectPenerima . '<br>' . $NmProjectPenerima . '</td>
                        <td>#' . $IdProjectPengirim . '<br>' . $NmProjectPengirim . '</td>
                        <td class="text-right">' . number_format($Qty, 2) . '</td>
                    </tr>
                ';
        }





        ?>


    </tbody>
</table>