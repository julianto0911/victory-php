<?php 

	//fungsi merubah tanggal menjadi format mysql
		function TglMysql_Vuk($tanggal){

			$pecahkan = explode('-', $tanggal);
			
			// variabel pecahkan 0 = tanggal
			// variabel pecahkan 1 = bulan
			// variabel pecahkan 2 = tahun

			//mengubah format tanggal, pada txt formatnya = DD-MM-YYYY dirubah ke YYYY-MM-DD 

			return $pecahkan[2]. '-'.$pecahkan[1].'-'.$pecahkan[0];
		}

    ?>