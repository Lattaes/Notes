<?php

define('DB_SERVER', 'localhost');
define('DB_USERNAME', 'root');
define('DB_PASSWORD', '');
define('DB_NAME', 'your_notes');


//Simpan koneksi
$conn = mysqli_connect(DB_SERVER, DB_USERNAME, DB_PASSWORD, DB_NAME);

//Tes koneksi
if($conn == false){
    die("ERROR: Could not Connect. " . mysqli_connect_error());
} else{
    echo"";
}
?>