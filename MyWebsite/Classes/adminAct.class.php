<?php

class AdminActions extends Dbh {

    public function handleRequest($method, $table, $data) {

        // Selectează coloana ID în funcție de tabel
        $idColumn = '';
        switch ($table) {
            case 'coregraf':
                $idColumn = 'id_coregraf';
                break;
            case 'dansator':
                $idColumn = 'id_dansator';
                break;
            case 'spectacol':
                $idColumn = 'id_spectacol';
                break;
            default:
                throw new Exception('Tabel necunoscut!');
        }
    
        // Verifică metoda și apelează funcția corespunzătoare
        switch ($method) {
            case 'insert':
                unset($data[$idColumn]);
                return $this->insertData($table, $data);
            case 'update':
                
                if (!isset($data[$idColumn])) {
                    throw new Exception("ID-ul nu a fost furnizat pentru update.");
                }
                return $this->updateData($table, $idColumn, $data);
            case 'delete':
                // Verifică dacă există ID-ul în datele trimise pentru ștergere
                if (!isset($data[$idColumn])) {
                    throw new Exception("ID-ul nu a fost furnizat pentru ștergere.");
                }
                return $this->deleteData($table, $idColumn, $data[$idColumn]);
            default:
                throw new Exception("Metoda invalidă.");
        }
    }
    

    private function insertData($table, $data) {
        $conn = $this->connect();

        $columns = implode(", ", array_keys($data));
        $placeholders = implode(", ", array_fill(0, count($data), "?"));
        $query = "INSERT INTO $table ($columns) VALUES ($placeholders)";

        $stmt = sqlsrv_query($conn, $query, array_values($data));

        if ($stmt === false) {
            die(print_r(sqlsrv_errors(), true));
        }

        return "Inserare reușită.";
    }

    public function updateData($table, $idColName, $data) {
        $conn = $this->connect();
        if ($conn === false) {
            die('Connection failed: ' . print_r(sqlsrv_errors(), true));
        }
    
        // Construim lista de seturi de coloane = valori
        $setParts = [];
        foreach ($data as $column => $value) {
            if ($column !== $idColName) { // Evităm adăugarea coloanei ID în lista SET
                $setParts[] = "$column = ?";
            }
        }
        

        // Construiți interogarea UPDATE
        $setString = implode(", ", $setParts);
        $query = "UPDATE $table SET $setString WHERE $idColName = ?";
    
        $params = [];

        foreach ($data as $column => $value) {
            if ($column !== $idColName) {
                $params[] = $value; // Adăugăm valoarea în $params dacă coloana nu este idColName
            }
        }
    
        // Adăugăm ID-ul la sfârșit pentru WHERE
        $params[] = $data[$idColName];

    
        // Executăm interogarea
        $stmt = sqlsrv_query($conn, $query, $params);
    
        if ($stmt === false) {
            die('Error in preparing statement: ' . print_r(sqlsrv_errors(), true));
        }
    
        sqlsrv_free_stmt($stmt); // Eliberăm resursa

        return "Update reușit.";
    }
    
    
    
    private function deleteData($table, $idColName, $id) {
        $conn = $this->connect();

        $query = "DELETE FROM $table WHERE $idColName = ?";
        $stmt = sqlsrv_query($conn, $query, [$id]);

        if ($stmt === false) {
            die(print_r(sqlsrv_errors(), true));
        }

        return "Ștergere reușită.";
    }
}
