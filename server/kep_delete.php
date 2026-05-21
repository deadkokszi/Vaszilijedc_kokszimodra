<?php
session_start();
require_once 'configDb.php';

if(!isset($_SESSION['uid'])){
    die("Nincs jogosultság!");
}

$id = $_GET['id'];

$sql = "SELECT * FROM kepek WHERE id = ? AND user_id = ?";
$stmt = $db->prepare($sql);
$stmt->execute([$id, $_SESSION['uid']]);

$row = $stmt->fetch();

if($row){
    unlink("../client/uploads/" . $row['filename']);

    $sql = "DELETE FROM kepek WHERE id = ?";
    $stmt = $db->prepare($sql);
    $stmt->execute([$id]);
}

header("Location: ../client/index.php?prog=galeria.php");