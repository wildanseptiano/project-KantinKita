<?php
session_start();

// HAPUS SEMUA SESSION DATA
session_unset();
session_destroy();

// REDIRECT KE HALAMAN LOGIN
header("Location: Login.php");
exit;
?>