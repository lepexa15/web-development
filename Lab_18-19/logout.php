<?php
session_start();
$_SESSION = array();
setcookie(session_name(), session_id(), time() - 60 * 60 * 24);
session_destroy();
header("Location: index.php");
exit;
?>