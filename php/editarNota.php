<?php
try {
    include_once 'conexao.php';
    session_start();

    $nome = $_POST["nome"];
    $texto = $_POST["texto"];
    $id = $_POST["idNota"];
    $idUsuario = $_SESSION["id"];

    $sql = "UPDATE Nota SET Nome = '$nome', Texto = '$texto' WHERE UsuarioID = '$idUsuario' AND ID = '$id'";
    $result = $conn->query($sql);

    if ($result) {
?>
        <script>
            alert("Nota salva")
            window.location = "../html/notas.html"
        </script>
    <?php
    } else {
    ?>
        <script>
            alert("DEU ERRADO")
        </script>
<?php
    }
} catch (PDOException $e) {
    echo 'Erro: ' . $e->getMessage();
    exit();
}
?>