<?php
try {
    include_once 'conexao.php';

    $nome = $_POST["txtNome"];
    $email = $_POST["txtEmail"];
    $senha = $_POST["txtSenha"];
    $confirmasenha = $_POST["txtConfirmaSenha"];

    if ($senha === $confirmasenha) {

        // Consulta SQL para selecionar os dados da tabela 'xyz'
        $sql = "INSERT INTO Usuário (Nome, Email, Senha) VALUES ('$nome', '$email', '$senha')";
        $result = $conn->query($sql);

        if ($result) {
?>
            <script>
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
    } else {
        ?>
        <script>
            alert("Senhas diferentes entre si!")
            window.history.back()
        </script>
<?php
    }
} catch (PDOException $e) {
    echo 'Erro: ' . $e->getMessage();
    exit();
}
?>