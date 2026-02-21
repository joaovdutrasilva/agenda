<?php
try {
    include_once 'conexao.php';

    $nome = $_POST["nome"];
    $texto = $_POST["texto"];
    $id = $_POST["id"];
?>
    <!DOCTYPE html>
    <html lang="pt-br">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title><?php $nome ?></title>
        <link rel="stylesheet" href="../css/notas.css">
        <link rel="stylesheet" href="../css/editor.css">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet"
            integrity="sha384-rbsA2VBKQhggwzxH7pPCaAqO46MgnOM80zW1RWuH61DGLwZJEdK2Kadq2F9CUG65" crossorigin="anonymous">
        <link href='https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.1/font/bootstrap-icons.css' rel='stylesheet'>
        <!-- Scripts necessários -->
        <script src="https://cdn.jsdelivr.net/npm/@editorjs/editorjs@latest"></script>
        <script src="https://cdn.jsdelivr.net/npm/@editorjs/header@latest"></script>
        <script src="https://cdn.jsdelivr.net/npm/@editorjs/list@latest"></script>
        <script src="https://cdn.jsdelivr.net/npm/@editorjs/paragraph@latest"></script>
    </head>

    <body>
        <div class="agrupa-tudo">
            <!-- Menu Lateral -->
            <aside class="sidebar">
                <div class="account-info">
                    <div class="account-avatar"></div>
                    <span>Usuario</span>
                </div>
                <nav>
                    <ul>
                        <li><a href="#">Pesquisar</a></li>
                        <li><a href="../html/config.html">Configurações</a></li>
                        <li><a href="../html/notas.html">Minhas notas</a></li>
                        <li><a href="../html/calendar.html">Calendário</a></li>
                        <li><a href="#">Lixeira</a></li>
                    </ul>
                </nav>
            </aside>

            <!-- Área Principal -->
            <form action="../php/editarNota.php" method="POST">
                <main>
                    <input id="txtNome" name="nome" value="<?php echo $nome; ?>">
                    <input id="txtNota" name="texto" value="<?php echo $texto; ?>" hidden>
                    <input name="idNota" value="<?php echo $id; ?>" style="display: none;">
                    <div id="editorjs"></div>
                    <script src="../js/editor.js"></script>
                    <button type="submit" class="btn btn-primary">SALVAR</button>
                    <button type="button" onclick="location.href='../html/notas.html'" class="btn btn-warning">CANCELAR</button>
                </main>
            </form>
        </div>
    </body>

    </html>
<?php
} catch (PDOException $e) {
    echo 'Erro: ' . $e->getMessage();
    exit();
}
?>