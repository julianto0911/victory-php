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

$MyIdDivision = $_SESSION['MyIdDivision'];
$IdUserLevel = $_SESSION['IdUserLevel'];
$MyIdJabatan  = $IdUserLevel;

$StaffAccess = $_SESSION['StaffAccess'];
$ManagerAccess = $_SESSION['ManagerAccess'];
$DirectorAccess = $_SESSION['DirectorAccess'];

include('../../../../../../../../../Connection/DbaConnection.php');
include('../../../../../../../../../Library/inc.session.php');
include('../../../../../../../../../Function/DateToIndo.php');
include('../../../../../../../../../Function/TglMysql_Vuk.php');
include('../../../../../../../../../Function/Enkripsi/function.php');
include('../../../../../../../../../Function/DatePendek.php');
include('../../../../../../../../../Function/DateTigaDigit.php');
include('../../../../../../../../../Function/MixFuncAll.php');


$NilaiValidasi2 = mysqli_real_escape_string($koneksi, trim($_POST['NilaiValidasi2']));
if ($NilaiValidasi2 == 1) {
    $JumlahDataGra = mysqli_real_escape_string($koneksi, trim($_POST['JumlahDataGra']));
    $JumlahCekTampil = mysqli_real_escape_string($koneksi, trim($_POST['JumlahCekTampil']));

    $IdPoHd_det12 = mysqli_real_escape_string($koneksi, trim($_POST['IdPoHd_det12']));

    $Gt_AmountGr = mysqli_real_escape_string($koneksi, trim($_POST['Gt_AmountGr']));

    $DppFullInputKotor = mysqli_real_escape_string($koneksi, trim($_POST['DppFullInput']));


    if ($NilaiValidasi2 == 1) {
        if ($JumlahCekTampil > 0) {
            //mencari dp prorate
            $q201 = mysqli_query($koneksi, "SELECT
                                                SUM(tr_material_payment.TotalTagihan) AS TotalDpOffset_Step2
                                            FROM
                                                tr_material_payment
                                            WHERE
                                                IdPoHd = '$IdPoHd_det12' AND
                                                DpOffset = 'Y' AND
                                                StatusMaterialPay = 'd'
                                        ");
            $data_q201 = mysqli_fetch_assoc($q201);
            $TotalDpOffset_Step2Cek = $data_q201['TotalDpOffset_Step2'];
            if ($TotalDpOffset_Step2Cek > 0) {
                $TotalDpOffset_Step2 = $TotalDpOffset_Step2Cek;
            } else {
                $TotalDpOffset_Step2 = 0;
            }

            if ($TotalDpOffset_Step2 == 0) {
                $Lanjut_Step2 = 'oke';

                echo '<i class="fa-solid fa-square-check text-success"></i> There is no downpayment available to offset; please continue.<br> <br>';
                echo '<input type="text" id="AdaDpOffset" value="N" hidden readonly>';
            } else {
                //checck dp offset table tr_dpoffset
                $q202 = mysqli_query($koneksi, "SELECT
                                                    SUM(tr_dpoffset.Amount) AS TotalAmount_Step2
                                                FROM
                                                    tr_dpoffset
                                                WHERE
                                                    IdTransaksi = '$IdPoHd_det12'
                                                ");
                $data_q202 = mysqli_fetch_assoc($q202);
                $TotalAmount_Step2Cek = $data_q202['TotalAmount_Step2'];
                if ($TotalAmount_Step2Cek > 0) {
                    $TotalAmount_Step2 = $TotalAmount_Step2Cek;
                } else {
                    $TotalAmount_Step2 = 0;
                }

                $MaxAllocate = $TotalDpOffset_Step2 - $TotalAmount_Step2;

                echo '
                        <div class = "card card-body border border-info ">
                            <div class="row text-center text-bold">
                                <div class="col-sm">
                                    Downpayment
                                </div>
                                <div class="col-sm">
                                    Allocated
                                </div>
                                <div class="col-sm">
                                    Allocate Now
                                </div>
                            </div>

                            

                            <div class="row text-center">
                                <div class="col-sm">
                                    ' . number_format($TotalDpOffset_Step2, 2) . '
                                </div>
                                <div class="col-sm">
                                    ' . number_format($TotalAmount_Step2, 2) . '
                                </div>
                                <div class="col-sm">
                                    <div id="wasa8">
                                        <input type="text" id="AdaDpOffset" value="Y" hidden readonly>
                                        <input type="number" id="MaxAllocate" value=' . $MaxAllocate . ' hidden readonly>
                                        <input type="text" id="DpOffset_Amount" placeholder="Max ' . ($MaxAllocate) . '"  class="form-control form-control-sm text-center">
                                    </div>
                                </div>
                            </div>
                        </div>
                    ';
            }

?>
            <input type="number" id="Gt_AmountGr" value="<?php echo $Gt_AmountGr; ?>" hidden readonly>
            <input type="text" id="DppFullInputKotor" value="<?php echo $DppFullInputKotor; ?>" hidden readonly>


            <div class="row">
                <div class="col-sm">
                    <div class="form-group">
                        <div class="custom-control custom-switch custom-switch-off-danger custom-switch-on-success">
                            <input type="checkbox" class="custom-control-input" id="Next3">
                            <label class="custom-control-label" for="Next3">Step 3</label>
                        </div>
                    </div>
                </div>
            </div>

            <span id="DetailNext3"></span>
            <img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" height='30px' width='60px' id="loaderIcon-DetailNext3" style="display:none" />

            <!--switch next3 -->
            <script type="text/javascript">
                $(document).ready(function() {
                    $("#Next3").on('change', function() {
                        if ($(this).is(':checked')) {
                            var NilaiValidasi3 = 1;

                            var AdaDpOffset = $('#AdaDpOffset').val();
                            var MaxAllocate = $('#MaxAllocate').val();
                            var DpOffset_Amount = $('#DpOffset_Amount').val();

                            var Gt_AmountGr = $('#Gt_AmountGr').val();
                            var DppFullInputKotor = $('#DppFullInputKotor').val();

                            //disable
                            $('#wasa8 input[type="checkbox"]').on('click', function(e) {
                                e.preventDefault(); // Mencegah perubahan status centang
                            });

                            $('#wasa8 input').prop("readonly", "readonly");

                        } else {
                            var NilaiValidasi3 = 0;

                            //enable
                            $('#wasa8 input').prop("readonly", "");
                        }

                        $("#loaderIcon-DetailNext3").show();

                        $.ajax({
                            type: 'POST',
                            url: 'Pages/Project/ProjectPurchaseOrder/Material/MaterialPerProject/Po/Monitoring/Finance/SinglePayment/Step3.php',
                            data: 'NilaiValidasi3=' + NilaiValidasi3 + '&AdaDpOffset=' + AdaDpOffset + '&MaxAllocate=' + MaxAllocate + '&DpOffset_Amount=' + DpOffset_Amount + '&Gt_AmountGr=' + Gt_AmountGr + '&DppFullInputKotor=' + DppFullInputKotor,
                            success: function(data) {

                                $("#DetailNext3").html(data);
                                $("#loaderIcon-DetailNext3").hide();
                            }
                        });
                    });
                });
            </script>

            <!-- Allocate Now -->
            <script type="text/javascript">
                var rupiahDp = document.getElementById('DpOffset_Amount');
                rupiahDp.addEventListener('keyup', function(e) {
                    rupiahDp.value = formatRupiah(this.value, '');
                });

                /* Fungsi formatRupiah */
                function formatRupiah(angka, prefix) {
                    var number_string = angka.replace(/[^,\d]/g, '').toString(),
                        split = number_string.split(','),
                        sisa = split[0].length % 3,
                        rupiahDp = split[0].substr(0, sisa),
                        ribuan = split[0].substr(sisa).match(/\d{3}/gi);

                    // tambahkan titik jika yang di input sudah menjadi angka ribuan
                    if (ribuan) {
                        separator = sisa ? '.' : '';
                        rupiahDp += separator + ribuan.join('.');
                    }

                    rupiahDp = split[1] != undefined ? rupiahDp + ',' + split[1] : rupiahDp;
                    return prefix == undefined ? rupiahDp : (rupiahDp ? '' + rupiahDp : '');
                }
            </script>


<?php

        } else {
            echo 'Minimal pilih 1 GR untuk melanjutkan ';
        }
    }
}
