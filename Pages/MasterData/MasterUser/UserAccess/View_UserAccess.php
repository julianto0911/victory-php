<div class="row">
<?php 
    function getMenuAkses($akses, $id_menu){
        foreach($akses as $a){
            if($a['id_menu'] == $id_menu){
                return $a;
            }
        }
        
        return null;
    }


    //mengambil sys_menu_hd
    $noAtas = 1;
    
    foreach($menu_hd as $hd){ 
        $IdMenuHd = $hd['id_menu_hd'];
        $NmMenuHd = $hd['nm_menu_hd'];


        ?>
            <div class="col-sm-12">
                <div class="row">
                    <div class="col-sm">
                        <div class="card card-outline card-info collapsed-card">
                            <div class="card-header">
                                <h3 class="card-title text-info text-sm"><?php echo strtoupper($NmMenuHd); ?></h3>

                                <div class="card-tools">
                                    <button type="button" class="btn btn-tool" data-card-widget="maximize">
                                        <i class="fas fa-expand fa-xs"></i>
                                    </button>
                                    <button type="button" class="btn btn-tool" data-card-widget="collapse">
                                        <i class="fas fa-plus fa-xs"></i>
                                    </button>
                                    <button type="button" class="btn btn-tool" data-card-widget="remove">
                                        <i class="fas fa-times fa-xs"></i>
                                    </button>
                                </div>
                            </div>

                            <div class="card-body">
                                <table id="example-<?php echo $noAtas; ?>" class="table table-sm table-hover" style="width: 100%;">
                                    <thead>
                                        <tr>
                                            <th>ID</th>
                                            <th>Menu</th>
                                            <th class="text-primary text-center">ACCESS</th>
                                            <th class="text-warning text-center">INPUT</th>
                                            <th class="text-purple text-center">POST</th>
                                            <th class="text-success text-center">APPROVE</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        
                                        <?php
                                            //mengambil detail menu
                                            foreach($menu as $m){
                                                if($m['id_menu_hd'] != $IdMenuHd){
                                                    continue; //skip
                                                } 

                                                $IdMenu     = $m['id_menu'];
                                                $NmMenu     = $m['nm_menu'];
                                                $KetSysMenu = $m['ket_sys_menu'];


                                                //mengambil akess tiap user
                                                $menuAkses = getMenuAkses($akses, $IdMenu);  
                                                
                                                $Access_Check = $IdMenu.'_n';
                                                $Input_Check = $IdMenu.'_n';
                                                $Post_Check = $IdMenu.'_n';
                                                $Approve_Check = $IdMenu.'_n';

                                                if($menuAkses != null){
                                                    $Access_Check = $menuAkses['access'];
                                                    $Input_Check = $menuAkses['input'];
                                                    $Post_Check = $menuAkses['post'];
                                                    $Approve_Check = $menuAkses['approve'];
                                                }

                                                ?>  
                                                    <tr>
                                                        <td>
                                                            <?php echo $IdMenu; ?>
                                                            <input type="text" value="<?php echo $IdMenu; ?>" id="IdMenu_View-<?php echo $IdMenu; ?>" hidden>
                                                        </td>
                                                        <td class="col-sm-6">
                                                            <?php echo $NmMenu; ?><br>
                                                            <quote class="text-muted"><?php echo $KetSysMenu; ?></quote>
                                                        </td>

                                                        <!-- ACCESS -->
                                                            <td class="text-center">
                                                                <div class="row">
                                                                    <div class="col-sm">
                                                                        <div class="form-group">
                                                                            <div class="custom-control custom-switch custom-switch-off-danger custom-switch-on-primary">
                                                                                <?php
                                                                                    if($Access_Check == $IdMenu.'_y'){
                                                                                        ?>
                                                                                            <input type="checkbox" class="custom-control-input" id="Switch_Access-<?php echo $IdMenu; ?>" checked>
                                                                                        <?php
                                                                                    }
                                                                                    else {
                                                                                        ?>
                                                                                            <input type="checkbox" class="custom-control-input" id="Switch_Access-<?php echo $IdMenu; ?>">
                                                                                        <?php
                                                                                    }
                                                                                ?>
                                                                                <label class="custom-control-label" for="Switch_Access-<?php echo $IdMenu; ?>"></label>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <span id="Note_Access-<?php echo $IdMenu; ?>"></span> 
                                                                <img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" height='30px' width='60px' id="loaderIcon-Access-<?php echo $IdMenu; ?>" style="display:none" />
                                                            </td>

                                                            <script type="text/javascript">
                                                                $(document).ready(function() {
                                                                    $("#Switch_Access-<?php echo $IdMenu; ?>").on('change', function() {
                                                                        var IdMenu_Access =  $('#IdMenu_View-<?php echo $IdMenu; ?>').val();
                                                                        var UserId_Header_Access =  $('#UserId_Header_View').val();

                                                                        if ($(this).is(':checked')) {
                                                                            var NilaiValidasi_Access =1;
                                                                        }
                                                                        else {
                                                                            var NilaiValidasi_Access =0;
                                                                        }

                                                                        $("#loaderIcon-Access-<?php echo $IdMenu; ?>").show();

                                                                        $.ajax({
                                                                            type: 'POST',
                                                                            url: 'Pages/MasterData/MasterUser/UserAccess/Save_Akses.php',
                                                                            data: 'NilaiValidasi_Access=' + NilaiValidasi_Access + '&IdMenu_Access=' + IdMenu_Access + '&UserId_Header_Access=' + UserId_Header_Access,
                                                                            success: function(data) {

                                                                                $("#Note_Access-<?php echo $IdMenu; ?>").html(data);
                                                                                $("#loaderIcon-Access-<?php echo $IdMenu; ?>").hide();
                                                                            }
                                                                        });
                                                                    });
                                                                });
                                                            </script>

                                                        <!-- INPUT -->
                                                            <td class="text-center">
                                                                <div class="row">
                                                                    <div class="col-sm">
                                                                        <div class="form-group">
                                                                            <div class="custom-control custom-switch custom-switch-off-danger custom-switch-on-warning">
                                                                                <?php
                                                                                    if($Input_Check == $IdMenu.'_y'){
                                                                                        ?>
                                                                                            <input type="checkbox" class="custom-control-input" id="Switch_Input-<?php echo $IdMenu; ?>" checked>
                                                                                        <?php
                                                                                    }
                                                                                    else{
                                                                                        ?>
                                                                                            <input type="checkbox" class="custom-control-input" id="Switch_Input-<?php echo $IdMenu; ?>">
                                                                                        <?php
                                                                                    }
                                                                                ?>                                                                                
                                                                                <label class="custom-control-label" for="Switch_Input-<?php echo $IdMenu; ?>"></label>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <span id="Note_Input-<?php echo $IdMenu; ?>"></span> 
                                                                <img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" height='30px' width='60px' id="loaderIcon-Input-<?php echo $IdMenu; ?>" style="display:none" />
                                                            </td>

                                                            <script type="text/javascript">
                                                                $(document).ready(function() {
                                                                    $("#Switch_Input-<?php echo $IdMenu; ?>").on('change', function() {
                                                                        var IdMenu_Access =  $('#IdMenu_View-<?php echo $IdMenu; ?>').val();
                                                                        var UserId_Header_Access =  $('#UserId_Header_View').val();

                                                                        if ($(this).is(':checked')) {
                                                                            var NilaiValidasi_Access =1;
                                                                        }
                                                                        else {
                                                                            var NilaiValidasi_Access =0;
                                                                        }

                                                                        $("#loaderIcon-Input-<?php echo $IdMenu; ?>").show();

                                                                        $.ajax({
                                                                            type: 'POST',
                                                                            url: 'Pages/MasterData/MasterUser/UserAccess/Save_Input.php',
                                                                            data: 'NilaiValidasi_Access=' + NilaiValidasi_Access + '&IdMenu_Access=' + IdMenu_Access + '&UserId_Header_Access=' + UserId_Header_Access,
                                                                            success: function(data) {

                                                                                $("#Note_Input-<?php echo $IdMenu; ?>").html(data);
                                                                                $("#loaderIcon-Input-<?php echo $IdMenu; ?>").hide();
                                                                            }
                                                                        });
                                                                    });
                                                                });
                                                            </script>

                                                        <!-- POSTING -->
                                                            <td class="text-center">
                                                                <div class="row">
                                                                    <div class="col-sm">
                                                                        <div class="form-group">
                                                                            <div class="custom-control custom-switch custom-switch-off-danger custom-switch-on-purple">
                                                                                <?php
                                                                                    if($Post_Check == $IdMenu.'_y'){
                                                                                        ?>
                                                                                            <input type="checkbox" class="custom-control-input" id="Switch_Posting-<?php echo $IdMenu; ?>" checked>
                                                                                        <?php
                                                                                    }
                                                                                    else {
                                                                                        ?>
                                                                                            <input type="checkbox" class="custom-control-input" id="Switch_Posting-<?php echo $IdMenu; ?>">
                                                                                        <?php
                                                                                    }
                                                                                ?>
                                                                                <label class="custom-control-label" for="Switch_Posting-<?php echo $IdMenu; ?>"></label>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <span id="Note_Posting-<?php echo $IdMenu; ?>"></span> 
                                                                <img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" height='30px' width='60px' id="loaderIcon-Posting-<?php echo $IdMenu; ?>" style="display:none" />
                                                            </td>

                                                            <script type="text/javascript">
                                                                $(document).ready(function() {
                                                                    $("#Switch_Posting-<?php echo $IdMenu; ?>").on('change', function() {
                                                                        var IdMenu_Access =  $('#IdMenu_View-<?php echo $IdMenu; ?>').val();
                                                                        var UserId_Header_Access =  $('#UserId_Header_View').val();

                                                                        if ($(this).is(':checked')) {
                                                                            var NilaiValidasi_Access =1;
                                                                        }
                                                                        else {
                                                                            var NilaiValidasi_Access =0;
                                                                        }

                                                                        $("#loaderIcon-Posting-<?php echo $IdMenu; ?>").show();

                                                                        $.ajax({
                                                                            type: 'POST',
                                                                            url: 'Pages/MasterData/MasterUser/UserAccess/Save_Posting.php',
                                                                            data: 'NilaiValidasi_Access=' + NilaiValidasi_Access + '&IdMenu_Access=' + IdMenu_Access + '&UserId_Header_Access=' + UserId_Header_Access,
                                                                            success: function(data) {

                                                                                $("#Note_Posting-<?php echo $IdMenu; ?>").html(data);
                                                                                $("#loaderIcon-Posting-<?php echo $IdMenu; ?>").hide();
                                                                            }
                                                                        });
                                                                    });
                                                                });
                                                            </script>

                                                        <!-- APPROVE -->
                                                            <td class="text-center">
                                                                <div class="row">
                                                                    <div class="col-sm">
                                                                        <div class="form-group">
                                                                            <div class="custom-control custom-switch custom-switch-off-danger custom-switch-on-success">
                                                                                <?php
                                                                                    if($Approve_Check == $IdMenu.'_y'){
                                                                                        ?>
                                                                                            <input type="checkbox" class="custom-control-input" id="Switch_Approve-<?php echo $IdMenu; ?>" checked>
                                                                                        <?php
                                                                                    }
                                                                                    else {
                                                                                        ?>
                                                                                            <input type="checkbox" class="custom-control-input" id="Switch_Approve-<?php echo $IdMenu; ?>">
                                                                                        <?php
                                                                                    }
                                                                                ?>
                                                                                
                                                                                <label class="custom-control-label" for="Switch_Approve-<?php echo $IdMenu; ?>"></label>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <span id="Note_Approve-<?php echo $IdMenu; ?>"></span> 
                                                                <img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" height='30px' width='60px' id="loaderIcon-Approve-<?php echo $IdMenu; ?>" style="display:none" />
                                                            </td>

                                                            <script type="text/javascript">
                                                                $(document).ready(function() {
                                                                    $("#Switch_Approve-<?php echo $IdMenu; ?>").on('change', function() {
                                                                        var IdMenu_Access =  $('#IdMenu_View-<?php echo $IdMenu; ?>').val();
                                                                        var UserId_Header_Access =  $('#UserId_Header_View').val();

                                                                        if ($(this).is(':checked')) {
                                                                            var NilaiValidasi_Access =1;
                                                                        }
                                                                        else {
                                                                            var NilaiValidasi_Access =0;
                                                                        }

                                                                        $("#loaderIcon-Approve-<?php echo $IdMenu; ?>").show();

                                                                        $.ajax({
                                                                            type: 'POST',
                                                                            url: 'Pages/MasterData/MasterUser/UserAccess/Save_Approve.php',
                                                                            data: 'NilaiValidasi_Access=' + NilaiValidasi_Access + '&IdMenu_Access=' + IdMenu_Access + '&UserId_Header_Access=' + UserId_Header_Access,
                                                                            success: function(data) {

                                                                                $("#Note_Approve-<?php echo $IdMenu; ?>").html(data);
                                                                                $("#loaderIcon-Approve-<?php echo $IdMenu; ?>").hide();
                                                                            }
                                                                        });
                                                                    });
                                                                });
                                                            </script>

                                                        
                                                    </tr>
                                                <?php
                                            }
                                        ?>       
                                        
                                        
                                    </tbody>
                                    
                               </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- table properties -->
            <script>
                $(function() {
                    $('#example-<?php echo $noAtas; ?>').DataTable({
                        "paging": false,
                        "lengthChange": true,
                        "searching": true,
                        "ordering": true,
                        "info": false,
                        "autoWidth": true,
                        "responsive": true,
                        "order": [ 0, "asc" ]
                    });
                });
            </script> 

        <?php
        $noAtas++;
        
    }
?>
</div>

