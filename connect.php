<?php
$con = new mysqli("sql204.infinityfree.com","if0_43592935t","9KRS6zgM80HK02","if0_43592935_sia2026");
if ($con->connect_error){
    die("Koneksi Gagal. Alasan : " . $con->connect_error);
}