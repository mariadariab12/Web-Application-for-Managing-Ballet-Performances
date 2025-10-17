<?php
// Include fișierele necesare
include "../Classes/dbh.class.php";
include "../Classes/show.class.php";

// Creează o instanță a clasei Show
$show = new Show();

// Numele tabelului și coloanele pe care vrei să le afișezi
$table = 'spectacol';
$columns = ['titlu', 'descriere', 'durata'];

// Obține rezultatele
$results = $show->getShow($table, $columns);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Spectacole</title>
    <link rel="stylesheet" href="../css/buttons.css"> <!-- Adaugă un fișier CSS dacă ai -->
</head>
<body>
    <h1>Spectacole</h1>
    <table border="1">
        <thead>
            <tr>
                <th>Titlu</th>
                <th>Descriere</th>
                <th>Durata</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($results as $row): ?>
                <tr>
                    <td><?= htmlspecialchars($row['titlu']) ?></td>
                    <td><?= htmlspecialchars($row['descriere']) ?></td>
                    <td><?= htmlspecialchars($row['durata']) ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

        <!-- Butoane pentru a schimba interogările -->
        <div class="buttons">
        <button class="query-btn" data-query=
        "SELECT s.titlu, s.descriere
        FROM spectacol S 
        WHERE S.id_coregraf IN (SELECT TOP 5 c.id_coregraf
						FROM coregraf C JOIN spectacol_vechi SV ON C.id_coregraf = SV.id_coregraf
						GROUP BY c.id_coregraf
						ORDER BY AVG(SV.nota) DESC)"
        >Spectacole Top 3 Coregrafi</button>
        <div class="buttons">
    <!-- Caseta de text pentru media contributiilor -->
    <label for="media-contributii">Introduceți media contribuțiilor:</label>
    <input type="number" id="media-contributii" name="media-contributii" placeholder="Introduceți valoarea media contributiilor" step="any">

    <!-- Loc pentru a afișa valoarea introdusă -->
    <p id="afisare-media-contributii">Suma introdusă: Nicio valoare încă.</p>

    <!-- Butonul cu query-ul modificat -->
    <button class="query-btn" id="media-contributii-btn" data-query="
    SELECT S.titlu, AVG(SS.contributie) AS Medie_contributie
    FROM spectacol S
    JOIN spectacol_sponsor SS ON SS.id_spectacol = S.id_spectacol
    WHERE S.id_spectacol IN (
        SELECT SS.id_spectacol 
        FROM spectacol_sponsor SS
        GROUP BY SS.id_spectacol
        HAVING AVG(SS.contributie) > 
            (SELECT AVG(SS2.contributie)
            FROM spectacol_sponsor SS2
            WHERE SS2.contributie > 1000)
    )
    GROUP BY S.titlu">Spectacole care au media contributiilor aduse mai mare decat media per total</button>
</div>

<script>
    document.getElementById('media-contributii-btn').addEventListener('click', function() {
        var mediaContributii = document.getElementById('media-contributii').value.trim();
        var query = this.getAttribute('data-query');

        if (mediaContributii) {
            document.getElementById('afisare-media-contributii').innerText = "Suma introdusă: " + mediaContributii;

            query = query.replace("WHERE SS2.contributie > 1000", "WHERE SS2.contributie > " + mediaContributii);
        } else {
            document.getElementById('afisare-media-contributii').innerText = "Suma introdusă: Nicio valoare încă.";
        }

        this.setAttribute('data-query', query);

        console.log(query);
    });
</script>

        <button class="query-btn" data-query=
        "SELECT TOP 3 S.titlu, COUNT(DISTINCT SD.id_dansator) AS numar_dansatori, COUNT(DISTINCT SS.id_sponsor) AS numar_sponsori_gold
        FROM spectacol S
        JOIN spectacol_dansator SD ON S.id_spectacol = SD.id_spectacol
        JOIN spectacol_sponsor SS ON S.id_spectacol = SS.id_spectacol
        JOIN sponsori SP ON SS.id_sponsor = SP.id_sponsor
        WHERE SP.tip = 'golden'
        GROUP BY S.titlu
        ORDER BY numar_dansatori DESC, numar_sponsori_gold DESC

        "
        >Top 3 spectacole cu cei mai mulți dansatori și sponsori gold</button>

    </div>

    <div id="result-container"></div>

    <script src="../JS/buttons.js"></script>
</body>
</html>

