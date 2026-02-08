<div class="row">
    <div class="col-12 col-sm">
        <div class="card card-warning card-tabs">
            <div class="card-header p-0 pt-1">
                <ul class="nav nav-tabs" id="custom-tabs-two-tab" role="tablist">
                    <?php
                    //HISTORY LIST
                    if ($TabWindow == 1) {
                        echo '<li class="nav-item">';
                        echo '<a class="nav-link active" id="custom-tabs-one-home-tab" data-toggle="pill" href="#Tab_1" role="tab" aria-controls="custom-tabs-one-home" aria-selected="true"> Resume</a>';
                        echo '</li>';
                    } else {
                        echo '<li class="nav-item">';
                        echo '<a class="nav-link" id="custom-tabs-one-home-tab" data-toggle="pill" href="#Tab_1" role="tab" aria-controls="custom-tabs-one-home" aria-selected="true"> Resume</a>';
                        echo '</li>';
                    }

                    //TRANSACTION LIST
                    if ($TabWindow == 2) {
                        echo '<li class="nav-item">';
                        echo '<a class="nav-link active" id="custom-tabs-one-home-tab" data-toggle="pill" href="#Tab_2" role="tab" aria-controls="custom-tabs-one-home" aria-selected="true"> Transaction List</a>';
                        echo '</li>';
                    } else {
                        echo '<li class="nav-item">';
                        echo '<a class="nav-link" id="custom-tabs-one-home-tab" data-toggle="pill" href="#Tab_2" role="tab" aria-controls="custom-tabs-one-home" aria-selected="true"> Transaction List</a>';
                        echo '</li>';
                    }
                    ?>
                </ul>
            </div>

            <div class="card-body">
                <div class="tab-content" id="custom-tabs-one-tabContent">
                    <?php
                    //===== History List
                    if ($TabWindow == 1) {
                        echo '<div class="tab-pane fade show active" id="Tab_1" role="tabpanel" aria-labelledby="custom-tabs-one-home-tab">';
                    } else {
                        echo '<div class="tab-pane fade" id="Tab_1" role="tabpanel" aria-labelledby="custom-tabs-one-home-tab">';
                    }
                    //include 'TransactionList/index.php';
                    echo 'history';
                    echo '</div>';

                    //===== Transaction List
                    if ($TabWindow == 2) {
                        echo '<div class="tab-pane fade show active" id="Tab_2" role="tabpanel" aria-labelledby="custom-tabs-one-home-tab">';
                    } else {
                        echo '<div class="tab-pane fade" id="Tab_2" role="tabpanel" aria-labelledby="custom-tabs-one-home-tab">';
                    }
                    include 'TransactionList/index.php';
                    echo '</div>';
                    ?>
                </div>
            </div>
        </div>
    </div>
</div>