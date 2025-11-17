<?php
include ("connect.php");
if(!empty($_GET["id"])){
    $delete=$conn->prepare("DELETE FROM viewers where id= ?;");
    $delete->execute([$_GET["id"]]);
    
    $home_url = 'http://' . $_SERVER['HTTP_HOST'] . dirname($_SERVER['PHP_SELF']) . '/viewers.php';
    header('Location: ' . $home_url);
}