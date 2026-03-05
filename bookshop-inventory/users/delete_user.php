<?php
require_once '../config.php';
requireLibrarian();
$uid=intval($_GET['id']??0);
if($uid){
    $conn=getDBConnection();
    $conn->query("DELETE FROM users WHERE user_id=".$uid);
    closeDBConnection($conn);
}
header('Location: view_users.php');
exit;

