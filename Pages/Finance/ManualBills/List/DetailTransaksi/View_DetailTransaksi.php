<?php
$q30 = mysqli_query($koneksi, "SELECT
                                    tr_manualbill.InvNo,
                                    tr_manualbill.InvDate,
                                    tr_manualbill.InvDueDate,
                                    tr_manualbill.PaySchDate,
                                    tr_manualbill.StatusMvb as StatusMvbDba,
                                    tr_manualbill.KetMvb,
                                    tr_manualbill.IdSupplier AS IdSupplierDba,
                                    tr_manualbill.IdProject AS IdProjectDba,
                                    tr_manualbill.DivCreate,
                                    tr_manualbill.IdKategoriBills as IdKategoriBillsDba,
                                    tr_project.NmProject,
                                    tr_manualbill.TotalDpp,
                                    tr_manualbill.IdTrRapHd AS IdTrRapHdDba,
                                    tr_manualbill.InputBy AS InputByDba,
                                    tr_manualbill.PostBy AS PostByDba,
                                    ms_categorybills.KdCoaDetail AS KdCoaDetailReturDba
                                FROM
                                    tr_manualbill
                                    JOIN tr_project ON tr_manualbill.IdProject = tr_project.IdProject
                                    JOIN ms_categorybills ON tr_manualbill.IdKategoriBills  = ms_categorybills.IdKategoriBills
                                WHERE
                                    tr_manualbill.IdMvb  = '$IdMvb'
                            ");

$data_q30 = mysqli_fetch_assoc($q30);
$IdProjectDba = $data_q30['IdProjectDba'];
$IdSupplierDba = $data_q30['IdSupplierDba'];
$InvDate  = $data_q30['InvDate'];
$InvDueDate  = $data_q30['InvDueDate'];
$PaySchDate  = $data_q30['PaySchDate'];
$InvNo  = $data_q30['InvNo'];
$KetMvb = $data_q30['KetMvb'];
$NmKategoriBillsDba = $data_q30['IdKategoriBillsDba'];
$StatusMvbDba = $data_q30['StatusMvbDba'];
$TotalDpp  = $data_q30['TotalDpp'];
$NmProject2 = $data_q30['NmProject'];
$IdTrRapHdDba = $data_q30['IdTrRapHdDba'];

$InputByDba  = $data_q30['InputByDba'];
$PostByDba  = $data_q30['PostByDba'];

$KdCoaDetailReturDba = $data_q30['KdCoaDetailReturDba'];



if ($StatusMvbDba == 'a') {
    $StatusKata = '<span class = "badge badge-info text-sm col-sm"> O P E N </span>';
} else if ($StatusMvbDba == 'b') {
    $StatusKata = '<span class = "badge badge-success text-sm col-sm"> S U B M I T T E D </span>';
} else if ($StatusMvbDba == 'c') {
    $StatusKata = '<span class = "badge badge-warning text-sm col-sm"> P O S T E D </span>';
} else if ($StatusMvbDba == 'd') {
    $StatusKata = '<span class = "badge badge-danger text-sm col-sm"> C O M P L E T E D </span>';
} else if ($StatusMvbDba == 'y') {
    $StatusKata = '<quote class = "text-danger col-sm text-bold"> V O I D </quote>';
}


//echo 'IdProjectDba = ' . $IdProjectDba;

?>

<input type="text" id="StatusMvbDba_Index" name="StatusMvbDba_Index" value="<?php echo $StatusMvbDba; ?>" hidden readonly>

<div class="row">
    <div class="col-sm-1">
        <?php
        if ($AsalTransaksi == 'Tax') {
        ?>
            <a href="media?page=f100&<?php echo ('detail_1=' . $TabWindow); ?>" class="btn btn-xs btn-secondary col-sm"> <i class="fa-solid fa-backward"></i> Back</a>
        <?php
        } else {
        ?>
            <a href="media?page=d240&<?php echo ('detail_1=1'); ?>" class="btn btn-xs btn-secondary col-sm"> <i class="fa-solid fa-backward"></i> Back</a>
        <?php
        }
        ?>
    </div>

    <?php
    if ($StatusMvbDba == 'a' and in_array('112_y', $ValidasiInput)) {
        echo '<div class="col-sm-1">';
        echo '<input type="submit" name="Save_Mvb" value="Save" class="btn btn-outline-info btn-xs col-sm text-white" onclick="return confirm(`Apakah anda yakin akan save data ini ?`)" />';
        echo '</div>';
        echo '<div class="col-sm-1">';
        echo '<input type="submit" name="Save_DelMvb" value="Delete" class="btn btn-outline-danger btn-xs col-sm text-white" onclick="return confirm(`Semua data yang terhubung ke nomor ini akan dihapus. Apakah anda akan melanjutkan ?`)" />';
        echo '</div>';
        echo '<div class="col-sm-1">';
        echo '<input type="button" onclick="location.reload();" value="Default" class="btn btn-outline-danger btn-xs col-sm text-white">';
        echo '</div>';
        echo '<div class="col-sm-1">';
        echo '<input type="submit" name="Save_SubmitMvb" value="Submit" class="btn btn-outline-success btn-xs col-sm text-white" onclick="return confirm(`Data yang sudah disubmit akan dikunci. Apakah anda akan melanjutkan ?`)" />';
        echo '</div>';
    } else if ($StatusMvbDba == 'b') {
        if (in_array('112_y', $ValidasiInput)) {
            echo '<div class="col-sm-1">';
            echo '<input type="submit" name="Save_UnsubmitMvb" value="UnSubmit" class="btn btn-outline-success btn-xs col-sm" onclick="return confirm(`Anda akan membuka kembali data yang sudah disubmit. Apakah anda akan melanjutkan ?`)" />';
            echo '</div>';
        }
        if (in_array('112_y', $ValidasiPost)) {
            echo '<div class="col-sm-1">';
            echo '<input type="submit" name="Save_SavePost" value="Posting" class="btn btn-warning btn-xs col-sm" onclick="return confirm(`Jurnal akan terbentuk dan bill akan dikirimkan ke cash bank. Apakah anda akan melanjutkan ?`)" />';
            echo '</div>';
        }
    }
    ?>

    <div class="col-sm"></div>

    <div class="col-sm-1">
        <?php echo $StatusKata; ?>
    </div>
</div>

<br>

<div class="row">

    <!-- LEFT -->
    <div class="col-sm-9">
        <div class="row">
            <div class="col-sm">
                <?php include 'View_Detail.php'; ?>
            </div>
        </div>

        <div class="row">
            <div class="col-sm">
                <?php include 'Tax/index.php'; ?>
            </div>
        </div>

        <div class="row">
            <div class="col-sm">
                <?php include 'Return/index.php'; ?>
            </div>
        </div>

        <div class="row">
            <div class="col-sm">
                <?php include 'Accounting/index.php'; ?>
            </div>
        </div>
    </div>

    <!-- RIGHT -->
    <div class="col-sm-3">
        <div class="row">
            <div class="col-sm">
                <?php include 'View_Header.php';
                ?>
            </div>
        </div>
        <div class="row">
            <div class="col-sm">
                <?php include 'Dokumentasi/index.php';
                ?>
            </div>
        </div>
        <div class="row">
            <div class="col-sm">
                <?php include 'Setting/index.php';
                ?>
            </div>
        </div>
    </div>
</div>

<input type="number" id='IdProjectDba_view' value="<?php echo $IdProjectDba; ?>" hidden readonly>
<input type="text" id='NmProjectDba_view' value="<?php echo $NmProject2; ?>" readonly hidden>

<input type="text" id='InputByDba_view' value="<?php echo $InputByDba; ?>" readonly hidden>
<input type="text" id='PostByDba_view' value="<?php echo $PostByDba; ?>" readonly hidden>
<input type="text" id='KdCoaDetailReturDba_view' value="<?php echo $KdCoaDetailReturDba; ?>" readonly hidden>