<?php
try {
    session_start();
    $dados = [
        "nome" => $_SESSION["nome"],
        "email" => $_SESSION["email"],
        "senha" => $_SESSION["senha"],
        "id" => $_SESSION["id"]
    ];
    header('Content-Type: application/json');
    echo json_encode($dados);
    return $dados;
} catch (PDOException $e) {
    echo 'Erro: ' . $e->getMessage();
    exit();
}
