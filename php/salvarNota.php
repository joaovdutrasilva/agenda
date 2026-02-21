<?php
try {
    include_once 'conexao.php';
    session_start();

    $nome = $_POST["txtNome"];
    $nota = $_POST["txtNota"];
    $id = $_SESSION["id"];

    $sql = "INSERT INTO Nota (Nome, Texto, UsuarioID) VALUES ('$nome', '$nota', '$id')";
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