<?php 

// IMPLEMENTAR O CÓDIGO AQUI

?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Cadastro</title>
    <link rel="stylesheet" href="css/estilo.css">
</head>

<body>
    <div class="menu">
        <a href="index.php">Início</a>
        <a href="listar.php">Listar</a>
    </div>
    <h2>Edição de Livro</h2>
    <form action="atualizar.php" method="get">
        <input type="hidden" name="id" value="<?php echo $livro['id']; ?>">
        <label>Título:</label><input type="text" name="titulo" value="<?php echo $livro['titulo']; ?>"><br>
        <label>Autor:</label><input type="text" name="autor" value="<?php echo $livro['autor']; ?>"><br>
        <label>Status:</label>
        <select name="status">
            <option value="Disponível" <?php echo ($livro['status'] === 'Disponível') ? 'selected' : ''; ?>>Disponível</option>
            <option value="Emprestado" <?php echo ($livro['status'] === 'Emprestado') ? 'selected' : ''; ?>>Emprestado</option>
        </select><br><br>
        <button type="submit">Salvar</button>
    </form>
</body>

</html>
