<?php
// Include fișierele necesare
include "../Classes/dbh.class.php";
include "../Classes/results.class.php";

// Creează o instanță a clasei Result
$result = new Result();

// Preia query-ul trimis prin AJAX
$query = $_POST['query'] ?? '';

// Obține rezultatele folosind metoda din clasa Result
$results = $result->getResult($query);

// Afișează rezultatele într-un tabel
if (!empty($results)) {
    echo '<table border="1">';
    echo '<thead><tr>';
    // Afișăm capul tabelului
    foreach (array_keys($results[0]) as $column) {
        echo "<th>" . htmlspecialchars($column) . "</th>";
    }
    echo '</tr></thead><tbody>';

    // Afișăm datele
    foreach ($results as $row) {
        echo '<tr>';
        foreach ($row as $value) {
            echo "<td>" . htmlspecialchars($value) . "</td>";
        }
        echo '</tr>';
    }

    echo '</tbody></table>';
} else {
    echo "Nu s-au găsit rezultate.";
}

