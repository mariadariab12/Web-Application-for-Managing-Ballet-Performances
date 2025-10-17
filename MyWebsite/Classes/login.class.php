<?php

class Login extends Dbh {

    protected function getUser($username, $pwd) {

        $conn = $this->connect();
        if ($conn === false) {
            die('Connection failed: ' . print_r(sqlsrv_errors(), true));
        }


        $query = 'SELECT * FROM users WHERE (username = ? OR email = ?) AND pwd = ?;';
        $stmt = sqlsrv_query($conn, $query, [$username, $username, $pwd]); 

        if(!$stmt) {
            die(print_r(sqlsrv_errors(), true));
        }


        $user = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC);

        if ($user === false) {
            sqlsrv_free_stmt($stmt); // Eliberează resursa
            header("location: ../index.php?error=usertologinnotfound");
            exit();
        }

        // echo $user['nume'];

        session_start();
        $_SESSION["id"] = $user["id"];
        $_SESSION["username"] = $user["username"];

        sqlsrv_free_stmt($stmt);
        return true;
    }

}

        // $stmt = sqlsrv_query($this->connect(), 'SELECT pwd FROM users WHERE username = ? OR email = ?;');

        // if(!$stmt->execute([$username, $pwd])) { // in paranteze e ce se inlocuieste cu ?
        //     $stmt = null;
        //     header("location: ../index.php?error=stmtfailed-login");
        //     exit();
        // }

        // if($stmt->rowCount() == 0) {
        //     $stmt = null;
        //     header("location: ../index.php?error=usertologinnotfound");
        //     exit();
        // }

        // $pwdHashed = $stmt->fetchAll(PDO::FETCH_ASSOC);
        // $checkPwd = password_verify($pwd, $pwdHashed[0]["pwd"]);

        // if($checkPwd == false) {
        //     $stmt = null;
        //     header("location: ../index.php?error=wrongpwd-login");
        //     exit();
        // }
        // elseif($checkPwd == true) {