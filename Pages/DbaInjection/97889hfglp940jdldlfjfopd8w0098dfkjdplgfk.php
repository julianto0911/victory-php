<font color="red">
HATI HATI DALAM MENGGUNAKAN INI ! <br>
DATA ANDA AKAN LANGSUNG DI BYPASS KE DATABASE ! <br>
TIDAK ADA PENGECEKAN APAPUN ATAS PERUBAHAN INI ! <br>
TIDAK ADA RECORD APAPUN ATAS PERUBAHAN INI ! <br>
<br>
<br>
</font>

<?php
    
    include '../../Connection/DbaConnection.php';

    if($_POST['BtnSubmit']){
        $IdStockcard = mysqli_real_escape_string($koneksi, trim($_POST['IdStockcard'])); 
        $IdBarang = mysqli_real_escape_string($koneksi, trim($_POST['IdBarang'])); 
        $TglRecord = mysqli_real_escape_string($koneksi, trim($_POST['TglRecord'])); 

        $q1 = mysqli_query($koneksi,"SELECT
                                        IdBarang AS IdBarangDba,
                                        KeluarMasuk
                                    FROM
                                        rpt_stockcard
                                    WHERE
                                        IdStockcard  = '".$IdStockcard."'
                                    ");
        $data_q1 = mysqli_fetch_assoc($q1);
        $IdBarangDba = $data_q1['IdBarangDba'];
        $KeluarMasuk = $data_q1['KeluarMasuk'];

        echo '<font color="blue">';
        echo 'IdStockcard = '.$IdStockcard.'<br>';
        echo 'IdBarang = '.$IdBarang.'<br>';
        echo 'Change to (YYYY-MM-DD) = '.$TglRecord.'<br><br><br><br>';
        echo '</font>';

        if($IdBarang != $IdBarangDba){
            echo '<font color="red">ID BARANG DAN ID STOCKCARD TIDAK SESUAI !!!!!</font>';
        }
        else {
            if($KeluarMasuk == 'o'){
                echo '<font color="red">PERUBAHAN INI HANYA BISA UNTUK STOCK MASUK !!!!!</font>';
            }
            else {
                //merubah tanggal
                $q2 = mysqli_query($koneksi,"UPDATE
                                                rpt_stockcard
                                            SET
                                                TglRecord = '".$TglRecord."'
                                            WHERE
                                                IdStockcard  = '".$IdStockcard."' AND
                                                IdBarang= '".$IdBarang."'
                                            ");
                if($q2){
                    echo '<font color="green"><b>TANGGAL BERHASIL DIRUBAH </b></font>';
                }
                else {
                    echo '<font color="red"><b>TANGGAL GAGAL DIRUBAH !!! </b></font>';
                }
            }

        }     
    }
?>

<br>
<br>
<br>
<br>


<form action="<?php $_SERVER['PHP_SELF']; ?>" id="form_inputan" method="post">
   


    <fieldset  style="width: 300px;" > 
        <legend>STOCK CARD DATABASE BYPASS</legend>
        <br>
            <label for="IdStockcard">ID STOCK CARD DETAIL : <br>
            <input type="number" name="IdStockcard"  style="font-size: large; height: 50px;" required>
            
            <br><br>

            <label for="IdStockcard">ID BARANG : <br>
            <input type="text" name="IdBarang"  style="font-size: large; height: 50px;" required>

            <br><br>

            <label for="IdStockcard">TANGGAL AKAN DIRUBAH KE : <br>
            <input type="date" name="TglRecord"  style="font-size: large; height: 50px; width: 230px" required/>

            <br><br><br>

            <input type="reset" value="Reset" style="font-size: large; color:red">
            <input type="submit" value="Submit" style="font-size: large; color:green" name="BtnSubmit">
               
    </fieldset>

</form>


