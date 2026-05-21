<?php
session_start();
require_once 'configDb.php';

if(!isset($_SESSION['uid'])){
    echo "Nem vagy bejelentkezve!";
    exit;
}

$cim = $_POST['cim'] ?? '';
$tartalom = $_POST['tartalom'] ?? '';

if($cim == '' || $tartalom == ''){
    echo "Minden mezőt ki kell tölteni!";
    exit;
}

$uid = $_SESSION['uid'];

$sql = "INSERT INTO cikkek (user_id, cim, tartalom) VALUES (?, ?, ?)";
$stmt = $db->prepare($sql);
$stmt->execute([$uid, $cim, $tartalom]);

echo "Cikk sikeresen mentve!";