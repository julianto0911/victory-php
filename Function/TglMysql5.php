<?php 

	//fungsi merubah tanggal menjadi format mysql
		function TglMysql5($tanggal){

			$pecahkan = explode('/', $tanggal);
			
			// variabel pecahkan 0 = tanggal
			// variabel pecahkan 1 = bulan
			// variabel pecahkan 2 = tahun

            if($pecahkan[2] >= 2000){
                $Tahun4Digit = $pecahkan[2];
            }
            else {
                //mengubah format tanggal, pada txt formatnya = MM/DD/YY dirubah ke YYYY-MM-DD

                //menambahna tahun jadi 4digit
                if($pecahkan[2] >=90 and $pecahkan[2] <=99){
                    $Tahun4Digit = '19'.$pecahkan[2];
                }
                else {
                    $Tahun4Digit = '20'.$pecahkan[2];
                }
            }

			
		 
			return $Tahun4Digit. '-'.$pecahkan[0].'-'.$pecahkan[1];
		}

    ?>