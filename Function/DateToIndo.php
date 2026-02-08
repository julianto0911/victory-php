<?php

//tanggal hari ini
$hari_ini=date('Y-m-d');

// fungsi atau method untuk mengubah tanggal ke format indonesia
function DateToIndo($date) { 
   		// Validasi input
		if (empty($date) || $date == '0000-00-00' || strlen($date) < 10) {
			return '';
		}
		
		// variabel BulanIndo merupakan variabel array yang menyimpan nama-nama bulan
		$BulanIndo = array("Januari", "Februari", "Maret",
						   "April", "Mei", "Juni",
						   "Juli", "Agustus", "September",
						   "Oktober", "November", "Desember");
	
		$tahun = substr($date, 0, 4); // memisahkan format tahun menggunakan substring
		$bulan = substr($date, 5, 2); // memisahkan format bulan menggunakan substring
		$tgl   = substr($date, 8, 2); // memisahkan format tanggal menggunakan substring
		
		// Validasi bulan (harus antara 1-12)
		$bulanInt = (int)$bulan;
		if ($bulanInt < 1 || $bulanInt > 12) {
			return $date; // Return original date if invalid
		}
		
		$result = $tgl . " " . $BulanIndo[$bulanInt-1] . " ". $tahun;
		return($result);
}
?>