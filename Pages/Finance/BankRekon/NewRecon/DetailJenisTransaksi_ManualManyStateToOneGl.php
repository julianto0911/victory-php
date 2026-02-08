<?php session_start(); ?>
<div id='ManyStateToGlDiv'>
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

    include('../../../../Connection/DbaConnection.php');
    include('../../../../Library/inc.session.php');
    include('../../../../Function/DateToIndo.php');
    include('../../../../Function/TglMysql_Vuk.php');
    include('../../../../Function/Enkripsi/function.php');
    include('../../../../Function/DatePendek.php');

    //content
    $JenisTransaksi_Gl = mysqli_real_escape_string($koneksi, trim($_POST['JenisTransaksi_Gl']));  //1 = Tampilkan Yang Nominal Sesuai; 2=Tampilkan Semua
    $KdCoaDetail_Gl = mysqli_real_escape_string($koneksi, trim($_POST['KdCoaDetail_Gl']));
    $TglAwal_Gl = mysqli_real_escape_string($koneksi, trim($_POST['TglAwal_Gl']));
    $TglAkhir_Gl = mysqli_real_escape_string($koneksi, trim($_POST['TglAkhir_Gl']));
    $Posisi_Gl = mysqli_real_escape_string($koneksi, trim($_POST['Posisi_Gl']));
    $NilaiDt_Gl = mysqli_real_escape_string($koneksi, trim($_POST['NilaiDt_Gl']));
    $IdMsBank_Gl = mysqli_real_escape_string($koneksi, trim($_POST['IdMsBank_Gl']));
    $IdTrRekonHd_Gl = mysqli_real_escape_string($koneksi, trim($_POST['IdTrRekonHd_Gl']));

    if ($JenisTransaksi_Gl == 1) {
        $RupiahCari = $NilaiDt_Gl;
    } else {
        $RupiahCari = '%';
    }

    //echo  'RupiahCari = ' . $RupiahCari . '<br>';

    echo '<table class="table table-sm table-hover" style="width: 100%;">';
    echo '<tr>';
    echo '<th>ID</th>';
    echo '<th>Statement Date</th>';
    echo '<th  class= "col-sm-6">Statement Desc</th>';
    echo '<th class = "text-center">Posision</th>';
    echo '<th class="text-right">Amount</th>';
    echo '<th class= "text-right">Select</th>';
    echo '</tr>';


    //====> MENGAMIL DATA DARI GL YANG BELUM PERNAH DIPAKAI DI di posisi yg sama
    $NoUrut = 1;
    $q1 = mysqli_query($koneksi, "SELECT
                                    tr_rekon_rekor.IdRekonRekorDt AS IdStateGl_Manual,
                                    tr_rekon_rekor.PosisiRekor AS PosisiGl_Manual,
                                    tr_rekon_rekor.JumlahRekor AS NilaiDtGl_Manual,
                                    tr_rekon_rekor.TglRekor AS TglRekorGl_Manual,
                                    tr_rekon_rekor.KetRekor AS KetRekorGl_Manual
                                FROM
                                    tr_rekon_hd
                                    JOIN tr_rekon_rekor ON tr_rekon_hd.IdTrRekonHd = tr_rekon_rekor.IdTrRekonHd
                                WHERE
                                    tr_rekon_hd.IdMsBank = '$IdMsBank_Gl' AND
                                    tr_rekon_rekor.TglRekor BETWEEN '$TglAwal_Gl' AND '$TglAkhir_Gl' AND
                                    tr_rekon_rekor.JumlahRekor like '$RupiahCari' AND
                                    tr_rekon_rekor.PosisiRekor = '$Posisi_Gl' AND
                                    tr_rekon_hd.IdTrRekonHd = '$IdTrRekonHd_Gl'
                                ORDER BY
                                    tr_rekon_rekor.TglRekor
                                ");
    while ($data_q1 = mysqli_fetch_assoc($q1)) {
        $IdGlDt_Manual = $data_q1['IdStateGl_Manual'];
        $Posisi_Manual = $data_q1['PosisiGl_Manual'];
        $NilaiDt_Manual = $data_q1['NilaiDtGl_Manual'];
        $KetGlHd_Manual = $data_q1['KetRekorGl_Manual'];
        $TglGlHd_Manual = $data_q1['TglRekorGl_Manual']; //tgl statement

        if ($Posisi_Manual == 'D') {
            $PosisiKata = '<span class="badge badge-success text-sm col-sm">IN</span>';
        } else {
            $PosisiKata = '<span class="badge badge-danger text-sm col-sm">OUT</span>';
        }


        //buang data yang sudah ada di tr_rekon_rekor
        $q2 = mysqli_query($koneksi, "SELECT
                                        IdRekonGldt AS IdRekonRekorDt
                                    FROM
                                        tr_rekon_gldt
                                    WHERE
                                        IdRekonRekorDt = '$IdGlDt_Manual'
                                ");
        $ada_q2 = mysqli_num_rows($q2);

        if ($ada_q2 == 0) {
            //echo 'ada_q2 = ' . $ada_q2 . '<br>';


    ?>
            <tr>
                <td><?php echo $IdGlDt_Manual; ?></td>
                <td><?php echo datetoindo($TglGlHd_Manual); ?></td>
                <td><?php echo $KetGlHd_Manual; ?></td>
                <td><?php echo $PosisiKata; ?></td>
                <td class="text-right"><?php echo number_format($NilaiDt_Manual, 2, ',', '.'); ?></td>
                <td class="text-right">
                    <div class="custom-control custom-checkbox">
                        <input type="checkbox" class="custom-control-input custom-control-input-info" id="IdGlDt_Manual-<?php echo $NoUrut; ?>" value="<?php echo $IdGlDt_Manual; ?>">
                        <label class="custom-control-label" for="IdGlDt_Manual-<?php echo $NoUrut; ?>"> </label>
                    </div>
                </td>
            </tr>

            <input type="number" id="NilaiDt_Manual-<?php echo $NoUrut; ?>" value="<?php echo $NilaiDt_Manual; ?>" readonly hidden>
            <input type="text" id="KetGL_Manual-<?php echo $NoUrut; ?>" value="<?php echo $KetGlHd_Manual; ?>" readonly hidden>
            <input type="text" id="TglStatementDetail-<?php echo $NoUrut; ?>" value="<?php echo $TglGlHd_Manual; ?>" readonly hidden>

    <?php
            $NoUrut++;
        }
    }
    echo '</table>';
    ?>
    <input type="number" id="JumlahDataGl_Gl" name="JumlahDataGl_Gl" value="<?php echo $NoUrut - 1; ?>"  readonly hidden>
</div>