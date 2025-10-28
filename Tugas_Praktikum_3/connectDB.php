<?php
$hostname = "localhost"; //hostname
$username = "prak";      //username untuk login ke mysql
$password = "admin";          //password untuk login ke mysql
$database = "bimble_prakcase";          //nama database

$DB = new mysqli($hostname, $username, $password, $database);
if ($DB->connect_error) {
    // jika terjadi error, matikan proses dengan die() atau exit();
    die('Maaf koneksi gagal: ' + $connect->connect_error);
}
?>