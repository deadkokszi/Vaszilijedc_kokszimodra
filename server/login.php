<?php
session_start();
require_once 'configDb.php';

header('Content-Type: application/json');

$username = $_POST['username'];
$password = $_POST['password'];

$sql = "SELECT id, password FROM users WHERE username='{$username}'";

try{
    $stmt = $db->query($sql);

    if($stmt->rowCount() == 1){

        $row = $stmt->fetch();
        $pwCrypted = $row['password'];

        $isValid = password_verify($password, $pwCrypted);

        if($isValid){
            $_SESSION['username'] = $username;
            $_SESSION['uid'] = $row['id'];

            echo json_encode(["msg"=>"ok"]);
        }else{
            echo json_encode(["msg"=>"Hibás jelszó!"]);
        }

    }else{
        echo json_encode(["msg"=>"Hibás Felhasználónév!"]);
    }

}catch(Exception $e){
    echo json_encode(["msg"=>"Hiba történt!"]);
}
?>