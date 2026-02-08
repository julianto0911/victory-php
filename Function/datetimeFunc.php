<?php 
	//fungsi merubah tanggal menjadi format mysql
		function DatetimeFunc($tanggaldatetime){

			//pedahkan tanggal dan jam
				$pecahkan = explode(' ', $tanggaldatetime);

			//tanggal
				if($pecahkan[0]){
					$Tanggal = $pecahkan[0];

					

					$BulanIndo = array("Jan", "Feb", "Mar",
										"Apr", "Mei", "Jun",
										"Jul", "Agst", "Sept",
										"Okt", "Nov", "Des");

					$tahun = substr($Tanggal, 0, 4);
					$bulan = substr($Tanggal, 5, 2); 
					$tgl   = substr($Tanggal, 8, 2); 
					
					$TanggalIndo = $tgl . " " . $BulanIndo[(int)$bulan-1] . " ". $tahun;

				}

				if($pecahkan[1]){
					$Jam = $pecahkan[1];
				}

			return $TanggalIndo.' @ '.$Jam;
		}

    ?>