<?php
function encrypt( $s ) {
    $cryptKey  = 'qJB0rGtIn5UB1xG03efyCp2z';
    $key = md5( $cryptKey );
    $iv = md5( md5( $cryptKey ) );
    
    // Use OpenSSL instead of deprecated mcrypt
    // MCRYPT_RIJNDAEL_256 is not standard AES (AES is 128/192/256 bit keys, not block size)
    // We'll use AES-256-CBC which is the closest equivalent
    $cipher = 'aes-256-cbc';
    
    // Pad the key to 32 bytes (256 bits) and IV to 16 bytes (128 bits)
    $key = substr(hash('sha256', $key), 0, 32);
    $iv = substr(hash('sha256', $iv), 0, 16);
    
    $encrypted = openssl_encrypt($s, $cipher, $key, OPENSSL_RAW_DATA, $iv);
    if ($encrypted === false) {
        return false;
    }
    return base64_encode($encrypted);
}

function decrypt($s) {
    $cryptKey  = 'qJB0rGtIn5UB1xG03efyCp2z';
    $key = md5( $cryptKey );
    $iv = md5( md5( $cryptKey ) );
    
    // Use OpenSSL instead of deprecated mcrypt
    $cipher = 'aes-256-cbc';
    
    // Pad the key to 32 bytes (256 bits) and IV to 16 bytes (128 bits)
    $key = substr(hash('sha256', $key), 0, 32);
    $iv = substr(hash('sha256', $iv), 0, 16);
    
    $decrypted = openssl_decrypt(base64_decode($s), $cipher, $key, OPENSSL_RAW_DATA, $iv);
    if ($decrypted === false) {
        return false;
    }
    return rtrim($decrypted, "\0");
}
?>