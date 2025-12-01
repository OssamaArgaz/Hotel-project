

<?php
    $serverName = 'localhost';
    $dbName = 'hotel_projet_25';
    $userName = 'root';
    $password = '';
    $conn;

    try{
        $conn = new PDO("mysql:host=$serverName;dbname=$dbName", $userName, $password);
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    }catch(PDOException $e){
        echo 'connection failed' . $e->getMessage();
    }
?>