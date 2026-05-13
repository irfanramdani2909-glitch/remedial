<?php
session_start();
if(!isset($_SESSION['login'])){
    header("Location: login.php");
}
?>
<h2>Dashboard</h2>
<a href="monitoring/index.php">Kelola Monitoring</a><br>
<a href="logout.php">Logout</a>