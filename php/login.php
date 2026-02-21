<?php
try {
    include_once 'conexao.php';
    session_start();

    $email = $_POST["txtEmail"];
    $senha = $_POST["txtSenha"];


    // Consulta SQL para selecionar os dados da tabela 'xyz'
    $sql = "SELECT * FROM Usuário WHERE Email = '$email' AND Senha = '$senha';";
    $result = $conn->query($sql);
    if ($result->num_rows > 0) {
        // Obtém o primeiro resultado como um array associativo
        $row = $result->fetch_assoc();
        // Acessa o valor específico pelo nome da coluna
        $_SESSION["nome"] = $row["Nome"];
        $_SESSION["email"] = $email;
        $_SESSION["senha"] = $senha;
        $_SESSION["id"] = $row["id"];
?>
        <script>
            window.location = "../html/notas.html"
        </script>
    <?php
    } else {
    ?>
        <script>
            alert("Dados incorretos")
            window.location = "../html/index.html"
        </script>
<?php
    }
} catch (PDOException $e) {
    echo 'Erro: ' . $e->getMessage();
    exit();
}
?>