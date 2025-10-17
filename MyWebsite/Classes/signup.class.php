<?php

class Signup extends Dbh {

    protected function checkUser($username, $email) {

        $conn = $this->connect();
        if ($conn === false) {
            die('Connection failed: ' . print_r(sqlsrv_errors(), true));
        }

        $query = 'SELECT * FROM users WHERE username = ? OR email = ?;';
        $stmt = sqlsrv_query($conn, $query, [$username, $email]);


        if($stmt === false) {
            die(print_r(sqlsrv_errors(), true));
        }

        $resultCheck = true;

        if ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
            $resultCheck = false; // Utilizatorul există
        }

        sqlsrv_free_stmt($stmt);

        return $resultCheck;

    }

    protected function setUser($username, $pwd, $email, $nume, $prenume) {
        
        $conn = $this->connect();
        if ($conn === false) {
            die('Connection failed: ' . print_r(sqlsrv_errors(), true));
        }
        
        $query = 'INSERT INTO users (username, pwd, email, nume, prenume) VALUES (?, ?, ?, ?, ?);';
        var_dump([$username, $pwd, $email, $nume, $prenume]);

        $stmt = sqlsrv_query($conn, $query, [$username, $pwd, $email, $nume, $prenume]);

        // $hashedPwd = password_hash($pwd, PASSWORD_DEFAULT);

        if ($stmt === false) {
            die('Error in preparing statement: ' . print_r(sqlsrv_errors(), true));
        }
    
        sqlsrv_free_stmt($stmt);

    }
}