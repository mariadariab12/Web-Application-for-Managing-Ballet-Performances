<?php

class LoginContr extends Login{

    private $username;
    private $pwd;

    public function __construct($username, $pwd) {
        $this->username = $username;
        $this->pwd = $pwd;

    }

    public function loginUser() {
        
        if($this->emptyInput() == false) {
            header("location: ../index.php?error=emptyinput-login");
            exit();
        }

        $this->getUser($this->username, $this->pwd);
    }

    private function emptyInput() {
        $result = true;

        if(empty($this->username) || empty($this->pwd)) {
            $result = false;
        }

        return $result;
    }


}