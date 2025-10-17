<?php
// Începe sesiunea
session_start(); 

// Verifică dacă utilizatorul este logat și are un ID
if (isset($_SESSION["id"])) {
    $id_user = $_SESSION["id"];
} else {
    echo "Utilizatorul nu este logat.";
    exit(); // Opriți execuția dacă nu este logat
}

include "../Classes/dbh.class.php";
include "../Classes/bilete.class.php";

// Preluăm datele din formular

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titlu_spectacol = $_POST['titlu_spectacol'];
    $loc = $_POST['loc'];
    $tip = $_POST['tip'];
    $locatie = $_POST['locatie'];
    $data_ora = $_POST['data_ora'];

    $bilet = new Bilet();

    try {
        $bilet->setBilet($id_user, $titlu_spectacol, $loc, $tip, $locatie, $data_ora);
    } catch (Exception $e) {
        echo "Eroare: " . $e->getMessage();
    }
    

}



