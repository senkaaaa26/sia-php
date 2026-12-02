<?php
$con = new mysqli("localhost","root","","sia-php");
if ($con->connect_error){
    die("Koneksi Gagal. Alasan : " . $con->connect_error);
}