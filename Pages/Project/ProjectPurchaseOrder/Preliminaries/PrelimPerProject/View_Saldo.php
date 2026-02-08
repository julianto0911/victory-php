<?php
//KAS
//mengambil account pettycash proyek
$q3 = mysqli_query($koneksi, "SELECT
                                    KdCoaDetail AS KdCoaPettyCash
                                FROM
                                    ms_kas
                                WHERE
                                    IdProject = '" . $IdProject . "' AND
                                    PosisiKas = 'branch' AND
                                    StatusMsKas = 'y'
                                ");
$data_q3 = mysqli_fetch_assoc($q3);
$KdCoaPettyCash = $data_q3['KdCoaPettyCash'];

//saldo awal kas
$q5 = mysqli_query($koneksi, "SELECT
                                    TotalNilaiDt AS TotalNilaiDt_Debet
                                FROM
                                    view_pettycash
                                WHERE
                                    IdProject = '" . $IdProject . "' AND
                                    Posisi = 'd'
                                ");
$data_q5 = mysqli_fetch_array($q5);
$TotalNilaiDt_Debet = $data_q5['TotalNilaiDt_Debet'];


$q6 = mysqli_query($koneksi, "SELECT
                                    TotalNilaiDt AS TotalNilaiDt_Credit
                                FROM
                                    view_pettycash
                                WHERE
                                    IdProject = '" . $IdProject . "' AND
                                    Posisi = 'c'
                                ");
$data_q6 = mysqli_fetch_array($q6);
$TotalNilaiDt_Credit = $data_q6['TotalNilaiDt_Credit'];

$JumlahOpeningBalanceKas = $TotalNilaiDt_Debet - $TotalNilaiDt_Credit;
//echo 'JumlahOpeningBalanceKas = ' . $JumlahOpeningBalanceKas . '<br>';


//JumlahKasOnHold
$q1 = mysqli_query($koneksi, "SELECT
                                    SUM(tr_prelim_request_dt.JumlahKeluar) AS JumlahKasOnHold
                                FROM
                                    tr_prelim_request_dt,
                                    tr_prelim_1,
                                    tr_prelim
                                WHERE
                                    tr_prelim_request_dt.Idproject = '" . $IdProject . "' AND
                                    tr_prelim_request_dt.KdMsCoaProjectHd = 1 AND
                                    tr_prelim_request_dt.SumberDana = 'kas' AND
                                    tr_prelim_request_dt.IdPrelim1 = tr_prelim_1.IdPrelim1 AND
                                    tr_prelim_1.IdPrelimTgl = tr_prelim.IdPrelimTgl AND
                                    tr_prelim.StatusTrPrelim not in('g','h','w','v') AND
                                    tr_prelim_1.StatusPrelim1 = 'a'
                                ");

$data_q1 = mysqli_fetch_array($q1);
$JumlahKasOnHold = $data_q1['JumlahKasOnHold'];

//JumlahKasOnReim
$q2 = mysqli_query($koneksi, "SELECT
                                            SUM(tr_prelim_request_dt.JumlahKeluar) AS JumlahKasOnReim
                                        FROM
                                            tr_prelim_request_dt,
                                            tr_prelim_1,
                                            tr_prelim
                                        WHERE
                                            tr_prelim_request_dt.Idproject = '" . $IdProject . "' AND
                                            tr_prelim_request_dt.KdMsCoaProjectHd = 1 AND
                                            tr_prelim_request_dt.SumberDana = 'kas' AND
                                            tr_prelim_request_dt.IdPrelim1 = tr_prelim_1.IdPrelim1 AND
                                            tr_prelim_1.IdPrelimTgl = tr_prelim.IdPrelimTgl AND
                                            tr_prelim.StatusTrPrelim = 'g' AND
                                            tr_prelim_1.StatusPrelim1 = 'a'
                                        ");
$data_q2 = mysqli_fetch_array($q2);
$JumlahKasOnReim = $data_q2['JumlahKasOnReim'];

//mengambil data tr_prelim yang tidak dimasukan dalam pettycash saldo
$q7 = mysqli_query($koneksi, "SELECT
                                    SUM(TotalRupiahPengajuan) AS JumlahPengajuan
                                FROM
                                    tr_prelim
                                WHERE
                                    Idproject = '" . $IdProject . "' AND
                                    StatusTrPrelim in ('f','g')
                            ");
$data_q7 = mysqli_fetch_assoc($q7);
$JumlahPengajuan = $data_q7['JumlahPengajuan'];

//echo 'JumlahPengajuan = ' . $JumlahPengajuan;

//available kas
$JumlahAvailableKas = $JumlahOpeningBalanceKas - $JumlahKasOnHold - $JumlahKasOnReim + $JumlahPengajuan;

?>

<div class="card-footer">
    <div class="row">
        <div class="col-sm col">
            <div class="description-block border-right">
                <span class="description-header">PETTY CASH</span><br>
                <span class="">Account : <?php echo $KdCoaPettyCash; ?>
            </div>
        </div>

        <!--
        <div class="col-sm col">
            <div class="description-block border-right">
                <span class="description-header">Opening Balance</span><br>
                <span class="">Rp. <?php echo number_format($JumlahOpeningBalanceKas, 2, ',', '.'); ?></span>
            </div>
        </div>
        -->

        <div class="col-sm col">
            <div class="description-block border-right">
                <span class="description-header">On Hold</span><br>
                <span class="">Rp. <?php echo number_format($JumlahKasOnHold, 2, ',', '.'); ?></span>
            </div>
        </div>

        <div class="col-sm col">
            <div class="description-block border-right">
                <span class="description-header">On Reimburse</span><br>
                <span class="">Rp. <?php echo number_format($JumlahKasOnReim, 2, ',', '.'); ?></span>
            </div>
        </div>

        <div class="col-sm col">
            <div class="description-block">
                <span class="description-header">Available</span><br>
                <span class="">Rp. <?php echo number_format($JumlahAvailableKas, 2, ',', '.'); ?></span>
            </div>
        </div>
    </div>
</div>