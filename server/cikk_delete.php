<?php
session_start();
require_once 'configDb.php';

if(!isset($_SESSION['uid'])){
    die("Nincs jogosultság!");
}

$id = $_GET['id'];

$sql = "DELETE FROM cikkek WHERE id = ? AND user_id = ?";
$stmt = $db->prepare($sql);
$stmt->execute([$id, $_SESSION['uid']]);

header("Location: ../client/index.php?prog=cikkek.php");