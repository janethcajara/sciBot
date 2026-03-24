<?php
require_once '../includes/config.php';
require_once '../includes/session.php';

Session::start();
Session::destroy();

// Redirect to landing page (index)
header('Location: ../index.php');
exit();
?>
