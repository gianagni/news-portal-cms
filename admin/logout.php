<?php
session_start();
session_destroy();

// PENTING: Pake "../" biar mundur ke folder luar (login utama)
header("location:../login.php"); 
?>