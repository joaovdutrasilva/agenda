<?php

// Incluir o arquivo com a conexão com banco de dados
include_once 'conexao.php';

// Receber o id enviado pelo JavaScript
$idEvento = $_GET['id'];

// Acessa o IF quando exite o id do evento
if (!empty($idEvento)) {

    // Criar a QUERY apagar evento no banco de dados
    $sql = "DELETE FROM events WHERE id=$idEvento";

    // Prepara a QUERY
    $result = $conn->query($sql);

    // Verificar se consegui apagar corretamente
    if($result){
        $retorna = ['status' => true, 'msg' => 'Evento apagado com sucesso!'];
    }else{
        $retorna = ['status' => false, 'msg' => 'Erro: Evento não apagado!'];
    }

} else { // Acessa o ELSE quando o id está vazio
    $retorna = ['status' => false, 'msg' => 'Erro: Necessário enviar o id do evento!'];
}

// Converter o array em objeto e retornar para o JavaScript
echo json_encode($retorna);

