<?php



//echo 'TabWindow = '.$TabWindow;
?>

<!-- DETAIL -->
<div class="row">
    <div class='col-md-12'>
        <div class="card card-primary card-tabs">
            <div class="card-header p-0 pt-1">
                <ul class="nav nav-tabs" id="custom-tabs-one-tab" role="tablist">
                    <?php
                    if ($TabWindow == 1) {
                    ?>
                        <li class="nav-item">
                            <a class="nav-link active" id="custom-tabs-one-home-tab" data-toggle="pill" href="#Tab_1" role="tab" aria-controls="custom-tabs-one-home" aria-selected="true">DRAFT</a>
                        </li>
                    <?php
                    } else {
                    ?>
                        <li class="nav-item">
                            <a class="nav-link" id="custom-tabs-one-home-tab" data-toggle="pill" href="#Tab_1" role="tab" aria-controls="custom-tabs-one-home" aria-selected="true">DRAFT</a>
                        </li>
                    <?php
                    }
                    if ($TabWindow == 2) {
                    ?>
                        <li class="nav-item">
                            <a class="nav-link active" id="custom-tabs-one-home-tab" data-toggle="pill" href="#Tab_2" role="tab" aria-controls="custom-tabs-one-home" aria-selected="true">FINAL SPK</a>
                        </li>
                    <?php
                    } else {
                    ?>
                        <li class="nav-item">
                            <a class="nav-link" id="custom-tabs-one-home-tab" data-toggle="pill" href="#Tab_2" role="tab" aria-controls="custom-tabs-one-home" aria-selected="true">FINAL SPK</a>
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
                        ?>
                            <div class="tab-pane fade show active" id="" role="tabpanel" aria-labelledby="custom-tabs-one-home-tab">
                                Silahkan pilih DRAFT atau FINAL SPK.
                            </div>
                        <?php
                    }
                    if ($TabWindow == '0') {
                        ?>
                            <div class="tab-pane fade show active" id="" role="tabpanel" aria-labelledby="custom-tabs-one-home-tab">
                                Silahkan pilih account header untuk membuka detail.
                            </div>
                        <?php
                    }

                    //TAB DRAFT
                        if ($TabWindow == 1) {
                            ?>
                                <div class="tab-pane fade show active" id="Tab_1" role="tabpanel" aria-labelledby="custom-tabs-one-home-tab">
                            <?php
                        } 
                        else {
                            ?>
                                <div class="tab-pane fade" id="Tab_1" role="tabpanel" aria-labelledby="custom-tabs-one-home-tab">
                            <?php
                        }

                        include 'Draft/index.php';
                        ?>

                    </div>
                            
                        <?php

                    //TAB UPAH
                            if ($TabWindow == 2) {
                                ?>
                                    <div class="tab-pane fade show active" id="Tab_2" role="tabpanel" aria-labelledby="custom-tabs-one-home-tab">
                                <?php
                            } 
                            else {
                                ?>
                                    <div class="tab-pane fade" id="Tab_2" role="tabpanel" aria-labelledby="custom-tabs-one-home-tab">
                                <?php
                            }
                            
                            include 'Final/index.php';
                            ?>
                    </div>
                </div>



            </div>
        </div>
    </div>
</div>