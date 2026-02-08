<?php
$q200 = mysqli_query($koneksi, "SELECT
                                        IdOpnameUpahHd AS IdOpnameUpahHd_Open,
                                        StatusOpnameUpahHd AS StatusOpname_Open,
                                        TglDoc AS TglDoc_Open,
                                        TglMulaiOpname AS TglMulai_Open,
                                        TglSelesaiOpname AS TglSelesai_Open,
                                        JumlahTukang AS JumlahTukang_Open,
                                        CatatanHd AS CatatanHd_Open,
                                        TotalOpname AS TotalOpname_Open,
                                        TotalPotongCn AS TotalPotongCn_Open
                                    FROM
                                        tr_opname_upah_hd
                                    WHERE
                                        IdSpkUpahHd = '$IdSpkUpahHd' AND
                                        IdOpnameUpahHd = '$IdOpnameBawaan'
                            ");

//BUTTON
$data_q200 = mysqli_fetch_assoc($q200);
$IdOpnameUpahHd_Open = $data_q200['IdOpnameUpahHd_Open'];
$StatusOpname_Open = $data_q200['StatusOpname_Open'];

$StatusOpname_Open = $data_q200['StatusOpname_Open'];
$TglDoc_Open = $data_q200['TglDoc_Open'];
$TglMulai_Open = $data_q200['TglMulai_Open'];
$TglSelesai_Open = $data_q200['TglSelesai_Open'];
$JumlahTukang_Open = $data_q200['JumlahTukang_Open'];
$CatatanHd_Open = $data_q200['CatatanHd_Open'];
$TotalOpname_Open = $data_q200['TotalOpname_Open'];
$TotalPotongCn_Open = $data_q200['TotalPotongCn_Open'];

//echo 'StatusOpname_Open = ' . $StatusOpname_Open . '<br>';


//cek tanggal periode
$q201 = mysqli_query($koneksi, "SELECT 
                                        MAX(TglSelesaiOpname) AS TglTerakhirOpname
                                    FROM
                                        tr_opname_upah_hd
                                    WHERE
                                        IdSpkUpahHd = '" . $IdSpkUpahHd . "' AND
                                        IdOpnameUpahHd != '$IdOpnameUpahHd_Open'
                                    ");
$data_q201 = mysqli_fetch_array($q201);
$TglTerakhirOpname = $data_q201['TglTerakhirOpname'];
if ($TglTerakhirOpname != '') {
    $TglAwalPeriodeBaru = date('Y-m-d', strtotime("1 days", strtotime($TglTerakhirOpname)));
} else {
    $TglAwalPeriodeBaru = $TglMulai_Open;
}


echo '<input id="IdOpnameUpahHd_Open" name="IdOpnameUpahHd_Open" value="' . $IdOpnameUpahHd_Open . '" hidden>';
?>



<!--statuis -->
<div class="row form-group">

    <div class="col-6"></div>
    <div class="col text-right">
        <?php
        $statusSteps = [
            'a' => 1, // OPNE
            'f' => 2, // SAVE
            'd' => 3, // SUMBIT
            'b' => 4, // POSTING
            'c' => 5 // APPROVED
        ];

        $activeStep = isset($statusSteps[$StatusOpname_Open]) ? $statusSteps[$StatusOpname_Open] : 0;

        $labels = ['OPEN', 'SAVED', 'SUMBITED', 'POSTED', 'APPROVED'];

        echo '<div class="row justify-content-end text-center align-items-center">';
        foreach ($labels as $index => $label) {
            $stepNumber = $index + 1;
            $badgeClass = ($stepNumber <= $activeStep) ? 'badge-warning' : 'badge-secondary';

            echo '
                        <div class="col">
                            <span class="badge ' . $badgeClass . ' col">' . $label . '</span>
                        </div>';

            // Tambahkan panah kecuali di akhir
            if ($stepNumber < count($labels)) {
                echo '<div class="col"><i class="fa-solid fa-angles-right"></i></div>';
            }
        }
        echo '</div>';
        ?>
    </div>
</div>

<!-- SPK HEADER -->
<blockquote class='quote-info'>
    <div class="row">
        <div class="col header-line-info">
            <span class="h6 text-info text-bold">SPK INFORMATION</span>
        </div>
    </div>
    <div class="row">
        <div class="col">
            <div class="row">
                <div class="col-3">
                    SPK No
                </div>
                <div class="col-1">
                    :
                </div>
                <div class="col">
                    <?php echo $IdSpkUpahHd; ?>
                </div>
            </div>
            <div class="row">
                <div class="col-3">
                    SPK Date
                </div>
                <div class="col-1">
                    :
                </div>
                <div class="col">
                    <?php echo DateToIndo($TglCreateSpkUpahHd); ?>
                </div>
            </div>
            <div class="row">
                <div class="col-3">
                    Mandor
                </div>
                <div class="col-1">
                    :
                </div>
                <div class="col">
                    <?php echo $NmMandor . ' (' . $IdMandor . ')'; ?>
                </div>
            </div>
            <div class="row">
                <div class="col-3">
                    Pekerjaan
                </div>
                <div class="col-1">
                    :
                </div>
                <div class="col">
                    <?php echo $NmPekerjaan; ?>
                </div>
            </div>
            <div class="row">
                <div class="col-3">
                    Tanggal Mulai
                </div>
                <div class="col-1">
                    :
                </div>
                <div class="col">
                    <?php echo DateToIndo($TglMulai); ?>
                </div>
            </div>
            <div class="row">
                <div class="col-3">
                    Tanggal Selesai
                </div>
                <div class="col-1">
                    :
                </div>
                <div class="col">
                    <?php echo DateToIndo($TglSelesai); ?>
                </div>
            </div>
            <div class="row">
                <div class="col-3">
                    Keterangan
                </div>
                <div class="col-1">
                    :
                </div>
                <div class="col">
                    <?php echo $KetSpkUpahHd; ?>
                </div>
            </div>
        </div>
    </div>
</blockquote>

<!-- NEW OPNAME -->
<div class="row">
    <div class="col">
        <?php
        if ($StatusOpname_Open == 'a' or $StatusOpname_Open == 'f') {
            echo include 'DetailOpBaru.php';
        } else {
            echo include 'DetailOpBaruHasil.php';
        }
        ?>
    </div>
</div>


<!-- button -->
<div class="row justify-content-end">
    <?php
    //SAVE
    if (in_array('17_y', $ValidasiInput)) {
        if ($StatusOpname_Open == 'a' or $StatusOpname_Open == 'f') {
            echo '
                <div class="col-1">
                    <input type="submit" name="Save_OpBaru" value="Save" class="btn btn-info btn-xs col" onclick="return confirm(`Apakah anda yakin akan save data ini ?`)" />
                </div>
            ';
        }
    }


    //SUBMIT
    if (in_array('17_y', $ValidasiInput)) {
        if ($StatusOpname_Open == 'f') {
            echo '
                <div class="col-1">
                    <input type="submit" name="Submit_OpBaru" value="Sumbit" class="btn btn-primary btn-xs col" onclick="return confirm(`Apakah anda yakin akan submit data ini ?`)" />
                </div>
            ';
        }
    }


    //POST & UNSUBMUT
    if ($StatusOpname_Open == 'd') {
        if (in_array('17_y', $ValidasiPost) or in_array('17_y', $ValidasiInput)) {
            echo '
                <div class="col-1">
                    <input type="submit" name="UnSubmit_OpBaru" value="Unsubmit" class="btn btn-primary btn-xs col" onclick="return confirm(`Apakah anda yakin akan reopen data ini ?`)" />
                </div>
            ';
        }

        if (in_array('17_y', $ValidasiPost)) {
            echo '
                <div class="col-1">
                    <input type="submit" name="Post_OpBaru" value="Posting" class="btn bg-fuchsia btn-xs col" onclick="return confirm(`Apakah anda yakin akan Posting data ini ?`)" />
                </div>
            ';
        }
    }

    //UNPOST & APPROVE
    if ($StatusOpname_Open == 'b') {
        if (in_array('17_y', $ValidasiPost) or in_array('17_y', $ValidasiApprove)) {
            echo '
                <div class="col-1">
                    <input type="submit" name="UnPost_OpBaru" value="Unpost" class="btn bg-fuchsia btn-xs col" onclick="return confirm(`Apakah anda yakin akan reopen data ini ?`)" />
                </div>
            ';
        }
        if (in_array('17_y', $ValidasiApprove)) {
            echo '
                <div class="col-1">
                    <input type="submit" name="Approve_OpBaru" value="Approve" class="btn btn-success btn-xs col" onclick="return confirm(`Apakah anda yakin akan Approve data ini ?`)" />
                </div>
            ';
        }
    }
    ?>
</div>