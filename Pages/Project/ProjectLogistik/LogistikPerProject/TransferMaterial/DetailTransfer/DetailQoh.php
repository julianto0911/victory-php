<?php
session_start();
$UserId = $_SESSION['UserId'];
$UserName = $_SESSION['UserName'];
$IdUserLevel = $_SESSION['IdUserLevel'];
$IdSysUserLoc = $_SESSION['IdSysUserLoc'];

$IdMenu = $_SESSION['IdMenu'];
$ValidasiAccess = $_SESSION['ValidasiAccess'];
$ValidasiInput = $_SESSION['ValidasiInput'];
$ValidasiPost = $_SESSION['ValidasiPost'];
$ValidasiApprove = $_SESSION['ValidasiApprove'];
$IdProjectAccess = $_SESSION['IdProjectAccess'];

//DETAIL BARANG
include('../../../../../../Connection/DbaConnection.php');
include('../../../../../../Library/inc.session.php');
include('../../../../../../Function/DateToIndo.php');
include('../../../../../../Function/Enkripsi/function.php');

date_default_timezone_set('Asia/Jakarta');



$IdBarang_Detail = mysqli_real_escape_string($koneksi, trim($_POST['IdBarang_Detail']));
$IdProjectTerimaBarang = mysqli_real_escape_string($koneksi, trim($_POST['IdProjectTerimaBarang'])); //IdProject Lokasi pemilik barang
$IdOwnerAsalBarang = mysqli_real_escape_string($koneksi, trim($_POST['a_IdOwnerAsalBarang']));



//echo 'IdBarang_Detail = ' . $IdBarang_Detail . '<br>';
//echo 'IdProjectTerimaBarang = ' . $IdProjectTerimaBarang . '<br>';
//echo 'IdOwnerAsalBarang = ' . $IdOwnerAsalBarang . '<br>';


//mengangambil stock di gudang
$q3 = mysqli_query($koneksi, "SELECT
                                    SUM(Qty) As Qoh
                                FROM
                                    rpt_stockcard
                                WHERE
                                    IdBarang = '$IdBarang_Detail' AND 
                                    IdProject  = '$IdProjectTerimaBarang' AND
                                    IdOwner = '$IdOwnerAsalBarang'
                            ");

$data_q3 = mysqli_fetch_assoc($q3);
$Qoh_cek = $data_q3['Qoh'];

if ($Qoh_cek == '') {
    $Qoh = 0;
} else {
    $Qoh = $Qoh_cek;
}



?>
<div class="row">
    <div class="col-sm-5">
        <div class="text-center"><label class="text-muted small">Qty @ Origin Project</label></div>
        <input type="number" id="Qoh_Detail" name="Qoh_Detail" class="form-control text-right" placeholder="Pilih satuan dulu" value="<?php echo $Qoh; ?>" readonly>
    </div>
    <div class="col-sm-5">
        <div class="text-center"><label class="text-muted small">Qty Transfer</label></div>
        <input type="number" id="QohMinta_Detail" name="QohMinta_Detail" class="form-control text-right" placeholder="isi qty trasfer" min="1">
    </div>
    <div class="col-sm">
        <label class="text-muted small"> &nbsp; </label>
        <input type="button" class="btn btn-success btn-solid col-sm" id="BttnSubmit" name="BttnSubmit" value="+">
        <button type="reset" id="BtnResetTambahReminder" hidden></button>
    </div>
</div>



<!-- Crud -->
<script type="text/javascript">
    $(document).ready(function() {
        //menampilkan data saat load
        //FetchRecord();

        //save button
        $('#BttnSubmit').click(function() {
            var IdMsMerek_Detail = $('#IdMsMerek_Detail').val();
            var IdProjectAsalBarang = $('#IdProjectAsalBarang').val();
            var IdProjectTujuanBarang = $('#IdProjectTujuanBarang').val();
            var IdBarang_Detail = $('#IdBarang_Detail').val();
            var IdSatuan_Detail = $('#IdSatuan_Detail').val();
            var Qoh_Detail = $('#Qoh_Detail').val();
            var QohMinta_Detail = $('#QohMinta_Detail').val();
            var IdMacHd_Detail = $('#IdMacHd_Detail').val();
            var IdOwnerAsalBarang = $('#IdOwnerAsalBarang').val();

            if (IdBarang_Detail == '') {
                alert('Silahkan pilih nama barang dulu');
                return false;
            }
            if (IdSatuan_Detail == '') {
                alert('Satuan tidak boleh kosong');
                return false;
            }
            if (IdOwnerAsalBarang == '') {
                alert('Owner harus diisi');
                return false;
            }
            if (parseFloat(Qoh_Detail) == 0) {
                alert('Tidak ada stock di cabang yang anda minta');
                return false;
            }
            if (parseFloat(QohMinta_Detail) <= 0) {
                alert('Qty transfer harus lebih besar daripada 0');
                return false;
            }
            if (parseFloat(Qoh_Detail) < parseFloat(QohMinta_Detail)) {
                alert('Qty yang diminta lebih besar daripada jumlah stock yang tersedia');
                return false;
            }



            $.ajax({
                type: 'post',
                url: 'Pages/Project/ProjectLogistik/LogistikPerProject/TransferMaterial/DetailTransfer/saverecord.php',
                data: {
                    IdMsMerek_Detail: IdMsMerek_Detail,
                    IdProjectAsalBarang: IdProjectAsalBarang,
                    IdProjectTujuanBarang: IdProjectTujuanBarang,
                    IdBarang_Detail: IdBarang_Detail,
                    IdSatuan_Detail: IdSatuan_Detail,
                    Qoh_Detail: Qoh_Detail,
                    QohMinta_Detail: QohMinta_Detail,
                    IdMacHd_Detail: IdMacHd_Detail,
                    a_IdOwnerAsalBarang: IdOwnerAsalBarang
                },

                success: function(data) {
                    if (data == 'true') {
                        //$("#Qoh_Detail1").hide();
                        //$("#IdSatuan_Detail1").hide();
                        $("#BtnResetTambahReminder").click();

                        FetchRecord(); //menampilkan data
                        $('#alert').html('<div class="callout callout-success">Data has been saved successfully</div>'); //pesan
                    } else if (data == 'false1') {
                        $('#alert').html('<div class="callout callout-danger">Barang sudah ada pada daftar transfer yang belum selesai</div>'); //pesan
                    } else if (data == 'false2') {
                        $('#alert').html('<div class="callout callout-danger">Maximum 20 barang per document</div>'); //pesan
                    } else {
                        $('#alert').html('<div class="callout callout-danger">Data not saved</div>');
                    }
                }

            })
        })


    })
</script>