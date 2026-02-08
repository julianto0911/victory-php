<?php
    if(!in_array('78_y',$ValidasiAccess)){
        ?>
            <div class="error-content text-center">
                <br><br>
                <h3><i class="fas fa-exclamation-triangle text-warning"></i> Oops! You Do Not Have Permission To Access This Page</h3>            
                <p>If you are team member of any project, Please contact your team leader immediately.</p>
            </div>  
        <?php
    }
    else {
        $IdDivPages = 5; //tax


        ?>
            <!DOCTYPE html>
            <html lang="en">
            <head>
                <meta charset="UTF-8">
                <meta name="viewport" content="width=device-width, initial-scale=1.0">
                <title>Tax | Dashboard</title>
            </head>
            <body>
                <section class="content-header">
                    <div class="container-fluid">
                        <div class="row mb-2">
                            <div class="col-sm">
                                <h5>TAX
                                    <small class="text-muted">Dashboard</small>
                                </h5>
                            </div>
                            <div class="col-sm">
                                <ol class="breadcrumb float-sm-right">
                                    <li class="breadcrumb-item"><a href="#" style='text-decoration: none; color:white'>Task</a></li>
                                    <li class="breadcrumb-item active">Dashboard</li>
                                </ol>
                            </div>
                        </div>

                        <div id="pesan-sukses" class="callout callout-success"></div>

                        <div id="view"><?php include "ViewDashboard.php"; ?></div>
                    </div>

                    <script src="Pages/Tax/Dashboard/AjaxTaxDashboard.js"></script>
                </section>


                
            </body>
            </html>

        <?php
    }
?>