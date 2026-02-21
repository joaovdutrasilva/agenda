<?php
try {
    include_once 'conexao.php';
    session_start();

    $title = $_POST["cad_title"];
    $color = $_POST["cad_color"];
    $start = $_POST["cad_start"];
    $end = $_POST["cad_end"];
    $id_usuario = $_SESSION["id"];

    $sql = "INSERT INTO events (title, color, start, end, id_usuario) VALUES ('$title', '$color', '$start', '$end', '$id_usuario')";
    $result = $conn->query($sql);

    if ($result) {
        $retorna = ['status' => true, 'msg' => 'Evento cadastrado com sucesso!', 'title' => $title, 'color' => $color, 'start' => $start, 'end' => $end];
    } else {
        $retorna = ['status' => false, 'msg' => 'Erro: Evento não cadastrado!'];
    }
    
    // Converter o array em objeto e retornar para o JavaScript
    echo json_encode($retorna);

} catch (PDOException $e) {
    echo 'Erro: ' . $e->getMessage();
    exit();
}
?>