<?php
// Include fișierele necesare
include "../Classes/dbh.class.php";
include "../Classes/show.class.php";

// Creează o instanță a clasei Show
$show = new Show();

// Numele tabelului și coloanele pe care vrei să le afișezi
$table = 'spectacol_vechi';
$columns = ['titlu', 'feedback', 'nota'];

// Obține rezultatele
$results = $show->getShow($table, $columns);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Feedback Spectacole</title>
    <link rel="stylesheet" href="../css/buttons.css"> <!-- Adaugă un fișier CSS dacă ai -->
</head>
<body>
    <h1>Feedback Spectacole</h1>
    <table border="1">
        <thead>
            <tr>
                <th>Titlu</th>
                <th>Feedback</th>
                <th>Nota</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($results as $row): ?>
                <tr>
                    <td><?= htmlspecialchars($row['titlu']) ?></td>
                    <td><?= htmlspecialchars($row['feedback']) ?></td>
                    <td><?= htmlspecialchars($row['nota']) ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

        <!-- Butoane pentru a schimba interogările -->
        <div class="buttons">
        <button class="query-btn" data-query=
        "SELECT SV.titlu, SV.nota
        FROM spectacol_vechi SV 
        WHERE SV.nota > (SELECT AVG(SV2.nota)
                        FROM spectacol_vechi SV2
                        WHERE SV2.nota > 5)"
        >Nota > media - note>5 </button>


    </div>

    <div id="result-container"></div>

    <script src="../JS/buttons.js"></script>
</body>
</html>

