<?php
require "keys.php";



$dbInfos="mysql:host=$host;port=$port;dbname=$dbName; charset=utf8mb4";

$options=[PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
   ];
try{
     
$myDatabasePdo = new pdo ($dbInfos,$userName,$password,$options);
// echo "niiiice connected to " ,$dbName ;

}

catch(PDOException $e){echo "NICE CATCH  :" , $e->getmessage();}
 
?>
