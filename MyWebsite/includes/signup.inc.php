<?php

if(isset($_POST["submit"])) {

    // Grab the data
    $username = $_POST["username"];
    $pwd = $_POST["pwd"];
    $pwdrepeat = $_POST["pwdrepeat"];
    $email = $_POST["email"];
    $nume = $_POST["nume"];
    $prenume = $_POST["prenume"];

    //Instantiate SignupContr class
    include "../Classes/dbh.class.php";
    include "../Classes/signup.class.php";
    include "../Classes/signupcontr.class.php";
    $signup = new SignupContr($username, $pwd, $pwdrepeat, $email, $nume, $prenume);
    
    //Errors
    $signup->signupUser();

    //Back
    header("location: ../index.php?error=none");
}
else {
    // Redirecționează utilizatorul înapoi dacă accesează direct fișierul
    header("location: ../index.php");
    exit();
}