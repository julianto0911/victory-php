<div class="card card-warning collapsed-card card-outline">
    <div class="card-header">
        <h3 class="card-title text-sm">Term & Conditions</h3>
        <div class="card-tools">
            <button type="button" class="btn btn-tool" data-card-widget="maximize">
                <i class="fas fa-expand fa-xs"></i>
            </button>
            <button type="button" class="btn btn-tool" data-card-widget="collapse">
                <i class="fas fa-plus fa-xs"></i>
            </button>
            <button type="button" class="btn btn-tool" data-card-widget="remove">
                <i class="fas fa-times fa-xs"></i>
            </button>
        </div>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-sm">
                <?php
                    //mengambil data
                    $no = 1;
                    $q1 = mysqli_query($koneksi,"SELECT
                                                        ms_term_condition_dt.NmTermCondDt
                                                    FROM
                                                        tr_spk_upah_tc,
                                                        ms_term_condition_dt
                                                    WHERE
                                                        tr_spk_upah_tc.IdSpkUpahHd = '".$IdSpkUpahHd."' AND
                                                        tr_spk_upah_tc.IdTermCondDt = ms_term_condition_dt.IdTermCondDt 
                                                ");
                    while($data_q1 = mysqli_fetch_assoc($q1)){
                        $NmTermCondDt = $data_q1['NmTermCondDt'];

                        ?>
                            <div class="row">
                                <div class="col-sm-1 text-right">
                                    <?php echo $no; ?>.
                                </div>
                                <div class="col-sm">
                                    <?php echo $NmTermCondDt; ?>
                                </div>
                            </div>
                            <br>
                        <?php
                        $no++;
                    }
                ?>
            </div>
        </div>


    </div>
</div>