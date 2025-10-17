<?php
include "../Classes/dbh.class.php";
include "../Classes/AdminAct.class.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $method = $_POST['method'];
    $table = $_POST['table'];

    // Datele din formular
    $data = $_POST;
    unset($data['method'], $data['table']);

    $admin = new AdminActions();

    try {
        $result = $admin->handleRequest($method, $table, $data);
        echo $result;
    } catch (Exception $e) {
        echo "Eroare: " . $e->getMessage();
    }
}
