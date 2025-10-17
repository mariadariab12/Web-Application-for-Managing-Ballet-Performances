<?php

class SignupContr extends Signup{

    private $username;
    private $pwd;
    private $pwdrepeat;
    private $email;

    private $nume;

    private $prenume;

    public function __construct($username, $pwd, $pwdrepeat, $email, $nume, $prenume) {
        $this->username = $username;
        $this->pwd = $pwd;
        $this->pwdrepeat = $pwdrepeat;
        $this->email = $email;
        $this->nume = $nume;
        $this->prenume = $prenume;

    }

    public function signupUser() {
        
        if($this->emptyInput() == false) {
            header("location: ../index.php?error=emptyinput");
            exit();
        }

        if($this->invalidEmail() == false) {
            header("location: ../index.php?error=invalidemail");
            exit();
        }

        if($this->pwdMatch() == false) {
            header("location: ../index.php?error=pwdnomatch");
            exit();
        }

        if($this->usernameTakenCheck() == false) {
            header("location: ../index.php?error=usernameoremailtaken");
            exit();
        }

        // header("location: ../index.php?error=none");
        // exit();

        $this->setUser($this->username, $this->pwd, $this->email, $this->nume, $this->prenume);
    }

    private function emptyInput() {
        $result = true;

        if(empty($this->username) || empty($this->pwd) || empty($this->pwdrepeat) || empty($this->email) || empty($this->nume) || empty($this->prenume)) {
            $result = false;
        }

        return $result;
    }

    private function invalidEmail() {
        $result = true;

        if(!filter_var($this->email, FILTER_VALIDATE_EMAIL)) {
            $result = false;
        }

        return $result;
    }

    private function pwdMatch() {
        $result = true;

        if($this->pwd !== $this->pwdrepeat) {
            $result = false;
        }

        return $result;
    }

    private function usernameTakenCheck() {
        $result = true;

        if(!$this->checkUser($this->username, $this->email)) {
            $result = false;
        }

        return $result;
    }

}