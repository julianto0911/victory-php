<?php 

	//fungsi merubah tanggal menjadi format mysql
		function TglMysql2($tanggal){

			$pecahkan = explode('/', $tanggal);
			
			// variabel pecahkan 0 = tanggal
			// variabel pecahkan 1 = bulan
			// variabel pecahkan 2 = tahun

			//mengubah format tanggal, pada txt formatnya = MM/DD/YY dirubah ke YYYY-MM-DD

			//menambahna tahun jadi 4digit
			
		 
			return $pecahkan[2]. '-'.$pecahkan[1].'-'.$pecahkan[0];
		}

    ?>