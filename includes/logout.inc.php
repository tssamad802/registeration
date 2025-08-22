<?php
require_once 'config.session.inc.php';
unset($_SESSION['user_id']);
unset($_SESSION['user_name']);

session_destroy($_SESSION['user_id']);
session_destroy($_SESSION['user_name']);

header('Location: ../login.php');
exit;
?>