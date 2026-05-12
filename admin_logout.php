<?php
// admin_logout.php - Destroy admin session and redirect
session_start();
session_unset();
session_destroy();
header('Location: admin_login.php');
exit();
?>
