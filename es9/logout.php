<?php
session_start();
unset($_SESSION["utente"]);
header("Location: login.php");
exit;
?>
