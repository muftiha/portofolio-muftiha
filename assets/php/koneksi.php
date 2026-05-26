<?php

    $host = 'localhost';
    $user = 'root';
    $pass = '';
    $db = 'db_portofolio';
    $conn = mysqli_connect($host, $user, $pass , $db);
    
    if($conn){

    // echo "koneksi berhasil ";

    }


    if (!$conn) {

        die("Koneksi gagal: " . mysqli_connect_error());

    }

    mysqli_select_db($conn, $db);

?>







