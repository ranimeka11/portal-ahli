<?php
session_start();

if(
    !isset($_SESSION['login']) ||
    $_SESSION['role'] != 'admin'
){
    die("Akses ditolak");
}

if($_SESSION['role'] == 'admin'){
    $_SESSION['role'] = 'user';
}else{
    $_SESSION['role'] = 'admin';
}

header("Location: index.php");
exit;