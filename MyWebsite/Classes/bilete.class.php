<?php

class Bilet extends Dbh {

    public function setBilet($id_user, $titlu_spectacol, $loc, $tip, $locatie, $data_ora) {
        
        $conn = $this->connect();
        if ($conn === false) {
            die('Connection failed: ' . print_r(sqlsrv_errors(), true));
        }
        
        $query = 'SELECT S.id_spectacol FROM spectacol S WHERE S.titlu = ?';
        $stmt = sqlsrv_query($conn, $query, [$titlu_spectacol]);

        // Verificăm dacă interogarea a returnat vreun rezultat
        if ($stmt === false) {
            die('Error in query execution: ' . print_r(sqlsrv_errors(), true));
        }

        // Obținem rezultatele
        $row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC);

        // Verificăm dacă există un rezultat
        if ($row) {
            $id_spectacol = $row['id_spectacol']; // Atribuim id_spectacol variabilei
        } else {
            echo "Nu s-a găsit niciun spectacol cu acest titlu.";
        }

        // Eliberăm resursele
        sqlsrv_free_stmt($stmt);

        $query = 'INSERT INTO bilete (id_user, id_spectacol, loc, tip, locatie, data_ora) VALUES (?, ?, ?, ?, ?, ?);';

        $stmt = sqlsrv_query($conn, $query, [$id_user, $id_spectacol, $loc, $tip, $locatie, $data_ora]);

        // $hashedPwd = password_hash($pwd, PASSWORD_DEFAULT);

        if ($stmt === false) {
            die('Error in preparing statement: ' . print_r(sqlsrv_errors(), true));
        }
        else echo "Bilet cumparat la spectacolul " . $titlu_spectacol;
    
        sqlsrv_free_stmt($stmt);

    }
}