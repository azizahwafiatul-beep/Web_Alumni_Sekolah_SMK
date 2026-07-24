<?php
session_start(); // Wajib menjalankan session_start() dulu sebelum bisa menghapusnya

// Hapus semua variabel session yang tersimpan di server
$_SESSION = [];
session_unset();

// Hancurkan session secara total
session_destroy(); 

// Setelah session dihancurkan, langsung lempar kembali ke halaman login
header("Location: login.php");
exit;
?>