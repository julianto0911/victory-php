<div class="row">
    <div class="col-12 col-sm">
        <div class="card card-primary card-tabs">
            <div class="card-header p-0 pt-1">
                <ul class="nav nav-tabs" id="custom-tabs-two-tab" role="tablist">
                    <?php

                    //MANUAL JOURNLA
                    if ($TabWindow == 1) {
                    ?>
                        <li class="nav-item">
                            <a class="nav-link active" id="custom-tabs-one-home-tab" data-toggle="pill" href="#Tab_1" role="tab" aria-controls="custom-tabs-one-home" aria-selected="true"> Manual Journal</a>
                        </li>
                    <?php
                    } else {
                    ?>
                        <li class="nav-item">
                            <a class="nav-link" id="custom-tabs-one-home-tab" data-toggle="pill" href="#Tab_1" role="tab" aria-controls="custom-tabs-one-home" aria-selected="true"> Manual Journal</a>
                        </li>
                    <?php
                    }

                    ?>
                </ul>
            </div>

            <div class="card-body">
                <div class="tab-content" id="custom-tabs-one-tabContent">
                    <?php
                    //===== MANUAL JOURNLA
                    if ($TabWindow == 1) {
                        echo '<div class="tab-pane fade show active" id="Tab_1" role="tabpanel" aria-labelledby="custom-tabs-one-home-tab">';
                    } else {
                        echo '<div class="tab-pane fade" id="Tab_1" role="tabpanel" aria-labelledby="custom-tabs-one-home-tab">';
                    }
                    //echo 'Inflow index';
                    include 'index_ManualJournal.php';
                    echo '</div>';
                    ?>
                </div>
            </div>
        </div>
    </div>
</div>