<?php
session_start();
?>
<div id="DetailRev1">
    <?php
    //mengambil session login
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

    include('../../../../../../../../Connection/DbaConnection.php');
    include('../../../../../../../../Library/inc.session.php');
    include('../../../../../../../../Function/DateToIndo.php');
    include('../../../../../../../../Function/TglMysql_Vuk.php');
    include('../../../../../../../../Function/Enkripsi/function.php');
    include('../../../../../../../../Function/DatePendek.php');

    date_default_timezone_set('Asia/Jakarta');
    

    $NilaiValidasi = mysqli_real_escape_string($koneksi, trim($_POST['NilaiValidasi']));

    if ($NilaiValidasi == 1) {
        
        $IdDraftHd = mysqli_real_escape_string($koneksi, trim($_POST['a_IdSpkSubkonHd']));
        $MaxRev = mysqli_real_escape_string($koneksi, trim($_POST['a_MaxRev']));
        $TotalDppLama = mysqli_real_escape_string($koneksi, trim($_POST['a_TotalDppLama']));
        $PakaiRap = mysqli_real_escape_string($koneksi, trim($_POST['a_PakaiRap']));
        $IdProject = mysqli_real_escape_string($koneksi, trim($_POST['a_IdProject']));
        $IdTrRapHd = mysqli_real_escape_string($koneksi, trim($_POST['a_IdTrRapHd']));
        
        //cek dulu apa masih ada opname aktive
        //cek dulu seluruh opname yang ada
        $q30 = mysqli_query($koneksi,"SELECT
                                            IdOpnameSubkonHd
                                        FROM
                                            tr_opname_subkon_hd
                                        WHERE
                                            IdSpkSubkonHd = '$IdDraftHd'
                                    ");
        $JumlahOpname = mysqli_num_rows($q30);
        //echo 'JumlahOpname = '.$JumlahOpname.'<br>';
        
        
        
        $q3 = mysqli_query($koneksi,"SELECT
                                            IdSubkonPayment
                                        FROM
                                            tr_subkon_payment
                                        WHERE
                                            StatusSubPay = 'd' AND
                                            IdSpkSubkonHd = '$IdDraftHd' AND
                                            TipePembayaran = '2'
                                    ");
        $JumlahPembayaranOpname = mysqli_num_rows($q3);
        //echo 'JumlahPembayaranOpname = '.$JumlahPembayaranOpname.'<br>';
        
        //echo 'JumlahPembayaranOpname = '.$JumlahPembayaranOpname.'<br>';
        //echo 'JumlahOpname = '.$JumlahOpname.'<br>';
       
        if($JumlahOpname == $JumlahPembayaranOpname){
        
        //echo 'MaxRev = '.$MaxRev.'<br>';
        //echo 'IdDraftHd = '.$IdDraftHd.'<br>';
        
        //echo 'PakaiRap = '.$PakaiRap.'<br>';

            $q1 = mysqli_query($koneksi, "SELECT
                                            tr_spk_subkon_dt.TypePekerjaan
                                        FROM
                                            tr_spk_subkon_dt
                                        WHERE
                                            tr_spk_subkon_dt.IdSpkSubkonHd = '" . $IdDraftHd . "' AND
                                            tr_spk_subkon_dt.StatusSubkonDt = 'b' AND
                                            tr_spk_subkon_dt.Rev = '" . $MaxRev . "'
                                        GROUP BY
                                            tr_spk_subkon_dt.TypePekerjaan
                                        ");
    
            $NoUrut = 0;
    
            while ($data_q1 = mysqli_fetch_assoc($q1)) {
                $TypePekerjaan = $data_q1['TypePekerjaan'];
    
                ?>
                    <div class="callout callout-warning">
                    <h6 class="text-bold text-warning"><i><?php echo strtoupper($TypePekerjaan); ?></i></h6>
    
                    <table class="table table-sm table-hover" style="width: 100%;">
                        <thead>
                            <tr>
                                <th style="width: 5%;">No</th>
                                <th>Description</th>
                                <th class="">Unit</th>
                                <th class="text-center" style="width: 25%;">
                                    <div class="row bg-danger">
                                        <div class="col-sm">
                                            PREVIOUS SPK
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-sm text-right">
                                            Vol
                                        </div>
                                        <div class="col-sm text-right">
                                            Unit Price
                                        </div>
                                    </div>
                                </th>
                                <th class="text-center" style="width: 25%;">
                                    <div class="row bg-success">
                                        <div class="col-sm">
                                            NEW SPK
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-sm text-right">
                                            Vol
                                        </div>
                                        <div class="col-sm text-right">
                                            Unit Price
                                        </div>
                                    </div>
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            //ambil detail
    
                            if($PakaiRap == 'y'){
                            $q2 = mysqli_query($koneksi, "SELECT
                                                                tr_spk_subkon_dt.Urutan,
                                                                tr_spk_subkon_dt.KdPekerjaanSubkonDt,
                                                                tr_spk_subkon_dt.NmPekerjaanSubkonDt,
                                                                tr_spk_subkon_dt.UraianSubkonDt,
                                                                tr_spk_subkon_dt.VolLap,
                                                                tr_spk_subkon_dt.DppSatuan,
                                                                tr_spk_subkon_dt.AllTotalSubkonDt,
                                                                ms_item_satuan.NmMsItemSat,
                                                                tr_spk_subkon_dt.IdSpkSubkonDt,
                                                                tr_spk_subkon_dt.KdMsCoaProjectDtSubkonDt AS KdMsCoaProjectDt,
                                                                ms_coa_project_dt.NmMsCoaProjectDt
                                                            FROM
                                                                tr_spk_subkon_dt,
                                                                ms_item_satuan,
                                                                ms_coa_project_dt
                                                            WHERE
                                                                tr_spk_subkon_dt.IdSpkSubkonHd = '" . $IdDraftHd . "' AND
                                                                tr_spk_subkon_dt.StatusSubkonDt = 'b' AND
                                                                tr_spk_subkon_dt.TypePekerjaan = '" . $TypePekerjaan . "' AND
                                                                ms_item_satuan.IdMsItemSat = tr_spk_subkon_dt.IdMsSatuanSubkonDt AND
                                                                tr_spk_subkon_dt.Rev = '" . $MaxRev . "' AND
                                                                tr_spk_subkon_dt.KdMsCoaProjectDtSubkonDt = ms_coa_project_dt.KdMsCoaProjectDt
                                                            ORDER BY
                                                                tr_spk_subkon_dt.Urutan
                                                            ");
                            }
                            else {
                                $q2 = mysqli_query($koneksi, "SELECT
                                                                    tr_spk_subkon_dt.Urutan,
                                                                    tr_spk_subkon_dt.KdPekerjaanSubkonDt,
                                                                    tr_spk_subkon_dt.NmPekerjaanSubkonDt,
                                                                    tr_spk_subkon_dt.UraianSubkonDt,
                                                                    tr_spk_subkon_dt.VolLap,
                                                                    tr_spk_subkon_dt.DppSatuan,
                                                                    tr_spk_subkon_dt.AllTotalSubkonDt,
                                                                    ms_item_satuan.NmMsItemSat,
                                                                    tr_spk_subkon_dt.IdSpkSubkonDt,
                                                                    tr_spk_subkon_dt.KdMsCoaProjectDtSubkonDt AS KdMsCoaProjectDt
                                                                FROM
                                                                    tr_spk_subkon_dt,
                                                                    ms_item_satuan
                                                                WHERE
                                                                    tr_spk_subkon_dt.IdSpkSubkonHd = '" . $IdDraftHd . "' AND
                                                                    tr_spk_subkon_dt.StatusSubkonDt = 'b' AND
                                                                    tr_spk_subkon_dt.TypePekerjaan = '" . $TypePekerjaan . "' AND
                                                                    ms_item_satuan.IdMsItemSat = tr_spk_subkon_dt.IdMsSatuanSubkonDt AND
                                                                    tr_spk_subkon_dt.Rev = '" . $MaxRev . "' 
                                                                ORDER BY
                                                                    tr_spk_subkon_dt.Urutan
                                                                ");
                            }
                                                            
                                                            
                            while ($data_q2 = mysqli_fetch_assoc($q2)) {
                                $IdSpkSubkonDt = $data_q2['IdSpkSubkonDt'];
                                $Urutan = $data_q2['Urutan'];
                                $KdPekerjaanSubkonDt = $data_q2['KdPekerjaanSubkonDt'];
                                $NmPekerjaanSubkonDt = $data_q2['NmPekerjaanSubkonDt'];
                                $UraianSubkonDt = $data_q2['UraianSubkonDt'];
                                $VolLap = $data_q2['VolLap'];
                                $DppSatuan = $data_q2['DppSatuan'];
                                $AllTotalSubkonDt = $data_q2['AllTotalSubkonDt'];
                                $NmMsItemSat = $data_q2['NmMsItemSat'];
    
                                $KdMsCoaProjectDt = $data_q2['KdMsCoaProjectDt'];
                                $NmMsCoaProjectDt = $data_q2['NmMsCoaProjectDt'];
                            ?>
                                <tr>
                                    <td>
                                        <?php echo $Urutan; ?><br>
                                        <?php echo $IdSpkSubkonDt; ?>
                                    </td>
                                    <td>
                                        <quote class="text-bold"><?php echo $KdPekerjaanSubkonDt; ?></quote><br>
                                        <?php echo $NmPekerjaanSubkonDt; ?><br><br>
                                        <quote class="text-muted"><?php echo $UraianSubkonDt; ?></quote>
                                    </td>
                                    <td><?php echo $NmMsItemSat; ?></td>
                                    <td class="text-right">
                                        <div class="row">
                                            <div class="col-sm">
                                                <?php echo number_format($VolLap, 2, ',', '.'); ?>
                                                <input type="text" id="VolPrev-<?php echo $NoUrut; ?>" value="<?php echo $VolLap; ?>" hidden>
                                            </div>
                                            <div class="col-sm">
                                                <?php echo number_format($DppSatuan, 2, ',', '.'); ?>
                                                <input type="text" id="DppPrev-<?php echo $NoUrut; ?>" value="<?php echo $DppSatuan; ?>" hidden>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="text-right">
                                        <div id='wasa'>
                                            <div class="row">
                                                <div class="col-sm">
                                                    <input type="text" class="form-control form-control-sm text-right border-success" id="VolNew-<?php echo $NoUrut; ?>" value="<?php echo number_format($VolLap, 2, ',', '.'); ?>">
    
                                                </div>
                                                <div class="col-sm">
                                                    <input type="text" class="form-control form-control-sm text-right border-success" id="PriceNew-<?php echo $NoUrut; ?>" value="<?php echo number_format($DppSatuan, 2, ',', '.'); ?>">
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
    
                                <input type="number" id="IdSpkSubkonDt-<?php echo $NoUrut; ?>" value="<?php echo $IdSpkSubkonDt; ?>" hidden readonly>
    
                                <!-- New SPK Volume -->
                                <script type="text/javascript">
                                    var rupiahVolNew<?php echo $NoUrut; ?> = document.getElementById('VolNew-<?php echo $NoUrut; ?>');
                                    rupiahVolNew<?php echo $NoUrut; ?>.addEventListener('keyup', function(e) {
                                        // tambahkan 'Rp.' pada saat form di ketik
                                        // gunakan fungsi formatRupiah() untuk mengubah angka yang di ketik menjadi format angka
                                        rupiahVolNew<?php echo $NoUrut; ?>.value = formatRupiah(this.value, '');
                                    });
    
                                    /* Fungsi formatRupiah */
                                    function formatRupiah(angka, prefix) {
                                        var number_string = angka.replace(/[^,\d]/g, '').toString(),
                                            split = number_string.split(','),
                                            sisa = split[0].length % 3,
                                            rupiahVolNew<?php echo $NoUrut; ?> = split[0].substr(0, sisa),
                                            ribuan = split[0].substr(sisa).match(/\d{3}/gi);
    
                                        // tambahkan titik jika yang di input sudah menjadi angka ribuan
                                        if (ribuan) {
                                            separator = sisa ? '.' : '';
                                            rupiahVolNew<?php echo $IdSpkSNoUrutubkonDt; ?> += separator + ribuan.join('.');
                                        }
    
                                        rupiahVolNew<?php echo $NoUrut; ?> = split[1] != undefined ? rupiahVolNew<?php echo $NoUrut; ?> + ',' + split[1] : rupiahVolNew<?php echo $NoUrut; ?>;
                                        return prefix == undefined ? rupiahVolNew<?php echo $NoUrut; ?> : (rupiahVolNew<?php echo $NoUrut; ?> ? '' + rupiahVolNew<?php echo $NoUrut; ?> : '');
                                    }
                                </script>
    
    
                                <!-- New SPK Price -->
                                <script type="text/javascript">
                                    var rupiahPriceNew<?php echo $NoUrut; ?> = document.getElementById('PriceNew-<?php echo $NoUrut; ?>');
                                    rupiahPriceNew<?php echo $NoUrut; ?>.addEventListener('keyup', function(e) {
                                        // tambahkan 'Rp.' pada saat form di ketik
                                        // gunakan fungsi formatRupiah() untuk mengubah angka yang di ketik menjadi format angka
                                        rupiahPriceNew<?php echo $NoUrut; ?>.value = formatRupiah(this.value, '');
                                    });
    
                                    /* Fungsi formatRupiah */
                                    function formatRupiah(angka, prefix) {
                                        var number_string = angka.replace(/[^,\d]/g, '').toString(),
                                            split = number_string.split(','),
                                            sisa = split[0].length % 3,
                                            rupiahPriceNew<?php echo $NoUrut; ?> = split[0].substr(0, sisa),
                                            ribuan = split[0].substr(sisa).match(/\d{3}/gi);
    
                                        // tambahkan titik jika yang di input sudah menjadi angka ribuan
                                        if (ribuan) {
                                            separator = sisa ? '.' : '';
                                            rupiahPriceNew<?php echo $NoUrut; ?> += separator + ribuan.join('.');
                                        }
    
                                        rupiahPriceNew<?php echo $NoUrut; ?> = split[1] != undefined ? rupiahPriceNew<?php echo $NoUrut; ?> + ',' + split[1] : rupiahPriceNew<?php echo $NoUrut; ?>;
                                        return prefix == undefined ? rupiahPriceNew<?php echo $NoUrut; ?> : (rupiahPriceNew<?php echo $NoUrut; ?> ? '' + rupiahPriceNew<?php echo $NoUrut; ?> : '');
                                    }
                                </script>
    
                            <?php
                                $NoUrut++;
                            }
                            ?>
    
                        </tbody>
                    </table>
                </div>
                <?php
            }
    
            ?>
    
            <input type="number" id="JumlahData_view" value="<?php echo $NoUrut; ?>" readonly hidden>
            <input type="number" id="TotalDppLama_view" value="<?php echo $TotalDppLama; ?>" readonly hidden>
            <input type="text" id="PakaiRap_view" value="<?php echo $PakaiRap; ?>" readonly hidden>
            <input type="number" id="IdProject_view" value="<?php echo $IdProject; ?>" readonly hidden>
            <input type="text" id="IdTrRapHd_view" value="<?php echo $IdTrRapHd; ?>" readonly hidden>
            <input type="text" id="KdMsCoaProjectDt" value="<?php echo $KdMsCoaProjectDt; ?>" hidden readonly>
            <input type="text" id="NmMsCoaProjectDt" value="<?php echo $NmMsCoaProjectDt; ?>" hidden readonly>


            <div class="row">
                <div class="col-sm">
                    <div class="form-group">
                        <div class="custom-control custom-switch custom-switch-off-danger custom-switch-on-success">
                            <input type="checkbox" class="custom-control-input" id="Switch2">
                            <label class="custom-control-label" for="Switch2">Step 2 : Automatic calculation for this change</label>
                        </div>
                    </div>
                </div>
            </div>
    
            <span id="Detail_Switch2"></span>
            <img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" height='30px' width='60px' id="loaderIcon-Switch2" style="display:none" />
    
            <!-- switch 2 -->
            <script type="text/javascript">
                $(document).ready(function() {
                    $("#Switch2").on('change', function() {
                        if ($(this).is(':checked')) {
                            var NilaiValidasi2 = 1;
    
                            var JumlahData = $('#JumlahData_view').val();
                            var IdSpkSubkonHd = $('#IdSpkSubkonHd_FormAddRev').val();
                            var TotalDppLama = $('#TotalDppLama_view').val();
                            var PakaiRap = $('#PakaiRap_view').val();
                            var IdProject = $('#IdProject_view').val();
                            var IdTrRapHd = $('#IdTrRapHd_view').val();
                            var KdMsCoaProjectDt = $('#KdMsCoaProjectDt').val();
                            var NmMsCoaProjectDt = $('#NmMsCoaProjectDt').val();
    
                            Gt_SubtotalNew = 0;
                            for (i = 0; i < JumlahData; i++) {
                                var VolNewKotor = $('#VolNew-' + i).val();
                                var VolNewKotor1 = VolNewKotor.replace(/\./g, '');
                                var VolNew = VolNewKotor1.replace(/,/g, '.');
    
    
                                var PriceNewKotor = $('#PriceNew-' + i).val();
                                var PriceNewKotor1 = PriceNewKotor.replace(/\./g, '');
                                var PriceNew = PriceNewKotor1.replace(/,/g, '.');
    
                                SubtotalNew = VolNew * PriceNew;
    
                                var Gt_SubtotalNew = parseFloat(Gt_SubtotalNew) + parseFloat(SubtotalNew);
                            }
    
                            $('#wasa input').prop("readonly", "readonly");
    
                        } else {
                            var NilaiValidasi2 = 0;
                            $('#wasa input').prop("readonly", "");
                        }
    
                        $("#loaderIcon-Switch2").show();
    
                        $.ajax({
                            type: 'POST',
                            url: 'Pages/Project/ProjectPurchaseOrder/Subcontractor/SubconPerProject/FinalSPk/Monitoring/Spk/AddRev_Step2.php',
                            data: 'NilaiValidasi2=' + NilaiValidasi2 + '&JumlahData=' + JumlahData + '&IdSpkSubkonHd=' + IdSpkSubkonHd + '&Gt_SubtotalNew=' + Gt_SubtotalNew + '&TotalDppLama=' + TotalDppLama + '&PakaiRap=' + PakaiRap + '&IdProject=' + IdProject + '&IdTrRapHd=' + IdTrRapHd + '&KdMsCoaProjectDt=' + KdMsCoaProjectDt + '&NmMsCoaProjectDt=' + NmMsCoaProjectDt,
                            success: function(data) {
    
                                $("#Detail_Switch2").html(data);
                                $("#loaderIcon-Switch2").hide();
                            }
                        });
                    });
                });
            </script>
            <?php
        }
        else {
            echo '<quote class="text-warning">Spk ini tidak bisa di Addendum karena masih ada opname yang belum selesai. </quote>';
        }
    }
    ?>
</div>