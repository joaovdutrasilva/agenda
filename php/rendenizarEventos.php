<?php
try {
    include_once 'conexao.php';
    session_start();

    $id_usuario = $_SESSION["id"];

    // Consulta SQL para selecionar os dados da tabela 'xyz'
    $sql = "SELECT id, title, color, start, end FROM events WHERE id_usuario = '$id_usuario';";
    $result = $conn->query($sql);
    $eventos = [];

    // Converte os resultados da consulta para um array associativo
    while ($row = $result->fetch_assoc()) {
        $eventos[] = [
            "id" => $row["id"],
            "title" => $row["title"],
            "color" => $row["color"],
            "start" => $row["start"],
            "end" => $row["end"]
        ];
    }

    // Converte o array de eventos em JSON
    header('Content-Type: application/json');
    echo json_encode($eventos);
    return $eventos;
    
} catch (PDOException $e) {
    echo 'Erro: ' . $e->getMessage();
    exit();
}
?>