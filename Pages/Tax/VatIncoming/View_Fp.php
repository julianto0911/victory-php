<div class="row">
    <div class="col-12 col-sm">
        <div class="card card-success card-tabs">
            <div class="card-header p-0 pt-1">
                <ul class="nav nav-tabs" id="custom-tabs-two-tab" role="tablist">
                    <?php
                    //PAJAK MASUKAN LIST on open
                    if ($TabWindow == 2) {
                    ?>
                        <li class="nav-item">
                            <a class="nav-link active" id="custom-tabs-one-home-tab" data-toggle="pill" href="#Tab_2" role="tab" aria-controls="custom-tabs-one-home" aria-selected="true"> Open VAT</a>
                        </li>
                    <?php
                    } else {
                    ?>
                        <li class="nav-item">
                            <a class="nav-link" id="custom-tabs-one-home-tab" data-toggle="pill" href="#Tab_2" role="tab" aria-controls="custom-tabs-one-home" aria-selected="true"> Open VAT</a>
                        </li>
                    <?php
                    }

                    //PAJAK MASUKAN LIST allocated
                    if ($TabWindow == 3) {
                    ?>
                        <li class="nav-item">
                            <a class="nav-link active" id="custom-tabs-one-home-tab" data-toggle="pill" href="#Tab_3" role="tab" aria-controls="custom-tabs-one-home" aria-selected="true"> Allocated VAT</a>
                        </li>
                    <?php
                    } else {
                    ?>
                        <li class="nav-item">
                            <a class="nav-link" id="custom-tabs-one-home-tab" data-toggle="pill" href="#Tab_3" role="tab" aria-controls="custom-tabs-one-home" aria-selected="true"> Allocated VAT</a>
                        </li>
                    <?php
                    }

                    //PAJAK MASUKAN Completed
                    if ($TabWindow == 4) {
                    ?>
                        <li class="nav-item">
                            <a class="nav-link active" id="custom-tabs-one-home-tab" data-toggle="pill" href="#Tab_4" role="tab" aria-controls="custom-tabs-one-home" aria-selected="true"> Completed</a>
                        </li>
                    <?php
                    } else {
                    ?>
                        <li class="nav-item">
                            <a class="nav-link" id="custom-tabs-one-home-tab" data-toggle="pill" href="#Tab_4" role="tab" aria-controls="custom-tabs-one-home" aria-selected="true"> Completed</a>
                        </li>
                    <?php
                    }

                    ?>
                </ul>
            </div>

            <div class="card-body">
                <div class="tab-content" id="custom-tabs-one-tabContent">
                    <?php
                    //===== PAJAK MASUKAN open
                    if ($TabWindow == 2) {
                        echo '<div class="tab-pane fade show active" id="Tab_2" role="tabpanel" aria-labelledby="custom-tabs-one-home-tab">';
                    } else {
                        echo '<div class="tab-pane fade" id="Tab_2" role="tabpanel" aria-labelledby="custom-tabs-one-home-tab">';
                    }
                    include 'IncomingList/indexHd.php';
                    echo '</div>';


                    //===== PAJAK MASUKAN allocated
                    if ($TabWindow == 3) {
                        echo '<div class="tab-pane fade show active" id="Tab_3" role="tabpanel" aria-labelledby="custom-tabs-one-home-tab">';
                    } else {
                        echo '<div class="tab-pane fade" id="Tab_3" role="tabpanel" aria-labelledby="custom-tabs-one-home-tab">';
                    }
                    include 'IncomingList/indexAlloHd.php';
                    echo '</div>';


                    //===== PAJAK MASUKAN Completed
                    if ($TabWindow == 4) {
                        echo '<div class="tab-pane fade show active" id="Tab_4" role="tabpanel" aria-labelledby="custom-tabs-one-home-tab">';
                    } else {
                        echo '<div class="tab-pane fade" id="Tab_4" role="tabpanel" aria-labelledby="custom-tabs-one-home-tab">';
                    }
                    include 'IncomingList/index_CompletedHd.php';
                    echo '</div>';
                    ?>
                </div>
            </div>
        </div>
    </div>
</div>