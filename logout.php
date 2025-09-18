<?php
session_start();       // session start karo

session_unset();       // saare session variables clear
session_destroy();     // session completely destroy

// user ko login page pe bhej do
header("Location: login.php");
exit();
?>
