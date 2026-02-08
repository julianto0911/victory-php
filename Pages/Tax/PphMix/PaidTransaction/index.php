<div class="row">
    <div class="col-sm">
        <?php
        session_start();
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

        include('../../../../Connection/DbaConnection.php');
        include('../../../../Library/inc.session.php');
        include('../../../../Function/DateToIndo.php');
        include('../../../../Function/Enkripsi/function.php');
        include('../../../../Function/DateTigaDigit.php');

        date_default_timezone_set('Asia/Jakarta');
        

        if (!in_array('120_y', $ValidasiAccess)) {
            echo '<i class="fa-solid fa-eye-low-vision"></i> You dont have permission to access this menu';
        } else {
        ?>
            <div class="table-responsive">
                <table class="table table-sm table-hover" style="width: 100%;" id="TablePaid">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>References</th>
                            <th>Vendor</th>
                            <th>Npwp/Nik</th>
                            <th>Commercial Inv</th>
                            <th>Paid Date</th>
                            <th>Project</th>
                            <th>Tax Desc</th>
                            <th class="text-right">DPP</th>
                            <th class="text-right">PPh</th>
                            <th class="text-right">%</th>
                            <th class="text-right"></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $q = mysqli_query($koneksi, "SELECT
                                                        tax.IdTaxHd,
                                                        tax.NoFaktur,
                                                        tax.TglFaktur,
                                                        tax.IdTax,
                                                        tax.NoReferensi,
                                                        tax.NoDoc,
                                                        tax.Amount,
                                                        tax.KeluarMasuk,
                                                        tax.Dpp,
                                                        tax.TaxAllocate,
                                                        tax.StatusTaxHd,
                                                        tax.TglFaktur AS TglBayar,
                                                        taxref.KetTax,
                                                        inv.StatusFinInvTag,
                                                        inv.IdFinInvTag,
                                                        CASE 
                                                            WHEN SUBSTRING(tax.NoReferensi, 5, 3) = 'SPU' THEN mandor.IdMandor
                                                            ELSE supplier.IdSupplier
                                                        END AS IdSupplier_General,

                                                        CASE 
                                                            WHEN SUBSTRING(tax.NoReferensi, 5, 3) = 'SPU' THEN mandor.NmMandor
                                                            ELSE supplier.NmSupplier
                                                        END AS NmSupplier_General,

                                                        CASE 
                                                            WHEN SUBSTRING(tax.NoReferensi, 5, 3) = 'SPU' THEN mandor.NoIdPengenal
                                                            ELSE supplier.Npwp
                                                        END AS Npwp_General,

                                                        project.IdProject AS IdProject_General,
                                                        project.NmProject AS NmProject_General

                                                    FROM tr_tax_hd tax
                                                    JOIN ms_tax taxref ON tax.IdTax = taxref.IdTax AND taxref.NmTax = 'PPH' AND taxref.IdTax != '101'
                                                    JOIN tr_finance_invtagihan inv ON inv.InvNo = tax.NoDoc AND inv.StatusFinInvTag IN ('c','y') AND inv.IdTransaksi = tax.NoReferensi

                                                    LEFT JOIN tr_po_hd po ON po.IdPoHd = tax.NoReferensi
                                                    LEFT JOIN tr_manualbill mvb ON mvb.IdMvb = tax.NoReferensi
                                                    LEFT JOIN tr_spk_subkon_hd sps ON sps.IdSpkSubkonHd = tax.NoReferensi
                                                    LEFT JOIN tr_spk_upah_hd spu ON spu.IdSpkUpahHd = tax.NoReferensi
                                                    LEFT JOIN tr_spk_alatbeli_hd sba ON sba.IdSpkAlatbeliHd = tax.NoReferensi
                                                    LEFT JOIN tr_spk_finalsewaalat_hd ssa ON ssa.IdSpkSewaHd = tax.NoReferensi
                                                    LEFT JOIN tr_spk_maintainalat_hd sma ON sma.IdSpkMainAlatHd = tax.NoReferensi

                                                    LEFT JOIN ms_supplier supplier ON supplier.IdSupplier IN (
                                                        po.IdSupplier, mvb.IdSupplier, sps.IdSupplier, sba.IdSupplier, ssa.IdSupplier, sma.IdSupplier
                                                    )
                                                    LEFT JOIN ms_mandor mandor ON mandor.IdMandor = spu.IdMandor

                                                    LEFT JOIN tr_project project ON project.IdProject IN (
                                                        po.IdProject, mvb.IdProject, sps.IdProject, spu.IdProject, sba.IdProject, ssa.IdProject, sma.IdProject
                                                    )

                                                    WHERE tax.TglFaktur >= '2025-01-01' AND tax.StatusTaxHd = 'a'
                                                    GROUP BY tax.IdTaxHd
                                                ");


                        while ($row = mysqli_fetch_assoc($q)) {
                            $IdTaxHd = $row['IdTaxHd'];
                            $NoFaktur = $row['NoFaktur'];
                            $TglFaktur = $row['TglFaktur'];
                            $IdTax = $row['IdTax'];
                            $NoReferensi = $row['NoReferensi'];
                            $ComInv = $row['NoDoc'];
                            $NilaiPpn = $row['Amount'];
                            $KeluarMasuk = $row['KeluarMasuk'];
                            $Dpp = $row['Dpp'];
                            $TaxAllocate = $row['TaxAllocate'];
                            $KetTax = $row['KetTax'];
                            $TglBayar = $row['TglBayar'];
                            $StatusTaxHd = $row['StatusTaxHd'];
                            $StatusFinInvTag = $row['StatusFinInvTag'];

                            $IdSupplier_General = $row['IdSupplier_General'];
                            $NmSupplier_General = $row['NmSupplier_General'];
                            $Npwp_General = $row['Npwp_General'];
                            $IdProject_General = $row['IdProject_General'];
                            $NmProject_General = $row['NmProject_General'];

                            $PersenPpn = ($Dpp > 0) ? ($NilaiPpn / $Dpp) * 100 : 0;

                            $KeluarMasukKata = ($KeluarMasuk == 'i') ? '<i class="fa-solid fa-bookmark text-success"></i>' : '<i class="fa-solid fa-bookmark text-danger"></i>';
                            $StatusTaxKata = ($StatusTaxHd == 'a') ? '<i class="fa-solid fa-lock-open text-success"></i> Open' : '<i class="fa-solid fa-lock text-warning"></i> Allocated';

                            $TypeNoRef = substr($NoReferensi, 4, 3);

                            //cek yang sudah bayar
                            $IdFinInvTag = $row['IdFinInvTag'];

                            if ($StatusFinInvTag == 'c') {
                                $q100 = mysqli_query($koneksi, "SELECT
                                                                    tr_ncb_dt.IdNcbDt
                                                                FROM
                                                                    tr_ncb_dt
                                                                    JOIN tr_ncb_payment ON tr_ncb_dt.IdNcbHd = tr_ncb_payment.IdNcbHd
                                                                WHERE
                                                                    tr_ncb_dt.NoDetailTrans = '$IdFinInvTag' AND
                                                                    tr_ncb_payment.StatusNcbPayment = 'b'
                                                            ");
                                $ada_q100 = mysqli_num_rows($q100);

                                if ($ada_q100 >= 1) {
                                    $CekPembayaran = true;
                                } else {
                                    $CekPembayaran = false;
                                }
                            } else {
                                $CekPembayaran = true;
                            }

                            if ($CekPembayaran && $NmSupplier_General) {

                        ?>
                                <tr>
                                    <td><?php echo $IdTaxHd; ?></td>
                                    <td><?php echo $NoReferensi; ?></td>
                                    <td><?php echo $IdSupplier_General . ' - ' . $NmSupplier_General; ?></td>
                                    <td><?php echo $Npwp_General; ?></td>
                                    <td><?php echo $ComInv; ?></td>
                                    <td><?php echo datetoindo($TglFaktur); ?></td>
                                    <td><?php echo $IdProject_General . ' - ' . $NmProject_General; ?></td>
                                    <td><?php echo $KetTax; ?></td>
                                    <td class="text-right"><?php echo number_format($Dpp); ?></td>
                                    <td class="text-right"><?php echo number_format($NilaiPpn); ?></td>
                                    <td class="text-right"><?php echo number_format($PersenPpn, 2); ?></td>
                                    <td class="text-right">
                                        <?php
                                        if (in_array('128_y', $ValidasiInput)) {
                                            $url = '';
                                            switch ($TypeNoRef) {
                                                case 'MPO':
                                                    $url = 'media?page=J201&' . ("detail_1=$IdProject_General&detail_2=$NoReferensi&detail_3=Tax&detail_4=0&detail_5=2");
                                                    break;
                                                case 'MVB':
                                                    $url = 'media?page=d241&' . ("detail_1=2&detail_2=$NoReferensi&detail_3=Tax");
                                                    break;
                                                case 'SPS':
                                                    $url = 'media?page=s301&' . ("detail_1=$IdProject_General&detail_2=$NoReferensi&detail_3=Tax&detail_4=0&detail_5=2");
                                                    break;
                                                case 'SPU':
                                                    $url = 'media?page=c268&' . ("detail_1=$IdProject_General&detail_2=$NoReferensi&detail_3=Tax&detail_4=0&detail_5=3&detail_6=pph");
                                                    break;
                                                case 'SBA':
                                                    $url = 'media?page=c297&' . ("detail_1=$NoReferensi&detail_2=$IdProject_General&detail_3=Tax&detail_4=0&detail_5=3&detail_6=pph");
                                                    break;
                                                case 'SSA':
                                                    $url = 'media?page=C287&' . ("detail_1=$NoReferensi&detail_2=$IdProject_General&detail_3=Tax&detail_4=0&detail_5=3&detail_6=pph");
                                                    break;
                                                case 'SMA':
                                                    $url = 'media?page=c293&' . ("detail_1=$NoReferensi&detail_2=$IdProject_General&detail_3=Tax&detail_4=0&detail_5=3&detail_6=pph");
                                                    break;
                                            }

                                            if ($url != '') {

                                                echo '<a href="' . $url . '" 
                                                        class="btn btn-outline-danger btn-xs my-btn" 
                                                        target="TransaksiWindowPaid">
                                                        <i class="fa-solid fa-paper-plane"></i>
                                                    </a>';
                                            }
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
        <?php
        }
        ?>
    </div>
</div>

<script>
    $(function() {
        $('#TablePaid').DataTable({
            "paging": false,
            "lengthChange": true,
            "searching": true,
            "ordering": true,
            "info": true,
            "autoWidth": false,
            "responsive": true,
            "pageLength": 10,
            "order": [
                [0, "desc"],
            ],
            "language": {
                "decimal": ",",
                "thousands": "."
            },
            "buttons": ["copy", "csv", "excel", "pdf", "print"]
        }).buttons().container().appendTo('#TablePaid_wrapper .col-md-6:eq(0)');
    });

    $(document).ready(function() {
        // 🔹 Restore tombol terakhir dari localStorage
        var lastUrl = localStorage.getItem("lastClickedBtn");
        if (lastUrl) {
            $(".my-btn[href='" + lastUrl + "']").addClass("active-btn");
        }

        // 🔹 Saat klik tombol
        $(".my-btn").on("click", function() {
            $(".my-btn").removeClass("active-btn"); // reset semua
            $(this).addClass("active-btn"); // kasih tanda
            localStorage.setItem("lastClickedBtn", $(this).attr("href"));
        });
    });
</script>

<style>
    .my-btn.active-btn {
        background-color: #dc3545;
        /* merah bootstrap */
        color: white;
    }
</style>