<?php
include "connectDB.php";

$id = $_GET['id']?? '0';

if(mysqli_query(
        $DB,
        "DELETE FROM invoice WHERE id=$id") && $id !== '0') {
    header('location: index.php');
} else {
    die("Gagal Menghapus data");
}

?>