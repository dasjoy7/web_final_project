<?php
session_start();
$_SESSION = array(); // Unset all system session variables securely
session_destroy();  // Kill processing pipeline allocations
header("location: login.php");
exit;
?>