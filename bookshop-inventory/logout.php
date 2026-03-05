<?php
require_once 'config.php';
ensureSession();
$_SESSION = [];
session_destroy();
header('Location: login.php');
exit;
