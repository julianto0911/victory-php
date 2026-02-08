<?php  ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notification Dashboard</title>
    <script src="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/jquery/jquery.min.js"></script>
</head>
<body>
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm">
                    <h5>NOTIFICATION
                        <small class="text-muted">Center</small>
                    </h5>
                </div>
                <div class="col-sm">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="media?page=dashboard" style='text-decoration: none; color:aqua'>Dashboard</a></li>
                        <li class="breadcrumb-item active">Notification Center</li>
                    </ol>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">

            <div class="row">
                <div class="col-sm">
                    <br>
                    <h3 class="text-center">Please access this page with your mobile phone browser.</h3>
                    <p class="text-center text-warning">You can click a telegram account if you are the member of any project</p>
                </div>
            </div>

            <br>

            <div class="row">
                <div class="col-12">
                    <div class="form-group">
                        <a href="https://t.me/+MbqFsUSjyc05ZWJl" class="btn btn-info btn-block btn-sm" target="_blank"> MAIN CHANNEL</a>
                    </div>
                </div>
                
                    <?php
                        $q1 = mysqli_query($koneksi,"SELECT
                                                        tr_project.IdProject AS IdProjectTele,
                                                        tr_project.NmProject AS NmProjectTele
                                                    FROM
                                                        tr_project
                                                    WHERE
                                                        tr_project.StatusProject = 'a'
                                                    ");
                        while($data_q1 = mysqli_fetch_assoc($q1)){
                            $IdProjectTele = $data_q1['IdProjectTele'];
                            $NmProjectTele = $data_q1['NmProjectTele'];

                            $q2 = mysqli_query($koneksi,"SELECT
                                                            TelegramNotif,
                                                            ChannelLink
                                                        FROM
                                                            tr_project_setting
                                                        WHERE
                                                            IdProject = '".$IdProjectTele."'
                                                        ");
                            $data_q2 = mysqli_fetch_assoc($q2);
                            $TelegramNotif = $data_q2['TelegramNotif'];
                            $ChannelLink  = $data_q2['ChannelLink'];


                            ?>
                                                                
                                    <div class="col-12 col-sm-6 col-md-4">
                                        <div class="form-group">
                                            <?php
                                                if($TelegramNotif == 'y' and $ChannelLink != '' AND $IdProjectTele !=1 ){
                                                    ?>
                                                        <a href="<?php echo $ChannelLink; ?>" class="btn btn-info btn-block btn-sm" target="_blank"> <?php echo '#'.$IdProjectTele.' - '.strtoupper($NmProjectTele); ?></a>
                                                    <?php
                                                }
                                                else {
                                                    ?>
                                                        <a class="btn btn-danger btn-block btn-sm disabled"> <?php echo '#'.$IdProjectTele.' - '.strtoupper($NmProjectTele); ?></a>
                                                    <?php
                                                }
                                            ?>
                                        </div>
                                    </div>
                                
                            <?php
                        }
                    ?>
            </div>
        </div>
    </section>  
</body>
</html>