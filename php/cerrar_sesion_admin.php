<?php
session_start();
unset($_SESSION['admin_loggedin']);
session_destroy();
header("Location: admin.php");
exit();
?>
