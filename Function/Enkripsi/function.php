<?php
require_once('AES.class.php');

// Dibuat oleh Rosihan Ari Y
// Last date modified: 27/4/2009
// http://blog.rosihanari.net
// Anda berhak memodifikasi script ini asal minta ijin terlebih dahulu pada si pembuatnya


function paramEncrypt($x)
{

    return rtrim(strtr(base64_encode($x), '+/', '-_'), '=');
//    $Cipher = new AES();
//    // kunci enkripsi (Anda bisa memodifikasi kuncinya)
//    $key_128bit = '2b7e151628aed2a6abf7158809cf4f3c006069404';

//    // membagi panjang string yang akan dienkripsi dengan panjang 16 karakter
//    $n = ceil(strlen($x)/16);
//    $encrypt = "";

//    for ($i=0; $i<=$n-1; $i++)
//    {
//       // mengenkripsi setiap 16 karakter
//       $cryptext = $Cipher->encrypt($Cipher->stringToHex(substr($x, $i*16, 16)), $key_128bit);
// 	  // menggabung hasil enkripsi setiap 16 karakter menjadi satu string enkripsi utuh
//       $encrypt .= $cryptext;   
//    } 

//    return $encrypt;
}

function paramDecrypt($x)
{
    $x = base64_decode(strtr($x, '-_', '+/'));
    $ar = explode('&', $x);
    return $ar;
//    $Cipher = new AES();
//    // kunci dekripsi (kunci ini harus sama dengan kunci enkripsi)
//    $key_128bit = '2b7e151628aed2a6abf7158809cf4f3c006069404';

//    // karena string hasil enkripsi memiliki panjang 32 karakter, maka untuk proses dekripsi ini panjang string dipotong2 dulu menjadi 32 karakter
      
//    $n = ceil(strlen($x)/32);
//    $decrypt = "";

//    for ($i=0; $i<=$n-1; $i++)
//    {
//       // mendekrip setiap 32 karakter hasil enkripsi
//       $result = $Cipher->decrypt(substr($x, $i*32, 32), $key_128bit);
// 	  // menggabung hasil dekripsi 32 karakter menjadi satu string dekripsi utuh
//       $decrypt .= $Cipher->hexToString($result);
//    }
//    return $decrypt; 
}

function decode($x)
{
    $x = base64_decode(strtr($x, '-_', '+/'));
    $ar = explode('&', $x);
    return $ar;


//   // proses decoding: memecah parameter dan masing-masing value yang terkait

//   $pecahURI = explode('?', $x);
//   if (!isset($pecahURI[1])) {
//       return array();
//   }
//   $parameter = $pecahURI[1];

//   // Check if the parameter contains unencrypted parts (like "page=s301&")
//   // If it does, extract the encrypted part after the first &
//   $parts = explode('&', $parameter, 2);
  
//   if (count($parts) == 2 && strpos($parts[0], '=') !== false) {
//       // URL has format: page=s301&[encrypted_string]
//       // Extract the encrypted part and decrypt it
//       $encryptedPart = $parts[1];
//       try {
//           $decryptedString = paramDecrypt($encryptedPart);
//           if ($decryptedString === false || empty($decryptedString)) {
//               // If decryption fails, try old format (entire string encrypted)
//               $pecahParam = explode('&', paramDecrypt($parameter));
//           } else {
//               $pecahParam = explode('&', $decryptedString);
//           }
//       } catch (Exception $e) {
//           // If decryption fails, try old format (entire string encrypted)
//           $pecahParam = explode('&', paramDecrypt($parameter));
//       }
//   } else {
//       // Entire query string is encrypted (old format)
//       $pecahParam = explode('&', paramDecrypt($parameter));
//   }

//   $var = array();
//   for ($i=0; $i <= count($pecahParam)-1; $i++)
//   {
//      $decode = explode('=', $pecahParam[$i], 2);
//      if (isset($decode[0]) && isset($decode[1])) {
//          $var[$decode[0]] = $decode[1];
//      }
//   }

//   return $var;
}


?>