<?php 

	//fungsi merubah tanggal menjadi format mysql
		function TglMysql4($tanggal){

			$pecahkan = explode(' ',$tanggal);
			
			//from excel
			// variabel pecahkan 0 = tanggal
			// variabel pecahkan 1 = bulan
			// variabel pecahkan 2 = tahun

			//mengubah format tanggal, pada txt formatnya = MM/DD/YY dirubah ke YYYY-MM-DD

			//menambahna tahun jadi 4digit

			if($pecahkan[1]=='Jan'){
				$pecahkan[1] = '01';
			}
			else if($pecahkan[1]=='Feb'){
				$pecahkan[1] = '02';
			}
			else if($pecahkan[1]=='Mar'){
				$pecahkan[1] = '03';
			}
			else if($pecahkan[1]=='Apr'){
				$pecahkan[1] = '04';
			}
			else if($pecahkan[1]=='Mei'){
				$pecahkan[1] = '05';
			}
			else if($pecahkan[1]=='Jun'){
				$pecahkan[1] = '06';
			}
			else if($pecahkan[1]=='Jul'){
				$pecahkan[1] = '07';
			}
			else if($pecahkan[1]=='Ags'){
				$pecahkan[1] = '08';
			}
			else if($pecahkan[1]=='Sep'){
				$pecahkan[1] = '09';
			}
			else if($pecahkan[1]=='Okt'){
				$pecahkan[1] = '10';
			}
			else if($pecahkan[1]=='Nov'){
				$pecahkan[1] = '11';
			}
			else if($pecahkan[1]=='Des'){
				$pecahkan[1] = '12';
			}


		 
			return $pecahkan[2].'-'.$pecahkan[1].'-'.$pecahkan[0];
		}

    ?>