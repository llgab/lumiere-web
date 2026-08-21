<?php
session_start();
session_destroy(); // Tear up the VIP pass
header("Location: login.php");
exit;
?>