<?php
//cek task masih aktif ?
//echo 'IdTaskHd = ' . $IdTaskHd . '<br>';
//echo 'IdProject = ' . $IdProject . '<br>';
//echo 'NoTransaksi = ' . $NoTransaksi . '<br>';
if ($IdTaskHd != 0 and $data_q20 != 0) {
?>
    <div class="row text-center">
        <div class="col-sm">
            <i class="fa-solid fa-bell  text-warning"></i> &nbsp; &nbsp; <span class="badge badge-warning text-sm"> YOU ARE IN TASK NO #<?php echo $IdTaskHd; ?> | <?php echo ucwords($KetTaskAwal); ?> </span>
        </div>
    </div>
    <br>
<?php
} else if ($IdTaskHd != 0 and $data_q20 == 0) {
?>
    <div class="row text-center">
        <div class="col-sm">
            <i class="fa-solid fa-bell  text-danger"></i> &nbsp; &nbsp; <span class="badge badge-danger text-sm"> YOU ARE IN TASK NO #<?php echo $IdTaskHd; ?> | Task Closed</span>
        </div>
    </div>
    <br>
<?php
}

?>

<div class="row">
    <div class="col-sm">
        <?php
        include 'View_Saldo.php';
        ?>
    </div>
</div>
<div class="row">
    <div class="col-sm">
        <?php
        include 'View_Kalender.php'; //daily list
        include 'Reimburse/index.php'; //Reimburse
        include 'Finance/index.php'; //Finance
        ?>
    </div>

</div>
<div class="row">
    <div class="col-sm-4">
        <?php
        include 'RevisiHarian/index.php'; //revisi harian
        ?>
    </div>
    <div class="col-sm-4">
        <?php
        include 'Task/index.php'; //task
        ?>
    </div>
</div>

<input type="text" id="NoTransaksi_view" value="<?php echo $NoTransaksiAwal; ?>" hidden readonly>