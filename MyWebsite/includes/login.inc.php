<?php

if(isset($_POST["submit"])) {

    // Grab the data
    $username = $_POST["username"];
    $pwd = $_POST["pwd"];

    //Instantiate SignupContr class
    include "../Classes/dbh.class.php";
    include "../Classes/login.class.php";
    include "../Classes/logincontr.class.php";
    $login = new LoginContr($username, $pwd);
    
    //Errors
    $login->loginUser();

    //Back
    header("location: ../index.php?error=none-login");
}
else {
    // Redirecționează utilizatorul înapoi dacă accesează direct fișierul
    header("location: ../index.php");
    exit();
}