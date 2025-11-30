<?php   
    CONST DSN = "mysql:host=localhost;dbname=todolist";
    CONST USER = "UR_USER";
    CONST PASSWORD = "UR_PASSWORD";

    try{
        $pdo = new PDO(DSN, USER, PASSWORD);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    }
    catch(PDOException $e){
        echo "Error: ". $e->getMessage();
    }
?>