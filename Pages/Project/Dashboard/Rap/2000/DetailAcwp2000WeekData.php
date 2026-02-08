<table class="table table-sm table-hover" id="TableId2000week">
    <thead>
        <tr>
            <th>Week</th>
            <th>Periode</th>
            <th class="text-right">Actual Cost</th>
            <th class="text-right">Cumulative</th>
        </tr>
    </thead>
    <tbody>
        <?php
        //=========> week MPO
        $w1 = mysqli_query($koneksi, "SELECT
                                            tr_ncb_payment.TglBayar AS TglBayarAwal_MPOweek
                                        FROM
                                            tr_po_dt
                                            JOIN tr_po_hd ON tr_po_dt.IdPoHd = tr_po_hd.IdPoHd
                                            JOIN ms_inventory_barang ON tr_po_dt.IdBarang = ms_inventory_barang.IdBarang
                                            JOIN tr_material_payment ON tr_po_hd.IdPoHd = tr_material_payment.IdPoHd
                                            JOIN tr_ncb_payment ON tr_material_payment.NoReffBayar = tr_ncb_payment.IdNcbHd COLLATE utf8mb4_general_ci
                                        WHERE
                                            tr_po_hd.IdProject = '$IdProjectIndex' AND
                                            tr_ncb_payment.StatusNcbPayment = 'b'
                                        ORDER BY 
                                            tr_ncb_payment.TglBayar
                                    ");

        $data_w1 = mysqli_fetch_assoc($w1);
        $TglBayarAwal_MPOweek_Cek = $data_w1['TglBayarAwal_MPOweek'];
        if ($TglBayarAwal_MPOweek_Cek != '') {
            $TglBayarAwal_MPOweek = $TglBayarAwal_MPOweek_Cek;
        } else {
            $TglBayarAwal_MPOweek = true;
        }

        //=========> week DPO
        $w2 = mysqli_query($koneksi, "SELECT
                                            tr_ncb_payment.TglBayar AS TglBayarAwal_DPOweek
                                        FROM
                                            tr_dpo_3
                                            JOIN ms_inventory_barang ON tr_dpo_3.IdBarang = ms_inventory_barang.IdBarang
                                            JOIN tr_dpo_2 ON tr_dpo_3.IdDpo2 = tr_dpo_2.IdDpo2
                                            JOIN tr_dpo_1 ON tr_dpo_2.IdDpo1 = tr_dpo_1.IdDpo1
                                            JOIN tr_dpo_reim_hd ON tr_dpo_1.IdDpoReimHd = tr_dpo_reim_hd.IdDpoReimHd
                                            JOIN tr_ncb_payment ON tr_dpo_reim_hd.NoReffBayar = tr_ncb_payment.IdNcbHd COLLATE utf8mb4_general_ci
                                        WHERE
                                            tr_dpo_3.IdProject = '$IdProjectIndex' AND
                                            tr_dpo_1.StatusDpo1 = 'h' AND
                                            tr_ncb_payment.StatusNcbPayment = 'b' AND
                                            tr_dpo_3.KdMsCoaProjectHd = '2'
                                        ORDER BY 
                                            tr_ncb_payment.TglBayar
                                    ");
        $data_w2 = mysqli_fetch_assoc($w2);
        $TglBayarAwal_DPOweek_Cek = $data_w2['TglBayarAwal_DPOweek'];
        if ($TglBayarAwal_DPOweek_Cek != '') {
            $TglBayarAwal_DPOweek = $TglBayarAwal_DPOweek_Cek;
        } else {
            $TglBayarAwal_DPOweek = true;
        }


        //=========> week MVB
        $w3 = mysqli_query($koneksi, "SELECT 
                                            tr_ncb_payment.TglBayar AS TglBayarAwal_MVB2000week
                                        FROM tr_manualbill
                                            JOIN tr_manualbill_dt ON tr_manualbill.IdMvb = tr_manualbill_dt.IdMvb
                                            JOIN ms_coa_project_dt ON tr_manualbill_dt.KdMsCoaProjectDt = ms_coa_project_dt.KdMsCoaProjectDt
                                            JOIN tr_ncb_payment ON tr_ncb_payment.IdNcbHd COLLATE utf8mb4_general_ci = tr_manualbill.NoReffBayar
                                        WHERE 
                                            tr_manualbill.IdProject = '$IdProjectIndex' 
                                            AND ms_coa_project_dt.KdMsCoaProjectHd = '2' 
                                            AND tr_ncb_payment.StatusNcbPayment = 'b'
                                        ORDER BY 
                                            tr_ncb_payment.TglBayar
                                    ");
        $ada_w3 = mysqli_num_rows($w3);
        if ($ada_w3 == 0) {
            $TglBayarAwal_MVB2000week = true;
        } else {
            $data_w3 = mysqli_fetch_assoc($w3);
            $TglBayarAwal_MVB2000week = $data_w3['TglBayarAwal_MVB2000week'];
        }

        $TglAwalWeek2000 = min($TglBayarAwal_MPOweek, $TglBayarAwal_DPOweek, $TglBayarAwal_MVB2000week); //format yyyy-mm-dd //tgl awal seleuruh transaksi bayar
        $start_date2000 = strtotime($TglAwalWeek2000); // Tanggal mulai (17 September 2024) //bentuk format angka
        $first_sunday2000 = strtotime("next Sunday", $start_date2000); // Hari Minggu pertama setelah 17 September 2024 //berbentuk akngka
        $first_sunday_format2000 =  date("Y-m-d", $first_sunday2000); //hari sabtu pertama format yyyy-mm-dd

        $end_date2000 = time(); // Hari ini (tanggal saat script dijalankan) format angka
        $TglSekarang2000 = date("Y-m-d", $end_date2000); //Hari ini format yyyy-mm-dd

        //=======> JIKA TANGGAL AWAL RECORD TIDAK HARI MINGGU
        if ($start_date2000 != $first_sunday2000) {
            //MPO
            $w4 = mysqli_query($koneksi, "SELECT 
                                            SUM(tr_material_payment.TotalDpp) AS TotalWeekPeriodBefore_MPO
                                        FROM
                                            tr_ncb_payment
                                            JOIN tr_material_payment 
                                                ON tr_ncb_payment.IdNcbHd COLLATE utf8mb4_general_ci = tr_material_payment.NoReffBayar
                                            JOIN tr_po_dt 
                                                ON tr_material_payment.IdPoHd = tr_po_dt.IdPoHd 
                                            JOIN tr_po_hd 
                                                ON tr_po_dt.IdPoHd = tr_po_hd.IdPoHd
                                        WHERE
                                            tr_ncb_payment.StatusNcbPayment = 'b' 
                                            AND tr_po_hd.IdProject = '$IdProjectIndex' 
                                            AND tr_material_payment.StatusMaterialPay = 'd'
                                            AND tr_ncb_payment.TglBayar < '$first_sunday_format2000'
                                        ");

            $data_w4 = mysqli_fetch_assoc($w4);
            $TotalWeekPeriodBefore_MPO = $data_w4['TotalWeekPeriodBefore_MPO'];

            //DPO
            $w5 = mysqli_query($koneksi, "SELECT
                                        SUM(tr_dpo_reim_hd.TotalReim) AS TotalWeekPeriodBefore_DPO
                                    FROM
                                        tr_dpo_reim_hd 
                                        JOIN tr_ncb_payment ON tr_dpo_reim_hd.NoReffBayar = tr_ncb_payment.IdNcbHd COLLATE utf8mb4_general_ci
                                    WHERE
                                        tr_dpo_reim_hd.IdProject = '$IdProjectIndex' AND
                                        tr_ncb_payment.StatusNcbPayment = 'b' AND
                                        tr_dpo_reim_hd.StatusDpoReimHd = 'e' AND
                                        tr_ncb_payment.TglBayar < '$first_sunday_format2000'
                                ");
            $data_w5 = mysqli_fetch_assoc($w5);
            $TotalWeekPeriodBefore_DPO = $data_w5['TotalWeekPeriodBefore_DPO'];

            //MVB
            $w6 = mysqli_query($koneksi, "SELECT 
                                                SUM(tr_manualbill_dt.NilaiDpp) AS TotalWeekPeriodBefore_2000Mvb
                                            FROM tr_manualbill
                                                JOIN tr_manualbill_dt ON tr_manualbill.IdMvb = tr_manualbill_dt.IdMvb
                                                JOIN ms_coa_project_dt ON tr_manualbill_dt.KdMsCoaProjectDt = ms_coa_project_dt.KdMsCoaProjectDt
                                                JOIN tr_ncb_payment ON tr_ncb_payment.IdNcbHd COLLATE utf8mb4_general_ci = tr_manualbill.NoReffBayar
                                            WHERE 
                                                tr_manualbill.IdProject = '$IdProjectIndex' 
                                                AND ms_coa_project_dt.KdMsCoaProjectHd = '2' 
                                                AND tr_ncb_payment.StatusNcbPayment = 'b'
                                                AND tr_ncb_payment.TglBayar < '$first_sunday_format2000'
                                        ");

            $data_w6 = mysqli_fetch_assoc($w6);
            $TotalWeekPeriodBefore_2000Mvb = $data_w6['TotalWeekPeriodBefore_2000Mvb'];


            //COST
            $w7 = mysqli_query($koneksi, "SELECT
                                                SUM(tr_po_cost_dt.JumlahKotor) AS TotalWeekPeriodBefore_2000Cost
                                            FROM
                                                tr_po_cost_dt
                                                JOIN tr_po_hd ON tr_po_cost_dt.IdPoHd = tr_po_hd.IdPoHd
                                                JOIN tr_material_payment ON tr_po_hd.IdPoHd = tr_material_payment.IdPoHd
                                                JOIN tr_ncb_payment ON tr_material_payment.NoReffBayar = tr_ncb_payment.IdNcbHd COLLATE utf8mb4_general_ci
                                            WHERE
                                                tr_po_hd.IdProject = '$IdProjectIndex' AND
                                                tr_ncb_payment.StatusNcbPayment = 'b' AND
                                                tr_ncb_payment.TglBayar < '$first_sunday_format2000'
                                        ");
            $data_w7 = mysqli_fetch_assoc($w7);
            $TotalWeekPeriodBefore_2000Cost = $data_w7['TotalWeekPeriodBefore_2000Cost'];



            //$TotalWeekPeriodBefore_2000ALL = $TotalWeekPeriodBefore_MPO + $TotalWeekPeriodBefore_DPO + $TotalWeekPeriodBefore_2000Mvb + $TotalWeekPeriodBefore_2000Cost;
            $TotalWeekPeriodBefore_2000ALL = $TotalWeekPeriodBefore_MPO + $TotalWeekPeriodBefore_DPO + $TotalWeekPeriodBefore_2000Mvb + $TotalWeekPeriodBefore_2000Cost;

            echo '<tr>';
            echo ' <td>0</td>';
            echo '<td>Before ' . DateTigaDigit($first_sunday_format2000) . '</td>';
            echo '<td class="text-right">' . number_format($TotalWeekPeriodBefore_2000ALL) . '</td>';
            echo '<td class="text-right">' . number_format($TotalWeekPeriodBefore_2000ALL) . '</td>';
            echo '</tr>';
        }


        //=======> PERIODE
        $UrutanWeek2000 = 1;
        $SubKumulatif2000 = $TotalWeekPeriodBefore_2000ALL;

        while ($first_sunday2000 <= $end_date2000) {
            $WeekStart2000 = date("Y-m-d", $first_sunday2000);
            $WeekEnd2000 = date("Y-m-d", strtotime("+6 days", $first_sunday2000)); // Tambah 6 hari


            //MPO
            $w8 = mysqli_query($koneksi, "SELECT 
                                                SUM(tr_material_payment.TotalDpp) AS TotalWeekPeriod_MPO
                                            FROM
                                                tr_ncb_payment
                                                JOIN tr_material_payment 
                                                    ON tr_ncb_payment.IdNcbHd COLLATE utf8mb4_general_ci = tr_material_payment.NoReffBayar
                                                JOIN tr_po_dt 
                                                    ON tr_material_payment.IdPoHd = tr_po_dt.IdPoHd 
                                                JOIN tr_po_hd 
                                                    ON tr_po_dt.IdPoHd = tr_po_hd.IdPoHd
                                            WHERE
                                                tr_ncb_payment.StatusNcbPayment = 'b' 
                                                AND tr_po_hd.IdProject = '$IdProjectIndex' 
                                                AND tr_material_payment.StatusMaterialPay = 'd'
                                                AND tr_ncb_payment.TglBayar BETWEEN '$WeekStart2000' AND '$WeekEnd2000'
                                        ");

            $data_w8 = mysqli_fetch_assoc($w8);
            $TotalWeekPeriod_MPO = $data_w8['TotalWeekPeriod_MPO'];

            //DPO
            $w9 = mysqli_query($koneksi, "SELECT
                                        SUM(tr_dpo_reim_hd.TotalReim) AS TotalWeekPeriod_DPO
                                    FROM
                                        tr_dpo_reim_hd 
                                        JOIN tr_ncb_payment ON tr_dpo_reim_hd.NoReffBayar = tr_ncb_payment.IdNcbHd COLLATE utf8mb4_general_ci
                                    WHERE
                                        tr_dpo_reim_hd.IdProject = '$IdProjectIndex' AND
                                        tr_ncb_payment.StatusNcbPayment = 'b' AND
                                        tr_dpo_reim_hd.StatusDpoReimHd = 'e' AND
                                        tr_ncb_payment.TglBayar BETWEEN '$WeekStart2000' AND '$WeekEnd2000'
                                ");

            $data_w9 = mysqli_fetch_assoc($w9);
            $TotalWeekPeriod_DPO = $data_w9['TotalWeekPeriod_DPO'];


            //MVB
            $w10 = mysqli_query($koneksi, "SELECT 
                                                SUM(tr_manualbill_dt.NilaiDpp) AS TotalWeekPeriod_2000Mvb
                                            FROM tr_manualbill
                                                JOIN tr_manualbill_dt ON tr_manualbill.IdMvb = tr_manualbill_dt.IdMvb
                                                JOIN ms_coa_project_dt ON tr_manualbill_dt.KdMsCoaProjectDt = ms_coa_project_dt.KdMsCoaProjectDt
                                                JOIN tr_ncb_payment ON tr_ncb_payment.IdNcbHd COLLATE utf8mb4_general_ci = tr_manualbill.NoReffBayar
                                            WHERE 
                                                tr_manualbill.IdProject = '$IdProjectIndex' 
                                                AND ms_coa_project_dt.KdMsCoaProjectHd = '2' 
                                                AND tr_ncb_payment.StatusNcbPayment = 'b'
                                                AND tr_ncb_payment.TglBayar BETWEEN '$WeekStart2000' AND '$WeekEnd2000'
                                        ");
            $data_w10 = mysqli_fetch_assoc($w10);
            $TotalWeekPeriod_2000Mvb = $data_w10['TotalWeekPeriod_2000Mvb'];

            //COST
            $w11 = mysqli_query($koneksi, "SELECT
                                                SUM(tr_po_cost_dt.JumlahKotor) AS TotalWeekPeriod_2000Cost
                                            FROM
                                                tr_po_cost_dt
                                                JOIN tr_po_hd ON tr_po_cost_dt.IdPoHd = tr_po_hd.IdPoHd
                                                JOIN tr_material_payment ON tr_po_hd.IdPoHd = tr_material_payment.IdPoHd
                                                JOIN tr_ncb_payment ON tr_material_payment.NoReffBayar = tr_ncb_payment.IdNcbHd COLLATE utf8mb4_general_ci
                                            WHERE
                                                tr_po_hd.IdProject = '$IdProjectIndex' AND
                                                tr_ncb_payment.StatusNcbPayment = 'b' AND
                                                tr_ncb_payment.TglBayar BETWEEN '$WeekStart2000' AND '$WeekEnd2000'
                                        ");
            $data_w11 = mysqli_fetch_assoc($w11);
            $TotalWeekPeriod_2000Cost = $data_w11['TotalWeekPeriod_2000Cost'];

            $TotalWeekPeriod_ALL =  $TotalWeekPeriod_MPO + $TotalWeekPeriod_DPO + $TotalWeekPeriod_2000Mvb + $TotalWeekPeriod_2000Cost;
            $SubKumulatif2000 = $SubKumulatif2000 + $TotalWeekPeriod_ALL;


            echo '<tr>';
            echo '<td>' . $UrutanWeek2000 . '</td>';
            echo '<td>' . DateTigaDigit($WeekStart2000) . ' - ' . DateTigaDigit($WeekEnd2000) . '</td>';
            echo '<td class="text-right">' . number_format($TotalWeekPeriod_ALL) . '</td>';
            echo '<td class="text-right">' . number_format($SubKumulatif2000) . '</td>';
            echo '</tr>';


            $first_sunday2000 = strtotime("+1 week", $first_sunday2000); // Tambah 1 minggu
            $UrutanWeek2000++;
        }

        ?>
    </tbody>
</table>