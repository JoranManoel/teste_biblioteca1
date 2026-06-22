<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Listagem de Livros</title>
    <link rel="stylesheet" href="css/estilo.css">
</head>
<body>

<div class="container">

    <div class="menu">
        <a href="index.php">Início</a>
        <a href="cadastrar.html">Cadastrar</a>
    </div>

    <div class="card">

        <h2>Livros Cadastrados</h2>

        <table>
            <tr>
                <th>ID</th>
                <th>Título</th>
                <th>Autor</th>
                <th>Status</th>
                <th>Ações</th>
            </tr>

            <?php
            // IMPLEMENTAR O SELECT AQUI
            $livros = [];

            foreach($livros as $livro)
            {
                echo "
                <tr>
                    <td>{$livro['id']}</td>
                    <td>{$livro['titulo']}</td>
                    <td>{$livro['autor']}</td>
                    <td>{$livro['status']}</td>
                    <td>
                        <a class='btn-editar'
                           href='editar.php?id={$livro['id']}'>
                           Editar
                        </a>

                        <a class='btn-excluir'
                           href='excluir.php?id={$livro['id']}'>
                           Excluir
                        </a>
                    </td>
                </tr>
                ";
            }

            ?>

        </table>

    </div>

</div>

</body>
</html>
