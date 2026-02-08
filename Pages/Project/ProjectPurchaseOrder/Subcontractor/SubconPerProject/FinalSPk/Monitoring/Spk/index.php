<div class="card card-primary">
    <div class="card-header border-0">
        <div class="d-flex justify-content-between">
            <h3 class="card-title text-sm">Surat Perintah Kerja</h3>
            <div class="card-tools">
                <button type="button" class="btn btn-tool" data-card-widget="maximize">
                    <i class="fas fa-expand fa-xs"></i>
                </button>
                <button type="button" class="btn btn-tool" data-card-widget="collapse">
                    <i class="fas fa-minus fa-xs"></i>
                </button>
                <button type="button" class="btn btn-tool" data-card-widget="remove">
                    <i class="fas fa-times fa-xs"></i>
                </button>
            </div>
        </div>
    </div>


    <div class="card-body">
        <?php
        if (!in_array('105_y', $ValidasiAccess)) {
            echo '<i class="fa-solid fa-eye-low-vision"></i>  &nbsp; You Do Not Have Permission To Access on This Page !';
        } else {
            //MENGAMBIL NILAI TERBESAR DARI Rev pada table tr_spk_subkon_dt  sebegai dasar pembentukan jumlah tab
            //echo 'IdDraftHd = ' . $IdDraftHd . '<br>';
            $q4 = mysqli_query($koneksi, "SELECT
                                                    Max(Rev) As MaxRev
                                                FROM
                                                    tr_spk_subkon_hd
                                                WHERE
                                                    IdSpkSubkonHd = '" . $IdDraftHd . "'
                                            ");
            $data_q4 = mysqli_fetch_assoc($q4);
            $MaxRev = $data_q4['MaxRev'];

            $JumlahTab = $MaxRev + 1;

            // /echo 'StatusSubkonHd = ' . $StatusSubkonHd . '<br>';
        ?>

            <div class="row ">
                <div class="col-sm">
                    <?php
                    if ($StatusSubkonHd == 'f') {
                        echo '<span class="badge badge-info text-xs"> REVISI MENUNGGU SUBMIT </span>';
                    } else if ($StatusSubkonHd == 'g') {
                        echo '<span class="badge badge-info text-xs"> REVISI MENUNGGU POSTING PM </span>';
                    } else if ($StatusSubkonHd == 'h') {
                        echo '<span class="badge badge-info text-xs"> REVISI MENUNGGU APPROVAL OD </span>';
                    }
                    ?>
                </div>
                <div class="col-sm text-right">
                    <?php
                    if (($StatusSubkonHd == 'c' and in_array('105_y', $ValidasiInput)) or ($StatusSubkonHd == 'b' and in_array('105_y', $ValidasiInput))) {
                    ?>
                        <a data-toggle="modal" data-target="#Form_AddRev" onclick="AddRev()" class="btn btn-outline-warning btn-xs">New Addendum</a>
                    <?php
                    }
                    if ($StatusSubkonHd == 'f' and in_array('105_y', $ValidasiInput)) {
                    ?>
                        <a data-toggle="modal" data-target="#Form_DelRev" onclick="DelRev()" class="btn btn-outline-danger btn-xs">Delete Addendum</a>
                        <a data-toggle="modal" data-target="#Form_SubmitRev" onclick="SubmitRev()" class="btn btn-outline-warning btn-xs">Sumbit Addendum</a>
                    <?php
                    }
                    if ($StatusSubkonHd == 'g' and in_array('105_y', $ValidasiPost)) {
                    ?>
                        <a data-toggle="modal" data-target="#Form_PmRev" onclick="PmRev()" class="btn btn-outline-warning btn-xs">PM Response</a>
                    <?php
                    }
                    if ($StatusSubkonHd == 'h' and in_array('105_y', $ValidasiApprove)) {
                    ?>
                        <a data-toggle="modal" data-target="#Form_OdRev" onclick="OdRev()" class="btn btn-outline-warning btn-xs">OD Response</a>
                    <?php
                    }
                    ?>
                </div>
            </div>
            <div class="row">
                <div class="col-sm">
                    <div class="card card-warning card-outline card-outline-tabs bg-dark">
                        <div class="card-header p-0 border-bottom-0">
                            <ul class="nav nav-tabs" id="custom-tabs-four-tab" role="tablist">
                                <?php
                                for ($i = 1; $i <= $JumlahTab; $i++) {
                                    if ($i == $JumlahTab) {
                                        //activekan revisi terakhir
                                ?>
                                        <li class="nav-item">
                                            <a class="nav-link active" id="custom-tabs-four-home-tab" data-toggle="pill" href="#Tab-<?php echo $i; ?>" role="tab" aria-controls="custom-tabs-four-1" aria-selected="true"><?php echo 'R # ' . ($i - 1); ?></a>

                                        <?php

                                    } else {
                                        ?>
                                        <li class="nav-item">
                                            <a class="nav-link" id="custom-tabs-four-home-tab" data-toggle="pill" href="#Tab-<?php echo $i; ?>" role="tab" aria-controls="custom-tabs-four-1" aria-selected="true"><?php echo 'R # ' . ($i - 1); ?></a>

                                    <?php
                                    }
                                    echo '</li>';
                                }

                                    ?>
                            </ul>
                        </div>
                        <div class="card-body">
                            <div class="tab-content" id="custom-tabs-four-tabContent">
                                <?php
                                for ($i = 1; $i <= $JumlahTab; $i++) {
                                    if ($i == $JumlahTab) {
                                        //activekan revisi terakhir
                                ?>
                                        <div class="tab-pane fade show active" id="Tab-<?php echo $i; ?>" role="tabpanel" aria-labelledby="custom-tabs-four-home-tab">

                                        <?php
                                    } else {
                                        ?>
                                            <div class="tab-pane fade" id="Tab-<?php echo $i; ?>" role="tabpanel" aria-labelledby="custom-tabs-four-home-tab">

                                            <?php
                                        }
                                        include("DetailSpk.php");
                                            ?>
                                            </div>
                                        <?php

                                    }
                                        ?>
                                        </div>
                            </div>

                        </div>
                    </div>
                </div>

            <?php
        }
            ?>
            </div>

    </div>

    <input type="number" id="MaxRev_view" value="<?php echo $MaxRev; ?>" hidden readonly>
    <input type="text" id="IdTrRapHd_view" value="<?php echo $IdTrRapHd; ?>" hidden readonly>