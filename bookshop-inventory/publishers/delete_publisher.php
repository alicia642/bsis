<?php
require_once '../config.php';
requireLibrarian();
$pid=intval($_GET['id']??0);
if($pid){
    $conn=getDBConnection();
    $conn->query("DELETE FROM publishers WHERE publisher_id=".$pid);
    closeDBConnection($conn);
}
header('Location: view_publishers.php');
exit;

