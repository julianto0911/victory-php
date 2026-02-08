<?php 
session_write_close();
date_default_timezone_set('Asia/Jakarta');

// Define constants needed for home.php (login page)
if (!defined('ADMINLTE3_BASE_PATH')) {
    define('ADMINLTE3_BASE_PATH', 'public/AdminLte3Library');
}
if (!defined('IMAGES_BASE_PATH')) {
    define('IMAGES_BASE_PATH', 'public/images');
}

    if(isset($_GET['0001'])){
        $TypeKet = '0001';
    }
    else if(isset($_GET['0003'])){
        $TypeKet = '0003';
    }
    else if(isset($_GET['0002'])){
        $TypeKet = '0002';
    }
    else if (isset($_GET['0004'])) {
        $TypeKet = '0004';
    }else{
        $TypeKet = '0004';
    }
?>
<script>
    //mengoosongkan password
    setTimeout(
        function() {
            $(':text,:password').val('');
        },
        2000 //1,000 milliseconds = 1 second
    );
</script>



<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Vuk System | Log in</title>

    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
    <link rel="stylesheet" href="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/fontawesome-free/css/all.min.css">
    <link rel="stylesheet" href="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/icheck-bootstrap/icheck-bootstrap.min.css">
    <link rel="stylesheet" href="<?php echo ADMINLTE3_BASE_PATH; ?>/dist/css/adminlte.min.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,600,700,300italic,400italic,600italic">
 

</head>

<body class="hold-transition login-page dark-mode">
    <div class="login-box">
        <div class="login-logo">
            <img src="<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" width="80%" height="25%">
        </div>
        <?php 
            if(!empty($TypeKet)){ 
                if($TypeKet == '0001'){ ?>
                    <div class="alert alert-danger alert-dismissible">
                        <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                        <h6><i class="icon fa fa-ban"></i> Login failed!</h6>
                        Please recheck your user id or password
                    </div>
				    <?php
                }
                else if($TypeKet == '0003'){ ?>
                    <div class="alert alert-success alert-dismissible">
                        <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                        <h6><i class="icon fa fa-check"></i> Success!</h6>
                        You have been logged out<br>
                    </div>
				    <?php	
                }
                else if($TypeKet == '0002'){ ?>
                    <div class="alert alert-danger alert-dismissible">
                        <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                        <h6><i class="icon fa fa-ban"></i> Access denied!</h6>
                        You cannot bypass the UrlLink
                    </div>
				    <?php	
                }
                else if ($TypeKet == '0004') { ?>
                    <div class="alert alert-warning alert-dismissible">
                        <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                        <h6><i class="icon fa fa-ban"></i> Access denied!</h6>
                        You do not have permission to use the selected corporate ID
                    </div>
                    <?php
                }
			} 
		?>
        <div class="card">
            <div class="card-body">
                <p class="login-box-msg">Sign in to start your session</p>

                <form action="log_validate.php" method="post" autocomplete="off" id="newsletterForm">
                    <div class="input-group mb-3">
                        <div class="input-group-prepend">
                            <span class="input-group-text"><i class="fas fa-home"></i></span>
                        </div>
                        <select class="form-control" id="CorpId" name="CorpId">
                            <option value="VUK">PT Victory Utama Karya</option>
                            <option value="VUB">PT Victory Utama Beton</option>
                            <option value="VRJ">Victory River JO</option>
                        </select>
                    </div>
                    
                    <div class="input-group mb-3">
                        <div class="input-group-prepend">
                            <span class="input-group-text"><i class="fas fa-user"></i></span>
                        </div>
                        <input type="text" class="form-control" id='UserId' placeholder="User ID" required name="UserId" >
                    </div>
                    <div class="input-group mb-3">
                        <div class="input-group-prepend">
                            <span class="input-group-text"><i class="fas fa-lock"></i></span>
                        </div>
                        <input type="password" class="form-control" id='password' placeholder="Password" required name="PassWord">
                    </div>
                    
                    <div class="row ">
                        <div class="col-sm text-center"> 
                        <input type="submit" value="Sign In" class="btn btn-primary btn-solid col-12"> 
                        </div>
                </form>
 

            </div>
        </div>
    </div>
    

    <script src="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/jquery/jquery.min.js"></script>
    <script src="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="<?php echo ADMINLTE3_BASE_PATH; ?>/dist/js/adminlte.min.js"></script>
    
    <!--disable space-->
    <script>
        onkeypress = "return event.charCode != 32"
        $("input#UserId").on({
            keydown: function(e) {
                if (e.which === 32)
                    return false;
            },
            change: function() {
                this.value = this.value.replace(/\s/g, "");
            }
        })
    </script>
   

    

</body>

</html>