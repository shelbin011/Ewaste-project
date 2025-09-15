<?php
session_start();
session_destroy();
header("location:../Guest/signin&signup.php");
?>
