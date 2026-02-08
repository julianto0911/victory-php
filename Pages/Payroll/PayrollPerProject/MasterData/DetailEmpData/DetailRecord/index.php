<div class="row">
    <div class="col-sm">
        <div class="timeline">

            <div>
                <span class="badge badge-success text-sm"><?php echo datetoindo($StartWork); ?></span>
                <div class="timeline-item">
                    <h3 class="timeline-header text-bold">START WORKING</h3>
                    <div class="timeline-body">
                        Branch : <?php echo  $IdProjectIdEmp . '-' . $NmProjectIdEmp; ?>
                    </div>
                </div>
            </div>

            <?php
            //cek historyu
            $q101 = mysqli_query($koneksi, "SELECT
                                                payroll_tr_record.RecordDate,
                                                payroll_tr_record.Keterangan AS KetRecord
                                            FROM
                                                payroll_tr_record
                                            WHERE
                                                payroll_tr_record.IdEmployee = '" . $IdEmployee . "'
                                        ");
            while ($data_q101 = mysqli_fetch_assoc($q101)) {
                $RecordDate = $data_q101['RecordDate'];
                $KetRecord = $data_q101['KetRecord'];
            ?>


                <div>
                    <span class="badge badge-warning text-sm"><?php echo datetoindo($RecordDate); ?></span>
                    <div class="timeline-item">
                        <h3 class="timeline-header text-bold">RECORD</h3>
                        <div class="timeline-body">
                            <?php echo $KetRecord; ?>
                        </div>
                    </div>
                </div>
            <?php
            }
            ?>

        </div>
    </div>
</div>