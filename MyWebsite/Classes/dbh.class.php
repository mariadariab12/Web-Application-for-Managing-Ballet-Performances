<?php

class Dbh {

    protected function connect() {

        try {
            
            $serverName = "DESKTOP-H7QINF1\SQLEXPRESS";
            $database = "Spectacole_balet";
            $uid = "";
            $pwd = "";

            $connectionOp = [
                "Database" => $database,
                "Uid" => $uid,
                "PWD" => $pwd
            ];

            $conn = sqlsrv_connect($serverName, $connectionOp);

            if (!$conn) {
                // Aruncă o excepție dacă conexiunea eșuează
                throw new Exception("Connection failed: " . print_r(sqlsrv_errors(), true));
            }
        
            return $conn;
        } 
        catch (Exception $e) {
            // Prinde orice excepție și afișează mesajul de eroare
            echo "Error!: " . $e->getMessage();
            die();
        }
    }

    // protected function connect() {

    //     try {
    //         // $dsn = 'mysql:host=' . $this->host . ';dbname=' . $this->dbName;
    //         // $pdo = new PDO($dsn, $this->user, $this->pwd);
    //         // $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    //         // return $pdo;

    //         $username = "root";
    //         $password = "";
    //         $dbh = new PDO('mysql:host=localhost;dbname=spectacole_balet', $username, $password);
    //         return $dbh;
    //     }
    //     catch (PDOException $e) {
    //         print "Error!: " . $e->getMessage() . "<br/>";
    //         die();
    //     }
    // }

}