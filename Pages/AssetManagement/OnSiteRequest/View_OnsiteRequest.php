<div class="row">
    <div class="col-12 col-sm">
        <div class="card card-primary card-tabs">
            <div class="card-header p-0 pt-1">
                <ul class="nav nav-tabs" id="custom-tabs-two-tab" role="tablist">
                    <?php
                    //wwaiting
                    if ($TabWindow == 1) {
                        echo '
                            <li class="nav-item">
                                <a class="nav-link active" id="custom-tabs-one-home-tab" data-toggle="pill" href="#Tab_1" role="tab" aria-controls="custom-tabs-one-home" aria-selected="true"><i class="fa-solid fa-square-plus text-success"></i> Waiting</a>
                            </li>
                            ';
                    } else {
                        echo '
                            <li class="nav-item">
                                <a class="nav-link" id="custom-tabs-one-home-tab" data-toggle="pill" href="#Tab_1" role="tab" aria-controls="custom-tabs-one-home" aria-selected="true"><i class="fa-solid fa-square-plus text-success"></i> Waiting</a>
                            </li>
                            ';
                    }


                    //Completed
                    if ($TabWindow == 2) {
                        echo '
                            <li class="nav-item">
                                <a class="nav-link active" id="custom-tabs-one-home-tab" data-toggle="pill" href="#Tab_2" role="tab" aria-controls="custom-tabs-one-home" aria-selected="true"><i class="fa-solid fa-square-minus text-danger"></i> Completed</a>
                            </li>
                            ';
                    } else {
                        echo '
                            <li class="nav-item">
                                <a class="nav-link" id="custom-tabs-one-home-tab" data-toggle="pill" href="#Tab_2" role="tab" aria-controls="custom-tabs-one-home" aria-selected="true"><i class="fa-solid fa-square-minus text-danger"></i> Completed</a>
                            </li>
                            ';
                    }
                    ?>
                </ul>
            </div>

            <div class="card-body">
                <div class="tab-content" id="custom-tabs-one-tabContent">
                    <?php
                    //===== waiting
                    if ($TabWindow == 1) {
                        echo '<div class="tab-pane fade show active" id="Tab_1" role="tabpanel" aria-labelledby="custom-tabs-one-home-tab">';
                    } else {
                        echo '<div class="tab-pane fade" id="Tab_1" role="tabpanel" aria-labelledby="custom-tabs-one-home-tab">';
                    }
                    include 'View_Tab1.php';
                    echo '</div>';

                    //===== complete
                    if ($TabWindow == 2) {
                        echo '<div class="tab-pane fade show active" id="Tab_2" role="tabpanel" aria-labelledby="custom-tabs-one-home-tab">';
                    } else {
                        echo '<div class="tab-pane fade" id="Tab_2" role="tabpanel" aria-labelledby="custom-tabs-one-home-tab">';
                    }
                    //echo 'oUTFLOW index';
                    //include 'Outflow/index.php';
                    include 'View_Tab2.php';
                    echo '</div>';

                    ?>
                </div>
            </div>
        </div>
    </div>
</div>