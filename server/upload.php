<?php
session_start();
require_once 'configDb.php';

if(!isset($_SESSION['uid'])){
    echo "Nem vagy bejelentkezve!";
    exit;
}

if(!isset($_FILES['kep'])){
    echo "Nincs fájl!";
    exit;
}

$targetDir = "../client/uploads/";
$fileName = time() . "_" . basename($_FILES["kep"]["name"]);
$targetFile = $targetDir . $fileName;

if(move_uploaded_file($_FILES["kep"]["tmp_name"], $targetFile)){

    $uid = $_SESSION['uid'];

    $sql = "INSERT INTO kepek (user_id, filename) VALUES (?, ?)";
    $stmt = $db->prepare($sql);
    $stmt->execute([$uid, $fileName]);

    echo "Sikeres feltöltés!";

}else{
    echo "Hiba a feltöltés során!";
}