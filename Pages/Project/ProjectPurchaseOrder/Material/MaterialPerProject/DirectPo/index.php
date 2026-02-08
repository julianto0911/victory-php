<?php
if (!in_array('109_y', $ValidasiAccess)) {
    echo '<i class="fa-solid fa-eye-low-vision"></i> You dont have permission to access this menu';
} else {
?>
    <div class="row">
        <div class="col-sm-2">
            <div class="form-group">
                <?php
                if (in_array('109_y', $ValidasiInput)) {
                    echo '<a data-toggle="modal" data-target="#Form_AddTanggal" onclick="AddTanggal();" class="btn btn-outline-success btn-xs col-sm text-white"><i class="fa-solid fa-plus"></i> Direct PO Date</a>';
                } else {
                    echo '<a class="btn btn-outline-success btn-xs col-sm text-white disabled"><i class="fa-solid fa-plus"></i> Direct PO Date</a>';
                }
                ?>
            </div>
        </div>
        <div class="col-sm-2">
            <div class="form-group">
                <?php
                if (in_array('109_y', $ValidasiInput)) {
                    echo '<a data-toggle="modal" data-target="#Form_AddReim" onclick="AddReim();" class="btn btn-outline-warning btn-xs col-sm text-white"><i class="fa-solid fa-plus"></i> Reimbursement</a>';
                } else {
                    echo '<a  class="btn btn-outline-warning btn-xs col-sm text-white disabled"><i class="fa-solid fa-plus"></i> Reimbursement</a>';
                }
                ?>
            </div>
        </div>
    </div>


    <div class="row">
        <div class="col-sm-2">
            <div class="nav flex-column nav-tabs h-100" id="vert-tabs-tab" role="tablist" aria-orientation="vertical">
                <?php
                //DAILY
                if ($TabDpo == 1) {
                    echo '<a class="nav-link active" id="TabDpo_1Tab" data-toggle="pill" href="#TabDpo_1" role="tab" aria-controls="TabDpo_1" aria-selected="true">Daily Date</a>';
                } else {
                    echo '<a class="nav-link" id="TabDpo_1Tab" data-toggle="pill" href="#TabDpo_1" role="tab" aria-controls="TabDpo_1" aria-selected="true">Daily Date</a>';
                }

                //REIMBURSE
                if ($TabDpo == 2) {
                    echo '<a class="nav-link active" id="TabDpo_2Tab" data-toggle="pill" href="#TabDpo_2" role="tab" aria-controls="TabDpo_2" aria-selected="false">Reimburse</a>';
                } else {
                    echo '<a class="nav-link" id="TabDpo_2Tab" data-toggle="pill" href="#TabDpo_2" role="tab" aria-controls="TabDpo_2" aria-selected="false">Reimburse</a>';
                }

                //FINANCE
                /*
                if ($TabDpo == 3) {
                    echo '<a class="nav-link active" id="TabDpo_3Tab" data-toggle="pill" href="#TabDpo_3" role="tab" aria-controls="TabDpo_3" aria-selected="false">Finance</a>';
                } else {
                    echo '<a class="nav-link" id="TabDpo_3Tab" data-toggle="pill" href="#TabDpo_3" role="tab" aria-controls="TabDpo_3" aria-selected="false">Finance</a>';
                }
                */

                //REVISION LIST
                if ($TabDpo == 4) {
                    echo '<a class="nav-link active" id="TabDpo_4Tab" data-toggle="pill" href="#TabDpo_4" role="tab" aria-controls="TabDpo_4" aria-selected="false">Revision List</a>';
                } else {
                    echo '<a class="nav-link" id="TabDpo_4Tab" data-toggle="pill" href="#TabDpo_4" role="tab" aria-controls="TabDpo_4" aria-selected="false">Revision List</a>';
                }

                /*
                //TASK HISTORY
                if ($TabDpo == 5) {
                    echo '<a class="nav-link active" id="TabDpo_5Tab" data-toggle="pill" href="#TabDpo_5" role="tab" aria-controls="TabDpo_5" aria-selected="false">Task History</a>';
                } else {
                    echo '<a class="nav-link" id="TabDpo_5Tab" data-toggle="pill" href="#TabDpo_5" role="tab" aria-controls="TabDpo_5" aria-selected="false">Task History </a>';
                }
                */
                ?>

            </div>
        </div>
        <div class="col-sm">
            <div class="tab-content" id="vert-tabs-tabContent">
                <?php
                //DAILY
                if ($TabDpo == 1) {
                    echo '<div class="tab-pane text-left fade show active" id="TabDpo_1" role="tabpanel" aria-labelledby="TabDpo_1Tab">';
                } else {
                    echo '<div class="tab-pane fade" id="TabDpo_1" role="tabpanel" aria-labelledby="TabDpo_1Tab">';
                }
                include 'Kalender/index.php';
                echo '</div>';

                //REIM
                if ($TabDpo == 2) {
                    echo '<div class="tab-pane text-left fade show active" id="TabDpo_2" role="tabpanel" aria-labelledby="TabDpo_2Tab">';
                } else {
                    echo '<div class="tab-pane fade" id="TabDpo_2" role="tabpanel" aria-labelledby="TabDpo_2Tab">';
                }
                include 'Kalender/Reimburse/index.php';
                echo '</div>';

                //FINANCE
                /*
                if ($TabDpo == 3) {
                    echo '<div class="tab-pane text-left fade show active" id="TabDpo_3" role="tabpanel" aria-labelledby="TabDpo_3Tab">3</div>';
                } else {
                    echo '<div class="tab-pane fade" id="TabDpo_3" role="tabpanel" aria-labelledby="TabDpo_3Tab">3</div>';
                }
                */

                //REVISIBN
                if ($TabDpo == 4) {
                    echo '<div class="tab-pane text-left fade show active" id="TabDpo_4" role="tabpanel" aria-labelledby="TabDpo_4Tab">';
                } else {
                    echo '<div class="tab-pane fade" id="TabDpo_4" role="tabpanel" aria-labelledby="TabDpo_4Tab">';
                }
                include 'Kalender/RevisiHarian/index.php';
                echo '</div>';

                //TASK // cek sudah tidak perlu
                /*
                if ($TabDpo == 5) {
                    echo '<div class="tab-pane text-left fade show active" id="TabDpo_5" role="tabpanel" aria-labelledby="TabDpo_5Tab">5</div>';
                } else {
                    echo '<div class="tab-pane fade" id="TabDpo_5" role="tabpanel" aria-labelledby="TabDpo_5Tab">5</div>';
                }
                */
                ?>

            </div>
        </div>
    </div>

<?php
}
?>