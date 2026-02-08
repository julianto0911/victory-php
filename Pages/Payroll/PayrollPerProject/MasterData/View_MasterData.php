<div class="row">
    <div class="col-sm">
        <div class="card card-primary card-tabs">
            <div class="card-header p-0 pt-1">
                <ul class="nav nav-tabs" id="custom-tabs-one-tab" role="tablist">
                    <?php
                    if ($TabWindow == 1) {
                    ?>
                        <li class="nav-item">
                            <a class="nav-link active" id="custom-tabs-one-home-tab" data-toggle="pill" href="#Tab_1" role="tab" aria-controls="custom-tabs-one-home" aria-selected="true">DRAFT DATA</a>
                        </li>
                    <?php
                    } else {
                    ?>
                        <li class="nav-item">
                            <a class="nav-link" id="custom-tabs-one-home-tab" data-toggle="pill" href="#Tab_1" role="tab" aria-controls="custom-tabs-one-home" aria-selected="true">DRAFT DATA</a>
                        </li>
                    <?php
                    }
                    if ($TabWindow == 2) {
                    ?>
                        <li class="nav-item">
                            <a class="nav-link active" id="custom-tabs-one-home-tab" data-toggle="pill" href="#Tab_2" role="tab" aria-controls="custom-tabs-one-home" aria-selected="true">APPROVED DATA</a>
                        </li>
                    <?php
                    } else {
                    ?>
                        <li class="nav-item">
                            <a class="nav-link" id="custom-tabs-one-home-tab" data-toggle="pill" href="#Tab_2" role="tab" aria-controls="custom-tabs-one-home" aria-selected="true">APPROVED DATA</a>
                        </li>
                    <?php
                    }

                    ?>
                </ul>
            </div>

            <div class="card-body">
                <div class="tab-content" id="custom-tabs-one-tabContent">
                    <?php
                    //DEFAULT TAB
                    if ($TabWindow == '') {
                        echo '<div class="tab-pane fade show active" id="" role="tabpanel" aria-labelledby="custom-tabs-one-home-tab">';
                        echo 'Silahkan pilih.';
                        echo '</div>';
                    }

                    if ($TabWindow == '0') {
                        echo '<div class="tab-pane fade show active" id="" role="tabpanel" aria-labelledby="custom-tabs-one-home-tab">';
                        echo 'Silahkan pilih.';
                        echo '</div>';
                    }


                    //TAB DRAFT
                    if ($TabWindow == 1) {
                        echo '<div class="tab-pane fade show active" id="Tab_1" role="tabpanel" aria-labelledby="custom-tabs-one-home-tab">';
                    } else {
                        echo '<div class="tab-pane fade" id="Tab_1" role="tabpanel" aria-labelledby="custom-tabs-one-home-tab">';
                    }

                    include 'View_DraftData.php';
                    echo '</div>';


                    //tab approve
                    if ($TabWindow == 2) {
                        echo '<div class="tab-pane fade show active" id="Tab_2" role="tabpanel" aria-labelledby="custom-tabs-one-home-tab">';
                    } else {
                        echo '<div class="tab-pane fade" id="Tab_2" role="tabpanel" aria-labelledby="custom-tabs-one-home-tab">';
                    }

                    include 'View_PendingData.php';

                    echo '</div>';
                    ?>
                </div>
            </div>
        </div>
    </div>
</div>