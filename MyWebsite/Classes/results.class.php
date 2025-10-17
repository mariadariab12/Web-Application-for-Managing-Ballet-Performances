<?php

class Result extends Dbh { 

    public function getResult($query) {
        // Conectarea la baza de date
        $conn = $this->connect();

        if ($conn === false) {
            die('Connection failed: ' . print_r(sqlsrv_errors(), true));
        }

        // Executăm interogarea
        $stmt = sqlsrv_query($conn, $query);

        if (!$stmt) {
            die(print_r(sqlsrv_errors(), true));
        }

        $results = [];

        // Iterăm prin rezultate
        while ($obj = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
            $row = [];

            // Iterăm prin fiecare coloană din obiectul rezultat
            foreach ($obj as $key => $value) {
                $row[$key] = $value ?? null; // Adăugăm valoarea sau null
            }

            $results[] = $row; // Adăugăm rândul la rezultatele finale
        }

        sqlsrv_free_stmt($stmt); // Eliberăm resursa
        return $results; // Returnăm rezultatele
    }
}