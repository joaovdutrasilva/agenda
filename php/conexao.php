<?php
    $host = 'localhost';
    $dbname = 'stratify_db';
    $username = 'stratify';
    $password = '#O&XAqQ5$Z';

    $conn = new mysqli($host, $username, $password, $dbname);

    if ($conn->connect_error) {
        die("Falha na conexÃ£o: " . $conn->connect_error);
    }
?>