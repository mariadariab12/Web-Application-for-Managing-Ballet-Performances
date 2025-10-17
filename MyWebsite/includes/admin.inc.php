<?php
session_start();

// Verifică autentificarea
if (!isset($_SESSION['authenticated']) || $_SESSION['authenticated'] !== true) {
    header('Location: ../includes/loginadmin.inc.php');
    exit;
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <h1>Admin Dashboard</h1>

    <!-- Formular pentru Coregraf -->
    <section>
        <h2>Gestionare Coregraf</h2>
        <form method="POST" action="../Action/admin.action.php">
            <label for="method_coregraf">Alege metoda:</label>
            <select name="method" id="method_coregraf">
                <option value="insert">Insert</option>
                <option value="update">Update</option>
                <option value="delete">Delete</option>
            </select>

            <input type="hidden" name="table" value="coregraf">

            <label for="id_coregraf">ID Coregraf (pentru update/delete):</label>
            <input type="text" name="id_coregraf" id="id_coregraf">

            <label for="nume">Nume Coregraf:</label>
            <input type="text" name="nume_coregraf" id="nume_coregraf">

            <label for="premii">Premii:</label>
            <textarea name="premii_coregraf" id="premii_coregraf"></textarea>

            <button type="submit">Execută</button>
        </form>
    </section>

    <!-- Formular pentru Dansator -->
    <section>
        <h2>Gestionare Dansator</h2>
        <form method="POST" action="../Action/admin.action.php">
            <label for="method_dansator">Alege metoda:</label>
            <select name="method" id="method_dansator">
                <option value="insert">Insert</option>
                <option value="update">Update</option>
                <option value="delete">Delete</option>
            </select>

            <input type="hidden" name="table" value="dansator">

            <label for="id_dansator">ID Dansator (pentru update/delete):</label>
            <input type="text" name="id_dansator" id="id_dansator">

            <label for="nume">Nume Dansator:</label>
            <input type="text" name="nume_dansator" id="nume_dansator">

            <label for="specializare">Specializare:</label>
            <input type="text" name="specializare_dansator" id="specializare_dansator">

            <label for="premii_dansator">Premii:</label>
            <textarea name="premii_dansator" id="premii_dansator"></textarea>

            <button type="submit">Execută</button>
        </form>
    </section>

    <!-- Formular pentru Spectacole -->
    <section>
        <h2>Gestionare Spectacole</h2>
        <form method="POST" action="../Action/admin.action.php">
            <label for="method_spectacol">Alege metoda:</label>
            <select name="method" id="method_spectacol">
                <option value="insert">Insert</option>
                <option value="update">Update</option>
                <option value="delete">Delete</option>
            </select>

            <input type="hidden" name="table" value="spectacol">

            <label for="id_spectacol">ID Spectacol (pentru update/delete):</label>
            <input type="text" name="id_spectacol" id="id_spectacol">

            <label for="titlu">ID coregraf:</label>
            <input type="text" name="id_coregraf" id="id_coregraf">

            <label for="titlu">Titlu Spectacol:</label>
            <input type="text" name="titlu" id="titlu">

            <label for="descriere">Descriere:</label>
            <textarea name="descriere" id="descriere"></textarea>

            <label for="durata">Durată:</label>
            <input type="text" name="durata" id="durata">

            <button type="submit">Execută</button>
        </form>
    </section>
</body>
</html>
