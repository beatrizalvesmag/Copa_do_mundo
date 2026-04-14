<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.cdnfonts.com/css/eavm" rel="stylesheet">
                
    <title>Lista de Seleções - Copa do Mundo</title>
</head>
<body>
    <h1> Seleções </h1>
    <table border="1"> 
        <thead>
            <tr>
                <th>Nome</th>
                <th>Grupos</th>
                <th>Titulos</th>
                <th>Criado em</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($times as $time): ?>

            <tr>
                <td><?= htmlspecialchars($time['nome']) ?></td>
                <td><?= htmlspecialchars($time['grupo']) ?></td>
                <td><?= htmlspecialchars($time['titulos']) ?></td>
                <td><?= htmlspecialchars($time['criado_em']) ?></td>
                
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <p> <a href="index.php?action=novo" class="botao">+ Cadastrar Nova Seleção</a></p>
    

</body>
</html>