<?php
// Include fișierele necesare
include "../Classes/dbh.class.php";
include "../Classes/show.class.php";
include "../Classes/results.class.php";

// Creează instanțele claselor
$show = new Show();
$result = new Result();

// Numele tabelului și coloanele pentru care se vor afișa datele inițiale
$table = 'dansator';
$columns = ['nume_dansator', 'specializare_dansator', 'premii_dansator'];

$results = $show->getShow($table, $columns);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dansatori</title>
    <link rel="stylesheet" href="../css/buttons.css">
</head>
<body>
    <h1>Dansatori</h1>

    <!-- Tabelul mare -->
    <table border="1">
        <thead>
            <tr>
                <th>Nume</th>
                <th>Specializare</th>
                <th>Premii</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($results as $row): ?>
                <tr>
                    <td><?= htmlspecialchars($row['nume_dansator']) ?></td>
                    <td><?= htmlspecialchars($row['specializare_dansator']) ?></td>
                    <td><?= htmlspecialchars($row['premii_dansator']) ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <!-- Butoane pentru a schimba interogările -->
    <div class="buttons">
    <!-- Caseta de text pentru numele dansatorului -->
    <label for="nume-dansator">Căutare dansator:</label>
    <input type="text" id="nume-dansator" name="nume-dansator" placeholder="Introduceti numele dansatorului">

    <!-- Butonul cu query-ul modificat -->
    <button class="query-btn" id="top5-roll1" data-query="
    SELECT TOP 5 D.nume_dansator, COUNT(*) AS Nr_Rol_1 
    FROM dansator D 
    JOIN spectacol_dansator SD ON D.id_dansator = SD.id_dansator 
    WHERE SD.rol = 1 
    GROUP BY D.nume_dansator 
    ORDER BY COUNT(*) DESC
    ">Top 5 nr de Rol 1</button>

    <button class="query-btn" data-query="
    SELECT nume_dansator, specializare_dansator 
    FROM dansator WHERE specializare_dansator = 'Balet modern'">Balet Modern</button>

    <button class="query-btn" data-query="
    SELECT nume_dansator, specializare_dansator, premii_dansator 
    FROM dansator D WHERE premii_dansator LIKE 'Premiul I %'">Premii I</button>

    <button class="query-btn" data-query="
    SELECT D.nume_dansator, D.id_dansator
    FROM dansator D
    WHERE D.id_dansator IN (
        SELECT TOP 3 SD.id_dansator
        FROM spectacol S 
        JOIN spectacol_dansator SD ON SD.id_spectacol = S.id_spectacol
        WHERE SD.rol = 1 
        AND S.id_spectacol IN (
            SELECT S2.id_spectacol
            FROM spectacol_sponsor SS 
            JOIN spectacol S2 ON S2.id_spectacol = SS.id_spectacol
            WHERE SS.contributie > (
                SELECT AVG(SS2.contributie)
                FROM spectacol_sponsor SS2
            )
            GROUP BY S2.id_spectacol
            HAVING COUNT(SS.id_sponsor) >= 3
        )
        GROUP BY SD.id_dansator
        ORDER BY COUNT(S.id_spectacol) DESC
    )">Dansatorii cu rol principal în spectacole sponsorizate semnificativ</button>
</div>

<script>
    document.getElementById('top5-roll1').addEventListener('click', function() {
        var numeDansator = document.getElementById('nume-dansator').value.trim();
        var query = this.getAttribute('data-query');

        if (numeDansator) {
            query = query.replace("WHERE SD.rol = 1", "WHERE SD.rol = 1 AND D.nume_dansator = '" + numeDansator + "'");
        }

        this.setAttribute('data-query', query);

        console.log(query);
    });
</script>








    </div>

    <div id="result-container"></div>

    <script src="../JS/buttons.js"></script>
</body>
</html>
