<?php
// Include fișierele necesare
include "../Classes/dbh.class.php";
include "../Classes/show.class.php";

// Creează o instanță a clasei Show
$show = new Show();

// Numele tabelului și coloanele pe care vrei să le afișezi
$table = 'sponsori';
$columns = ['nume_sponsor', 'tip'];

// Obține rezultatele
$results = $show->getShow($table, $columns);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sponsori</title>
    <link rel="stylesheet" href="../css/buttons.css"> <!-- Adaugă un fișier CSS dacă ai -->
</head>
<body>
    <h1>Sponsori</h1>
    <table border="1">
        <thead>
            <tr>
                <th>Nume</th>
                <th>Tip</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($results as $row): ?>
                <tr>
                    <td><?= htmlspecialchars($row['nume_sponsor']) ?></td>
                    <td><?= htmlspecialchars($row['tip']) ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

        <!-- Butoane pentru a schimba interogările -->
        <div class="buttons">
        <button class="query-btn" data-query=
        "SELECT TOP 3 SP.nume_sponsor, COUNT(DISTINCT SS.id_spectacol) AS numar_spectacole
        FROM sponsori SP
        JOIN spectacol_sponsor SS ON SP.id_sponsor = SS.id_sponsor
        JOIN spectacol S ON SS.id_spectacol = S.id_spectacol
        WHERE SS.contributie > 1000
        GROUP BY SP.nume_sponsor
        ORDER BY numar_spectacole DESC"
        >Top 3 sponsori care au susținut cele mai multe spectacole cu contribuții mai mari de 1000</button>

        <button class="query-btn" data-query=
        "SELECT TOP 5 SP.nume_sponsor, SUM(SS.contributie) AS Contributie_Totala
        FROM sponsori SP 
        JOIN spectacol_sponsor SS ON SP.id_sponsor = SS.id_sponsor
        GROUP BY SP.nume_sponsor
        ORDER BY SUM(SS.contributie) DESC

        "
        >Top sponsori după contribuția totală oferită</button>

    </div>

    <div id="result-container"></div>

    <script src="../JS/buttons.js"></script>
</body>
</html>

