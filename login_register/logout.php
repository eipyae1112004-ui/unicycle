<?php
session_start();
session_unset();
session_destroy();
header("Location: ../marketplace_01/index.php");
exit();
?>
