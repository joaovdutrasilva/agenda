<?php
try {
    include_once 'conexao.php';
    session_start();

    $id = $_SESSION["id"];
    $idNota = $_GET["idNota"];

    $sql = "DELETE FROM Nota WHERE ID = '$idNota' AND UsuarioID = '$id';";
    $result = $conn->query($sql);

    if ($result) {
?>
        <script>
            alert("Nota apagada")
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