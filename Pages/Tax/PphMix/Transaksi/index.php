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


$NilaiValidasiOpenTr = mysqli_real_escape_string($koneksi, trim($_POST['NilaiValidasiOpenTr']));

if ($NilaiValidasiOpenTr == 1) {
?>
    <div class="row">
        <div class="col-sm">
            <table class="table table-sm table-hover" style="width: 100%;" id="TransaksiId">
                <thead>
                    <tr>
                        <th>Transaction No</th>
                        <th>Create Date</th>
                        <th>Tax Periode</th>
                        <th>Description</th>
                        <th class="text-right">Total DPP</th>
                        <th class="text-right">Total Tax</th>
                        <th class="text-center">Status</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    //for ($i = 1; $i <= 100; $i++) { //for tedsting
                    $q1 = mysqli_query($koneksi, "SELECT
                                                    tr_tax_pph_hd.IdTaxPphHd,
                                                    tr_tax_pph_hd.TglTaxPphHd,
                                                    tr_tax_pph_hd.TaxPeriode,
                                                    tr_tax_pph_hd.StatusTaxPphHd,
                                                    tr_tax_pph_hd.TotalDpp,
                                                    tr_tax_pph_hd.TotalPajak
                                                FROM
                                                    tr_tax_pph_hd
                                            ");
                    while ($data_q1 = mysqli_fetch_assoc($q1)) {
                        $IdTaxPphHd = $data_q1['IdTaxPphHd'];
                        $TglTaxPphHd = $data_q1['TglTaxPphHd'];
                        $TaxPeriode  = $data_q1['TaxPeriode'];
                        $StatusTaxPphHd = $data_q1['StatusTaxPphHd'];

                        $TotalDpp = $data_q1['TotalDpp'];
                        $TotalPajak = $data_q1['TotalPajak'];

                        if ($StatusTaxPphHd == 'a') {
                            $StatusTaxPphHdKata = '<i class="fa-solid fa-lock-open text-info"></i> Open By ' . $UserId;
                        } else if ($StatusTaxPphHd == 'b') {
                            $StatusTaxPphHdKata = '<i class="fa-solid fa-lock text-warning"></i> Saved By ' . $UserId;
                        } else if ($StatusTaxPphHd == 'c') {
                            $StatusTaxPphHdKata = '<i class="fa-solid fa-lock text-purple"></i> Waiting For Payment ';
                        } else if ($StatusTaxPphHd == 'd') {
                            $StatusTaxPphHdKata = '<i class="fa-solid fa-lock text-success"></i> Waiting For Bupot ';
                        } else if ($StatusTaxPphHd == 'e') {
                            $StatusTaxPphHdKata = '<i class="fa-solid fa-lock text-danger"></i> Completed ';
                        }


                    ?>
                        <tr>
                            <td><?php echo $IdTaxPphHd; ?></td>
                            <td><?php echo datetoindo($TglTaxPphHd); ?></td>
                            <td><?php echo $TaxPeriode; ?></td>
                            <td>
                                <?php
                                if ($StatusTaxPphHd != 'a') {
                                    $q2 = mysqli_query($koneksi, "SELECT
                                                                    tr_tax_hd.IdTax As IdPphSatuan,
                                                                    ms_tax.KetTax
                                                                FROM
                                                                    tr_tax_hd,
                                                                    ms_tax
                                                                WHERE
                                                                    tr_tax_hd.IdTaxPphHd = '$IdTaxPphHd' AND
                                                                    tr_tax_hd.IdTax = ms_tax.IdTax
                                                                GROUP BY
                                                                    tr_tax_hd.IdTax
                                                            ");

                                    while ($data_q2 = mysqli_fetch_assoc($q2)) {
                                        $IdPphSatuan = $data_q2['IdPphSatuan'];
                                        $KetTax = $data_q2['KetTax'];

                                        echo $KetTax . '<br>';
                                    }
                                }
                                ?>
                            </td>
                            <td class="text-right"><?php echo number_format($TotalDpp, 2, ',', '.'); ?></td>
                            <td class="text-right"><?php echo number_format($TotalPajak, 2, ',', '.'); ?></td>
                            <td class="text-center"><?php echo $StatusTaxPphHdKata; ?></td>
                            <td>
                                <a href="media?page=f302&<?php echo ('detail_1=4&detail_2=' . $IdTaxPphHd); ?>" class="btn btn-outline-warning btn-xs col-sm my-btn-tr" target="TransaksiWindowTr">View</a>
                            </td>
                        </tr>
                    <?php
                    }
                    //}
                    ?>
                </tbody>

            </table>
        </div>
    </div>

    <!-- table properties complete -->
    <script>
        $(function() {
            $('#TransaksiId').DataTable({
                "paging": false,
                "lengthChange": true,
                "searching": true,
                "ordering": true,
                "info": false,
                "autoWidth": true,
                "responsive": true,
                "order": [6, "desc"],
                "language": {
                    "decimal": ",",
                    "thousands": "."
                },
                "buttons": ["copy", "csv", "excel", "pdf", "print"]
            }).buttons().container().appendTo('#TransaksiId_wrapper .col-md-6:eq(0)');
        });

        $(document).ready(function() {
            // 🔹 Restore tombol terakhir dari localStorage
            var lastUrl = localStorage.getItem("lastClickedBtn-tr");
            if (lastUrl) {
                $(".my-btn-tr[href='" + lastUrl + "']").addClass("active-btn");
            }

            // 🔹 Saat klik tombol
            $(".my-btn-tr").on("click", function() {
                $(".my-btn-tr").removeClass("active-btn"); // reset semua
                $(this).addClass("active-btn"); // kasih tanda
                localStorage.setItem("lastClickedBtn-tr", $(this).attr("href"));
            });
        });
    </script>

    <style>
        .my-btn-tr.active-btn {
            background-color: #ff851b;
            /* merah bootstrap */
            color: white;
        }
    </style>
<?php
}
?>