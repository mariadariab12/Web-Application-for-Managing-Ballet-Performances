<?php

class Show extends Dbh {

    public function getShow($table, $colResults) {
        $conn = $this->connect();

        if ($conn === false) {
            die('Connection failed: ' . print_r(sqlsrv_errors(), true));
        }

        // Validăm numele tabelului și coloanele pentru a preveni SQL Injection
        $table = htmlspecialchars($table); // Prevenim caractere speciale
        $columnsList = implode(', ', array_map(function ($col) {
            return htmlspecialchars($col); // Sanitizare pentru numele coloanelor
        }, $colResults));

        // Construim interogarea SQL
        $query = "SELECT $columnsList FROM $table";

        // Executăm interogarea
        $stmt = sqlsrv_query($conn, $query);

        if (!$stmt) {
            die(print_r(sqlsrv_errors(), true));
        }

        $results = [];

        // Iterăm rezultatele
        while ($obj = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
            $row = [];
            foreach ($colResults as $column) { 
                $row[$column] = $obj[$column] ?? null; // Adăugăm valoarea sau null
            }
            $results[] = $row;
        }

        sqlsrv_free_stmt($stmt); // Eliberăm resursa
        return $results; // Returnăm rezultatele ca array
    }
}
