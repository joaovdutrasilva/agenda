<?php
try {
    include_once 'conexao.php';
    session_start();

    $usuarioID = $_SESSION["id"];

    // Consulta SQL para selecionar os dados da tabela 'xyz'
    $sql = "SELECT * FROM Nota WHERE UsuarioID = '$usuarioID';";
    $result = $conn->query($sql);

    if ($result) {
        $notas = [];
        if ($result->num_rows > 0) {
            // Adicionar cada nota ao array
            while ($row = $result->fetch_assoc()) {
                $notas[] = [
                    "id" => $row["ID"],
                    "nome" => $row["Nome"],
                    "texto" => $row["Texto"],
                    "idUsuario" => $row["UsuarioID"],
                ];
            }
        }

        // Retornar os dados em formato JSON
        header('Content-Type: application/json');
        echo json_encode($notas);

        $conn->close();
    } else {
?>
        <script>
            alert("Errorrrr")
        </script>
<?php
    }
} catch (PDOException $e) {
    echo 'Erro: ' . $e->getMessage();
    exit();
}
?>