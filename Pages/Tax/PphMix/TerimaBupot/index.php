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


$NilaiValidasiOpenRec = mysqli_real_escape_string($koneksi, trim($_POST['NilaiValidasiOpenRec']));

if ($NilaiValidasiOpenRec == 1) {

?>
    <div class="row">
        <div class="col-sm">
            <div class="table-responsive">
                <table class="table table-sm table-hover" style="width: 100%;" id="RecTableId">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Reference</th>
                            <th>Ref Date</th>
                            <th class='col-4'>Customers</th>
                            <th>Npwp/Nik</th>
                            <th>Project</th>
                            <th>Tax Desc</th>
                            <th class="text-right">DPP Full</th>
                            <th class="text-right">DPP Lain</th>
                            <th class="text-right">PPh</th>
                            <th class="text-left">No Bupot</th>
                            <th class="text-center">Doc</th>
                            <th class="text-right"></th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php
                        $NoUrutRec = 1;
                        $q1 = mysqli_query($koneksi, "SELECT
                                                            tr_tax_hd.IdTaxHd       AS IdTaxHd_Rec,
                                                            tr_tax_hd.NoReferensi   AS NoReferensi_Rec,
                                                            ms_tax.KetTax           AS KetTax_Rec,
                                                            tr_tax_hd.DppNilaiLain  AS DppNilaiLain_Rec,
                                                            tr_tax_hd.Amount        AS NilaiPajak_Rec,
                                                            tr_tax_hd.Dpp           AS DppFull_Rec,
                                                            tr_tax_hd.NoFaktur      AS NoBupot_Rec
                                                        FROM
                                                            tr_tax_hd
                                                            JOIN ms_tax ON tr_tax_hd.IdTax = ms_tax.IdTax
                                                        WHERE
                                                            tr_tax_hd.KeluarMasuk = 'o' AND
                                                            ms_tax.NmTax = 'PPH' AND
                                                            tr_tax_hd.StatusTaxHd in('b')
                                                    ");

                        while ($data_q1 = mysqli_fetch_assoc($q1)) {
                            $IdTaxHd_Rec        = $data_q1['IdTaxHd_Rec'];
                            $NoReferensi_Rec    = $data_q1['NoReferensi_Rec'];
                            $KetTax_Rec         = $data_q1['KetTax_Rec'];

                            $TypeNoRef          = substr($NoReferensi_Rec, 4, 3);

                            $DppNilaiLain_Rec   = $data_q1['DppNilaiLain_Rec'];
                            $DppFull_Rec        = $data_q1['DppFull_Rec'];
                            $NilaiPajak_Rec     = $data_q1['NilaiPajak_Rec'];

                            $NoBupot_Rec        = $data_q1['NoBupot_Rec'];



                            //FROM INV
                            if ($TypeNoRef == 'INV') {
                                $q2 = mysqli_query($koneksi, "SELECT
                                                                    tr_inv_hd.IdCustomer    AS IdCustomer_Rec,
                                                                    tr_inv_hd.IdProject     AS IdProject_Rec,
                                                                    tr_project.NmProject    AS NmProject_Rec,
                                                                    ms_customer.NmCustomer  AS NmCustomer_Rec,
                                                                    ms_customer.Npwp        AS  Npwp_Rec,
                                                                    tr_inv_hd.TglInv        AS TglInv_Rec


                                                                FROM
                                                                    tr_inv_hd
                                                                    JOIN tr_project     ON tr_inv_hd.IdProject = tr_project.IdProject
                                                                    JOIN ms_customer    ON tr_inv_hd.IdCustomer = ms_customer.IdCustomer
                                                                WHERE
                                                                    tr_inv_hd.IdInvHd   = '$NoReferensi_Rec' 
                                                                ");
                            }

                            $data_q2 = mysqli_fetch_assoc($q2);
                            $IdCustomer_Rec     = $data_q2['IdCustomer_Rec'];
                            $IdProject_Rec      = $data_q2['IdProject_Rec'];
                            $NmProject_Rec      = $data_q2['NmProject_Rec'];
                            $NmCustomer_Rec     = $data_q2['NmCustomer_Rec'];
                            $Npwp_Rec           = $data_q2['Npwp_Rec'];
                            $TglInv_Rec         = $data_q2['TglInv_Rec'];


                            $KetUpload          = 'BupotIn,' . $IdTaxHd_Rec;
                            $q7 = mysqli_query($koneksi, "SELECT
                                                                    NmFile,
                                                                    FileLokasi
                                                                FROM
                                                                    tr_transaksi_upload
                                                                WHERE
                                                                    KetUpload = '$KetUpload'
                                                            ");
                            $data_q7 = mysqli_fetch_assoc($q7);
                            $NmFile = $data_q7['NmFile'];
                            $FileLokasi = $data_q7['FileLokasi'];
                            
                            //echo '$NoBupot_Rec = '.$NoBupot_Rec.'<br>';

                        ?>
                            <tr>
                                <td><?php echo $IdTaxHd_Rec; ?></td>
                                <td><?php echo $NoReferensi_Rec; ?></td>
                                <td><?php echo DateToIndo($TglInv_Rec); ?></td>
                                <td class='col-4'><?php echo $IdCustomer_Rec . ' - ' . $NmCustomer_Rec; ?></td>
                                <td><?php echo $Npwp_Rec; ?></td>
                                <td><?php echo $IdProject_Rec . ' - ' . $NmProject_Rec; ?></td>
                                <td><?php echo $KetTax_Rec; ?></td>
                                <td class="text-right"><?php echo number_format($DppFull_Rec, 2); ?></td>
                                <td class="text-right"><?php echo number_format($DppNilaiLain_Rec, 2); ?></td>
                                <td class="text-right"><?php echo number_format($NilaiPajak_Rec, 2); ?></td>
                                <td class="text-right">
                                    <?php
                                    //belum diinput bupot
                                    if ($NoBupot_Rec == '0') {
                                        echo "<a data-toggle='modal' data-target='#Form_AddBupot' onclick='AddBupot($NoUrutRec)' class='btn btn-outline-warning btn-xs'><i class='fa-solid fa-plus'></i></a>";
                                    } else {
                                        echo "<a data-toggle='modal' data-target='#Form_AddBupot' onclick='AddBupot($NoUrutRec)' ><quote class='text-bold'>$NoBupot_Rec</quote></a>";
                                    }
                                    ?>
                                </td>
                                <td class="text-center">
                                    <?php
                                    if ($NoBupot_Rec == '0') {
                                    } else {
                                        echo '<a href="' . $FileLokasi . '/' . $NmFile . '"  target="BupotWindowRec" style="text-decoration: none; color:aqua"> &nbsp;  &nbsp;  <i class="fa-solid fa-download"></i> </a>';
                                    }
                                    ?>
                                </td>
                                <td class="text-right">
                                    <?php
                                    if (in_array('128_y', $ValidasiInput)) {
                                        $url = '';
                                        switch ($TypeNoRef) {
                                            case 'INV':
                                                $url = 'media?page=d252&' . ("detail_1=$NoReferensi_Rec&detail_2=Tax&detail_5=1");
                                                break;
                                        }

                                        if ($url != '') {
                                            echo '<a href="' . $url . '" 
                                                        class="btn btn-outline-success btn-xs my-btn-rec" 
                                                        target="TransaksiWindowRec">
                                                        <i class="fa-solid fa-paper-plane"></i>
                                                    </a>';
                                        }
                                    }
                                    ?>
                                </td>
                            </tr>

                            <input value="<?php echo $IdTaxHd_Rec; ?>" id="IdTaxHd_RecView-<?php echo $NoUrutRec; ?>" hidden>
                            <input value="<?php echo $NoReferensi_Rec; ?>" id="NoReferensi_RecView-<?php echo $NoUrutRec; ?>" hidden>
                            <input value="<?php echo $IdCustomer_Rec; ?>" id="IdCustomer_RecView-<?php echo $NoUrutRec; ?>" hidden>
                            <input value="<?php echo $NmCustomer_Rec; ?>" id="NmCustomer_RecView-<?php echo $NoUrutRec; ?>" hidden>
                            <input value="<?php echo $IdProject_Rec; ?>" id="IdProject_RecView-<?php echo $NoUrutRec; ?>" hidden>
                            <input value="<?php echo $NmProject_Rec; ?>" id="NmProject_RecView-<?php echo $NoUrutRec; ?>" hidden>

                            <input value="<?php echo $NoBupot_Rec; ?>" id="NoBupot_RecView-<?php echo $NoUrutRec; ?>" hidden>
                            <input value="<?php echo number_format(0 - $NilaiPajak_Rec, 2); ?>" id="NilaiPajak_RecView-<?php echo $NoUrutRec; ?>" hidden>

                        <?php
                            $NoUrutRec++;
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script>
        $(function() {
            $('#RecTableId').DataTable({
                "paging": false,
                "lengthChange": true,
                "searching": true,
                "ordering": true,
                "info": true,
                "autoWidth": true,
                "responsive": true,
                "pageLength": 10,
                "order": [
                    [0, "desc"],
                ],
                "buttons": ["copy", "csv", "excel", "pdf", "print"]
            }).buttons().container().appendTo('#RecTableId_wrapper .col-md-6:eq(0)');
        });



        $(document).ready(function() {
            // 🔹 Restore tombol terakhir dari localStorage
            var lastUrl = localStorage.getItem("lastClickedBtn-rec");
            if (lastUrl) {
                $(".my-btn-rec[href='" + lastUrl + "']").addClass("active-btn");
            }

            // 🔹 Saat klik tombol
            $(".my-btn-rec").on("click", function() {
                $(".my-btn-rec").removeClass("active-btn"); // reset semua
                $(this).addClass("active-btn"); // kasih tanda
                localStorage.setItem("lastClickedBtn-rec", $(this).attr("href"));
            });
        });
    </script>

    <style>
        .my-btn-rec.active-btn {
            background-color: #28a745;
            /* merah bootstrap */
            color: white;
        }
    </style>

    <!-- add bupot -->
    <script>
        function AddBupot(id) {
            $("#PesanError_AddBupot, #BtnReset_AddBupot, #Loading_AddBupot").hide();
            $("#ModalTitle_AddBupot").html("Add Bupot");

            //last oke
            $('#Form_AddBupot').modal({
                backdrop: 'static',
                keyboard: false
            }).on('shown.bs.modal', function() {
                $('#BtnClose_AddBupot').focus();
            });

            //Content
            var IdTaxHd_RecView = $("#IdTaxHd_RecView-" + id).val();
            $("#IdTaxHd_FormAddBupot").val(IdTaxHd_RecView).attr("readonly", "readonly");

            var NoReferensi_RecView = $("#NoReferensi_RecView-" + id).val();
            $("#NoReferensi_FormAddBupot").val(NoReferensi_RecView).attr("readonly", "readonly");

            var IdCustomer_RecView = $("#IdCustomer_RecView-" + id).val();
            $("#IdCustomer_FormAddBupot").val(IdCustomer_RecView).attr("readonly", "readonly");

            var NmCustomer_RecView = $("#NmCustomer_RecView-" + id).val();
            $("#NmCustomer_FormAddBupot").val(NmCustomer_RecView).attr("readonly", "readonly");

            var IdProject_RecView = $("#IdProject_RecView-" + id).val();
            $("#IdProject_FormAddBupot").val(IdProject_RecView).attr("readonly", "readonly");

            var NmProject_RecView = $("#NmProject_RecView-" + id).val();
            $("#NmProject_FormAddBupot").val(NmProject_RecView).attr("readonly", "readonly");

            var NilaiPajak_RecView = $("#NilaiPajak_RecView-" + id).val();
            $("#NilaiPajak_FormAddBupot").val(NilaiPajak_RecView).attr("readonly", "readonly");

            //rubah
            var NoBupot_RecView = $("#NoBupot_RecView-" + id).val();
            $("#NoBupot_FormAddBupot").val(NoBupot_RecView);

            $("#FotoBupot_FormAddBupot").val("");
            $("#FotoBupot_FormAddBupot").next(".custom-file-label").html("Upload Bupot");

        }
    </script>

<?php
}
?>