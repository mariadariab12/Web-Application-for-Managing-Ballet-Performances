<?php
// Presupunem că utilizatorul este deja logat și ai acces la ID-ul său
session_start();
if (isset($_SESSION["id"])) {
    $user_id = $_SESSION["id"];
} else {
    echo "Utilizatorul nu este logat.";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cumpărare Bilet</title>
</head>
<body>

<h2>Cumpără Bilet</h2>

<form method="POST" action="../Action/cumpara.action.php">
    <!-- Alegerea spectacolului -->
    <label for="spectacol">Introduceți numele spectacolului:</label>
    <input type="text" name="titlu_spectacol" id="spectacol" required>

    <br>

    <!-- Dropdown pentru alegerea locului -->
    <label for="loc">Loc:</label>
    <select name="loc" id="loc" required>
        <option value="loc1">Loc 1</option>
        <option value="loc2">Loc 2</option>
        <option value="loc3">Loc 3</option>
        <option value="loc1">Loc 4</option>
        <option value="loc2">Loc 5</option>
        <option value="loc3">Loc 6</option>
        <option value="loc1">Loc 7</option>
        <option value="loc2">Loc 8</option>
        <option value="loc3">Loc 9</option>
        <option value="loc1">Loc 10</option>
        <option value="loc2">Loc 11</option>
        <option value="loc3">Loc 12</option>
        <!-- Adăugați opțiuni dinamice dacă sunt disponibile -->
    </select>

    <br>

    <!-- Dropdown pentru alegerea tipului -->
    <label for="tip">Tip:</label>
    <select name="tip" id="tip" required>
        <option value="VIP">VIP</option>
        <option value="Standard">Standard</option>
        <option value="Economy">Economy</option>
        <!-- Adăugați opțiuni dinamice dacă sunt disponibile -->
    </select>

    <br>

    <!-- Dropdown pentru alegerea locației -->
    <label for="locatie">Locație:</label>
    <select name="locatie" id="locatie" required>
        <option value="Sala 1">Sala 1</option>
        <option value="Sala 2">Sala 2</option>
        <option value="Sala 3">Sala 3</option>
        <option value="Sala 1">Sala 4</option>
        <option value="Sala 2">Sala 5</option>
        <!-- Adăugați opțiuni dinamice dacă sunt disponibile -->
    </select>

    <br>

    <!-- Dropdown pentru alegerea datei/orele -->
    <label for="data_ora">Data și Ora:</label>
    <select name="data_ora" id="data_ora" required>
        <option value="2025-01-21 18:00">2025-01-21 18:00</option>
        <option value="2025-01-22 20:00">2025-01-22 20:00</option>
        <option value="2025-01-23 17:30">2025-01-23 17:30</option>
        <option value="2025-01-24 19:00">2025-01-24 19:00</option>
        <option value="2025-01-25 16:30">2025-01-25 16:30</option>
        <option value="2025-01-26 15:00">2025-01-26 15:00</option>
        <option value="2025-01-27 18:30">2025-01-27 18:30</option>
        <option value="2025-01-28 20:00">2025-01-28 20:00</option>
        <option value="2025-01-29 17:00">2025-01-29 17:00</option>
        <option value="2025-01-30 19:30">2025-01-30 19:30</option>
        <option value="2025-01-31 20:30">2025-01-31 20:30</option>

        <!-- Adăugați opțiuni dinamice dacă sunt disponibile -->
    </select>

    <br>

    <button type="submit">Cumpără Bilet</button>
</form>

</body>
</html>
