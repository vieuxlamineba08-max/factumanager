<?php
$host='127.0.0.1';
$db='factumanager';
$user='root';
$pass='';
$dsn="mysql:host=$host;dbname=information_schema;charset=utf8mb4";
try{
    $pdo=new PDO($dsn,$user,$pass,[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION]);
    $stmt=$pdo->prepare("SELECT TABLE_NAME FROM TABLES WHERE TABLE_SCHEMA = :db AND TABLE_NAME = 'sessions'");
    $stmt->execute([':db'=>$db]);
    $row=$stmt->fetch(PDO::FETCH_ASSOC);
    if($row){
        echo "sessions table exists\n";
    }else{
        echo "sessions table NOT found\n";
    }
}catch(Exception $e){
    echo "ERROR: ".$e->getMessage()."\n";
}
