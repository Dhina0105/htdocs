<?php
  session_start();
  if (!isset($_SESSION['user'])) header('location: index.php');
  $user = $_SESSION['user'];
?>

<h2> Welcome, <?= $user['name'] ?></h2>