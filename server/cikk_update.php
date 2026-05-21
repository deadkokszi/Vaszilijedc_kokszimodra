<?php
session_start();
require_once 'configDb.php';

// DEBUG (ideiglenes)
if(!isset($_SESSION['uid'])){
    echo "SESSION HIBA!";
    exit;
}

$id = $_POST['id'];
$cim = $_POST['cim'];
$tartalom = $_POST['tartalom'];

$sql = "UPDATE cikkek 
        SET cim = ?, tartalom = ? 
        WHERE id = ? AND user_id = ?";

$stmt = $db->prepare($sql);
$ok = $stmt->execute([$cim, $tartalom, $id, $_SESSION['uid']]);

if($ok){
    echo "Sikeres mentés!";
}else{
    echo "Hiba történt!";
}