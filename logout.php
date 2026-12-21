<?php
require 'koneksi.php';

session_start();
$_SESSION = [];
session_destroy();
header('Location: login.php');
exit;

?>