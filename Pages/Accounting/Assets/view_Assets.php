<div class="row">
    <div class="col-12 col-sm">
        <div class="card card-primary card-tabs">
            <div class="card-header p-0 pt-1">
                <ul class="nav nav-tabs" id="custom-tabs-two-tab" role="tablist">
                    <?php
                    //ASSET GROUP
                    if ($TabWindow == 1) {
                    ?>
                        <li class="nav-item">
                            <a class="nav-link active" id="custom-tabs-one-home-tab" data-toggle="pill" href="#Tab_1" role="tab" aria-controls="custom-tabs-one-home" aria-selected="true"> Asset Groups</a>
                        </li>
                    <?php
                    } else {
                    ?>
                        <li class="nav-item">
                            <a class="nav-link" id="custom-tabs-one-home-tab" data-toggle="pill" href="#Tab_1" role="tab" aria-controls="custom-tabs-one-home" aria-selected="true"> Asset Groups</a>
                        </li>
                    <?php
                    }

                    //DEPRECIATION LIST
                    if ($TabWindow == 2) {
                    ?>
                        <li class="nav-item">
                            <a class="nav-link active" id="custom-tabs-one-home-tab" data-toggle="pill" href="#Tab_2" role="tab" aria-controls="custom-tabs-one-home" aria-selected="true"> Depreciation List</a>
                        </li>
                    <?php
                    } else {
                    ?>
                        <li class="nav-item">
                            <a class="nav-link" id="custom-tabs-one-home-tab" data-toggle="pill" href="#Tab_2" role="tab" aria-controls="custom-tabs-one-home" aria-selected="true"> Depreciation List</a>
                        </li>
                    <?php
                    }

                    //JOURNAL ASSETS
                    if ($TabWindow == 3) {
                    ?>
                        <li class="nav-item">
                            <a class="nav-link active" id="custom-tabs-one-home-tab" data-toggle="pill" href="#Tab_3" role="tab" aria-controls="custom-tabs-one-home" aria-selected="true"> Asset Journals</a>
                        </li>
                    <?php
                    } else {
                    ?>
                        <li class="nav-item">
                            <a class="nav-link" id="custom-tabs-one-home-tab" data-toggle="pill" href="#Tab_3" role="tab" aria-controls="custom-tabs-one-home" aria-selected="true"> Asset Journals</a>
                        </li>
                    <?php
                    }




                    ?>
                </ul>
            </div>

            <div class="card-body">
                <div class="tab-content" id="custom-tabs-one-tabContent">
                    <?php
                    //ASSET GROUP
                    if ($TabWindow == 1) {
                        echo '<div class="tab-pane fade show active" id="Tab_1" role="tabpanel" aria-labelledby="custom-tabs-one-home-tab">';
                    } else {
                        echo '<div class="tab-pane fade" id="Tab_1" role="tabpanel" aria-labelledby="custom-tabs-one-home-tab">';
                    }
                    include 'AssetGroup/index.php';
                    echo '</div>';


                    //ASSET GROUP
                    if ($TabWindow == 2) {
                        echo '<div class="tab-pane fade show active" id="Tab_2" role="tabpanel" aria-labelledby="custom-tabs-one-home-tab">';
                    } else {
                        echo '<div class="tab-pane fade" id="Tab_2" role="tabpanel" aria-labelledby="custom-tabs-one-home-tab">';
                    }
                    include 'Depreciations/index.php';
                    echo '</div>';



                    //ASSETS JOURNAL
                    if ($TabWindow == 3) {
                        echo '<div class="tab-pane fade show active" id="Tab_3" role="tabpanel" aria-labelledby="custom-tabs-one-home-tab">';
                    } else {
                        echo '<div class="tab-pane fade" id="Tab_3" role="tabpanel" aria-labelledby="custom-tabs-one-home-tab">';
                    }
                    include 'AssetJournal/index.php';
                    echo '</div>';
                    ?>
                </div>
            </div>
        </div>
    </div>
</div>