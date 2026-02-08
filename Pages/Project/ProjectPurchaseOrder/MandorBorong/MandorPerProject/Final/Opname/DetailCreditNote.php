<?php session_start(); ?>
<div id='DetailCn_div'>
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

    $MyIdDivision = $_SESSION['MyIdDivision'];
    $IdUserLevel = $_SESSION['IdUserLevel'];
    $MyIdJabatan  = $IdUserLevel;

    $StaffAccess = $_SESSION['StaffAccess'];
    $ManagerAccess = $_SESSION['ManagerAccess'];
    $DirectorAccess = $_SESSION['DirectorAccess'];

    include('../../../../../../../Connection/DbaConnection.php');
    include('../../../../../../../Library/inc.session.php');
    include('../../../../../../../Function/DateToIndo.php');
    include('../../../../../../../Function/TglMysql_Vuk.php');
    include('../../../../../../../Function/Enkripsi/function.php');
    include('../../../../../../../Function/DatePendek.php');


    date_default_timezone_set('Asia/Jakarta');
    

    $NilaiValidasi = trim($_POST['NilaiValidasi']);

    if ($NilaiValidasi == 1) {
        $IdProjectDefault_FormAdd = mysqli_real_escape_string($koneksi, trim($_POST['IdProjectDefault_FormAdd']));
        $IdSpkUpahHdDefault_FormAdd = mysqli_real_escape_string($koneksi, trim($_POST['IdSpkUpahHdDefault_FormAdd']));

        //mengambil data CN
        $q1 = mysqli_query($koneksi, "SELECT
                                        IdUpahCnDt,
                                        TglUpahCnDt,
                                        KetUpahCnDt,
                                        TotalUpahCnDt,
                                        FotoBuktiUpahCnDt
                                    FROM
                                        tr_upah_cn_dt
                                    WHERE
                                        IdSpkUpahHd = '$IdSpkUpahHdDefault_FormAdd' AND
                                        StatusUpahCnDt = 'b'
                                    ");


    ?>
        <div class="card border border-warning">
            <div class="card-body bg-black">
                <table class="table table-striped table-hover" style="width: 100%;">
                    <thead>
                        <tr>
                            <th class="" style="width: 20%;">Description</th>
                            <th class="text-right" style="width: 20%;">Full Amount</th>
                            <th class="text-right" style="width: 20%;">Paid</th>
                            <th class="text-right" style="width: 20%;">Balance</th>
                            <th class="text-right" style="width: 20%;">Pay Now</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        //mengambil detail kasboon
                        //mengambil data CN
                        $q1 = mysqli_query($koneksi, "SELECT
                                                            SUM(TotalUpahCnDt) AS TotalKasbon
                                                        FROM
                                                            tr_upah_cn_dt
                                                        WHERE
                                                            IdSpkUpahHd = '$IdSpkUpahHdDefault_FormAdd' AND
                                                            StatusUpahCnDt = 'b'
                                                        ");

                        $data_q1 = mysqli_fetch_assoc($q1);
                        $TotalKasbon = $data_q1['TotalKasbon'];

                        //mengambil data paid
                        $q2 = mysqli_query($koneksi, "SELECT
                                                        SUM(JumlahBayar) AS TotalPaid
                                                    FROM
                                                        tr_upah_cn_pay
                                                    WHERE
                                                        IdSpkUpahHd = '" . $IdSpkUpahHdDefault_FormAdd . "' AND
                                                        StatusUpahCnPay = 'b'
                                                    ");
                        $data_q2 = mysqli_fetch_assoc($q2);
                        $TotalPaidCek = $data_q2['TotalPaid'];

                        if ($TotalPaidCek == '') {
                            $TotalPaid = 0;
                        } else {
                            $TotalPaid = $TotalPaidCek;
                        }

                        $TotalBalance = $TotalKasbon - $TotalPaid;



                        ?>
                        <tr>
                            <td class=''>Kasbon</td>
                            <td class="text-right"><?php echo number_format($TotalKasbon, 0, ',', '.'); ?></td>
                            <td class="text-right"><?php echo number_format($TotalPaid, 0, ',', '.'); ?></td>
                            <td class="text-right"><?php echo number_format($TotalBalance, 0, ',', '.'); ?></td>
                            <td class="text-right">
                                <input type="text" id="MaxBayar_FormAdd" value="<?php echo $TotalBalance; ?>" hidden readonly>
                                <input type="text" id="GrandTotalCn_FormAdd" class="form-control form-control-sm text-right col-sm" placeholder="Max <?php echo number_format($TotalBalance); ?>" value="0" onfocus="this.value=''">
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- GrandTotalCn_FormAdd format -->
        <script type="text/javascript">
            var rupiah = document.getElementById('GrandTotalCn_FormAdd');
            rupiah.addEventListener('keyup', function(e) {
                // tambahkan 'Rp.' pada saat form di ketik
                // gunakan fungsi formatRupiah() untuk mengubah angka yang di ketik menjadi format angka
                rupiah.value = formatRupiah(this.value, '');
            });

            /* Fungsi formatRupiah */
            function formatRupiah(angka, prefix) {
                var number_string = angka.replace(/[^,\d]/g, '').toString(),
                    split = number_string.split(','),
                    sisa = split[0].length % 3,
                    rupiah = split[0].substr(0, sisa),
                    ribuan = split[0].substr(sisa).match(/\d{3}/gi);

                // tambahkan titik jika yang di input sudah menjadi angka ribuan
                if (ribuan) {
                    separator = sisa ? '.' : '';
                    rupiah += separator + ribuan.join('.');
                }

                rupiah = split[1] != undefined ? rupiah + ',' + split[1] : rupiah;
                return prefix == undefined ? rupiah : (rupiah ? '' + rupiah : '');
            }
        </script>


    <?php


    }
    ?>
</div>