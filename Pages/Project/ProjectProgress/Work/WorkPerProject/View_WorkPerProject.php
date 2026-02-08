<!doctype html>
<html>

<head>
    <meta charset="utf-8">
    <title>Untitled Document</title>
</head>

<body>
<!-- ACCORDION -->
    <div class="row">
        <div class='col-md-12'>
                <div class="card card-primary card-tabs">
                    <!-- tab atas -->
                    <div class="card-header p-0 pt-1">
                        <ul class="nav nav-tabs" id="custom-tabs-one-tab" role="tablist">
                            <?php
                                if($TabWindow == 3){
                                    ?>
                                        <li class="nav-item">
                                            <a class="nav-link active" id="custom-tabs-one-profile-tab" data-toggle="pill" href="#Tab_3" role="tab" aria-controls="custom-tabs-one-profile" aria-selected="false">TIMELINE</a>
                                        </li>
                                    <?php
                                }
                                else{
                                    ?>
                                        <li class="nav-item">
                                            <a class="nav-link" id="custom-tabs-one-profile-tab" data-toggle="pill" href="#Tab_3" role="tab" aria-controls="custom-tabs-one-profile" aria-selected="false">TIMELINE</a>
                                        </li>
                                    <?php
                                }
                                
                                if($TabWindow == 1){
                                    ?>
                                        <li class="nav-item">
                                            <a class="nav-link active" id="custom-tabs-one-home-tab" data-toggle="pill" href="#Tab_1" role="tab" aria-controls="custom-tabs-one-home" aria-selected="true">INTERNAL PROGRESS</a>
                                        </li>
                                    <?php
                                }
                                else {
                                    ?>
                                        <li class="nav-item">
                                            <a class="nav-link" id="custom-tabs-one-home-tab" data-toggle="pill" href="#Tab_1" role="tab" aria-controls="custom-tabs-one-home" aria-selected="true">INTERNAL PROGRESS</a>
                                        </li>
                                    <?php
                                }

                                if($TabWindow == 2){
                                    ?>
                                        <li class="nav-item">
                                            <a class="nav-link active" id="custom-tabs-one-profile-tab" data-toggle="pill" href="#Tab_2" role="tab" aria-controls="custom-tabs-one-profile" aria-selected="false">PENGAJUAN PROGRESS</a>
                                        </li>
                                    <?php
                                }
                                else{
                                    ?>
                                        <li class="nav-item">
                                            <a class="nav-link" id="custom-tabs-one-profile-tab" data-toggle="pill" href="#Tab_2" role="tab" aria-controls="custom-tabs-one-profile" aria-selected="false">PENGAJUAN PROGRESS</a>
                                        </li>
                                    <?php
                                }

                                if($TabWindow == 4){
                                    ?>
                                        <li class="nav-item">
                                            <a class="nav-link active" id="custom-tabs-one-profile-tab" data-toggle="pill" href="#Tab_4" role="tab" aria-controls="custom-tabs-one-profile" aria-selected="false">REALISASI PROGRESS</a>
                                        </li>
                                    <?php
                                }
                                else{
                                    ?>
                                        <li class="nav-item">
                                            <a class="nav-link" id="custom-tabs-one-profile-tab" data-toggle="pill" href="#Tab_4" role="tab" aria-controls="custom-tabs-one-profile" aria-selected="false">REALISASI PROGRESS</a>
                                        </li>
                                    <?php
                                }

                                
                            ?>
                        </ul>
                    </div>

                    <!-- isi bawah -->
                    <div class="card-body">
                        <div class="tab-content" id="custom-tabs-one-tabContent">
                            <?php
                                //DEFAULT TAB
                                    if($TabWindow ==''){
                                        ?>
                                            <div class="tab-pane fade show active" id="" role="tabpanel" aria-labelledby="custom-tabs-one-home-tab">
                                                Silahkan pilih account header untuk membuka detail.
                                            </div>
                                        <?php
                                    }
                                    if($TabWindow =='0'){
                                        ?>
                                            <div class="tab-pane fade show active" id="" role="tabpanel" aria-labelledby="custom-tabs-one-home-tab">
                                                Silahkan pilih account header untuk membuka detail.
                                            </div>
                                        <?php
                                    }

                                //TAB TIMELINE
                                    if($TabWindow == 3){
                                        ?>
                                            <div class="tab-pane fade show active" id="Tab_3" role="tabpanel" aria-labelledby="custom-tabs-one-home-tab">
                                        <?php
                                    } 
                                    else {
                                        ?>
                                            <div class="tab-pane fade" id="Tab_3" role="tabpanel" aria-labelledby="custom-tabs-one-home-tab">
                                        <?php
                                    }  

                                        // DETAIL TIMELINE
                                        include 'Timeline/index.php';
                                        ?>  
                                        </div>
                                    <?php

                                


                                //TAB INTERNAL PROGRESS
                                    if($TabWindow == 1){
                                        ?>
                                            <div class="tab-pane fade show active" id="Tab_1" role="tabpanel" aria-labelledby="custom-tabs-one-home-tab">
                                        <?php
                                    } 
                                    else {
                                        ?>
                                            <div class="tab-pane fade" id="Tab_1" role="tabpanel" aria-labelledby="custom-tabs-one-home-tab">
                                        <?php
                                    }  

                                        include 'Pengajuan/index.php';
                                        ?>  
                                        </div>
                                    <?php

                                //PENGAJUAN
                                    if($TabWindow == 2){
                                        ?>
                                            <div class="tab-pane fade show active" id="Tab_2" role="tabpanel" aria-labelledby="custom-tabs-one-home-tab">
                                        <?php
                                    } 
                                    else {
                                        ?>
                                            <div class="tab-pane fade" id="Tab_2" role="tabpanel" aria-labelledby="custom-tabs-one-home-tab">
                                        <?php
                                    }  
                                        include 'PengajuanKeOwner/index.php';
                                        ?>     
                                        </div>
                                    <?php

                                //REALISASI
                                    if($TabWindow == 4){
                                        ?>
                                            <div class="tab-pane fade show active" id="Tab_4" role="tabpanel" aria-labelledby="custom-tabs-one-home-tab">
                                        <?php
                                    } 
                                    else {
                                        ?>
                                            <div class="tab-pane fade" id="Tab_4" role="tabpanel" aria-labelledby="custom-tabs-one-home-tab">
                                        <?php
                                    }  
                                        include 'Realisasi/index.php';
                                        ?>     
                                        </div>
                                    
                        </div>
                    </div>
                </div>
        </div>
    </div>
</body>
</html>