<?php
    /*
     
     
     session_unset();
     session_destroy();

     echo("<script>window.location = 'home?page=auth&0003';</script>");
    */
    
    
    session_start(); // Tambahkan ini untuk memastikan session aktif sebelum dihancurkan
    
    // Hancurkan semua data session
    $_SESSION = [];
    session_unset();
    session_destroy();
    
    // Redirect dengan header jika memungkinkan (lebih aman dari JS)
    header("Location: home?page=auth&0003");
    exit;

?>