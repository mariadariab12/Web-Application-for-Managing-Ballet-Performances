<?php
// Include fișierele necesare
include "../Classes/dbh.class.php";
include "../Classes/show.class.php";

// Creează o instanță a clasei Show
$show = new Show();

// Numele tabelului și coloanele pe care vrei să le afișezi
$table = 'coregraf';
$columns = ['nume_coregraf', 'premii_coregraf'];

// Obține rezultatele
$results = $show->getShow($table, $columns);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Coregrafi</title>
    <link rel="stylesheet" href="../css/buttons.css"> <!-- Adaugă un fișier CSS dacă ai -->
</head>
<body>
    <h1>Lista Coregrafilor</h1>
    <table border="1">
        <thead>
            <tr>
                <th>Nume</th>
                <th>Premii</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($results as $row): ?>
                <tr>
                    <td><?= htmlspecialchars($row['nume_coregraf']) ?></td>
                    <td><?= htmlspecialchars($row['premii_coregraf']) ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

        <!-- Butoane pentru a schimba interogările -->
        <div class="buttons">
        <button class="query-btn" data-query=
        "SELECT TOP 5 c.nume_coregraf, AVG(SV.nota) as Medie_nota
        FROM coregraf C JOIN spectacol_vechi SV ON C.id_coregraf = SV.id_coregraf
        GROUP BY c.nume_coregraf
        ORDER BY AVG(SV.nota) DESC"
        >Top 3 coregrafi - medie note</button>

        <button class="query-btn" data-query=
        "SELECT TOP 5 C.nume_coregraf, COUNT(*) AS Nr_Spectacole
        FROM coregraf C 
        JOIN spectacol_vechi SV ON C.id_coregraf = SV.id_coregraf
        GROUP BY C.nume_coregraf
        ORDER BY COUNT(*) DESC"
        >Top coregrafi după numărul de spectacole coregrafiate</button>







    </div>

    <div id="result-container"></div>

    <script src="../JS/buttons.js"></script>
</body>
</html>

