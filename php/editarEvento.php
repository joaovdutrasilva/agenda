<?php
try {
    include_once 'conexao.php';
    session_start();

    $title = $_POST["edit_title"];
    $color = $_POST["edit_color"];
    $start = $_POST["edit_start"];
    $end = $_POST["edit_end"];
    $id = $_POST["edit_id"];

    $sql = "UPDATE events SET title='$title', color='$color', start='$start', end='$end' WHERE id='$id'";
    $result = $conn->query($sql);

    if ($result) {
        $retorna = ['status' => true, 'msg' => 'Evento cadastrado com sucesso!', 'title' => $title, 'color' => $color, 'start' => $start, 'end' => $end];
    } else {
        $retorna = ['status' => false, 'msg' => 'Erro: Evento não cadastrado!'];
    }
} catch (PDOException $e) {
    echo 'Erro: ' . $e->getMessage();
    exit();
}
?>