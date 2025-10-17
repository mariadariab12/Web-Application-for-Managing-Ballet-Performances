<?php
session_start();

// Parola prestabilită
define('PASSWORD', 'par');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $password = $_POST['password'] ?? '';

    // Verifică parola
    if ($password === PASSWORD) { // Schimbă ADMIN_PASSWORD cu PASSWORD
        $_SESSION['authenticated'] = true;
        echo "Autentificare reușită! Redirecționare...";
        header('Location: ../includes/admin.inc.php');
        exit;
    } else {
        // Mesaj de eroare pentru parola greșită
        echo "Parola este greșită. <a href='../includes/loginadmin.inc.php'>Încercați din nou</a>";
    }
} else {
    // Redirecționare dacă se încearcă accesarea directă
    header('Location: ../includes/login.inc.php');
    exit;
}
