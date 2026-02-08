<!doctype html>
<html>

<head>
    <meta charset="utf-8">
    <title>Telegram BOT</title>
    <script src="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/jquery/jquery.min.js"></script>
    <style>
        .page-hero {
            height: 200px;
        }
    </style>
</head>

<body>   
    <section class="content">
        <div class="container-fluid">
            <div class="page-hero d-flex align-items-center justify-content-center">
                <div class="row">
                    <div class="col-sm">
                        <h3>You will get realtime notifications on telegram</h3>
                    </div>
                </div>
            </div>
            <div class="d-flex align-items-center justify-content-center">
                <form method="post" action="Pages/Dashboard/TelegramConnection/Save_Connection.php"  autocomplete="off">

                    <input type="text" value="<?php echo $UserId; ?>" name="UserId_Proses" hidden>
                    <input type="text" value="<?php echo $UserName; ?>" name="UserName_Proses" hidden>

                    <button type="submit" class="btn btn-info btn-xl" name="Bttn_Proses"><i class="fa-brands fa-telegram fa-xl"></i>  Click Here To Join BOT Channel Now</button>
                </form>
            </div>
        </div>
    </section>
</body>

</html>