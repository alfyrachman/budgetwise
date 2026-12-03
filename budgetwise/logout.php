<?php
session_start();
session_unset();
session_destroy();

// PERBAIKAN: Arahkan ke folder auth
header("Location: auth/login.php");
exit;
?>