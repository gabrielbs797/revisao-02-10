<?php
// $_POST guarda os dados quando enviados por POST
// $_SERVER guarda dados do servidor e da requisição
if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $nome = $_POST["nome"];

    $semestre = $_POST["semestre"];

    $semestresfaltando = 6 - $_POST["semestre"];

    $numero = $_POST["numero"];

    $vezes2 = $_POST["numero"] * 2;

    $vezes3 = $_POST["numero"] * 3;

    $vezes4 = $_POST["numero"] * 4;

    $vezes5 = $_POST["numero"] * 5;

    $vezes6 = $_POST["numero"] * 6;

    $vezes7 = $_POST["numero"] * 7;

    $vezes8 = $_POST["numero"] * 8;

    $vezes9 = $_POST["numero"] * 9;

    $vezes10 = $_POST["numero"] * 10;
} else {
    echo "<h1 style='color: red;'>O servidor retornou um erro ao receber o formulário.</h1>";

    echo "<p>POST não recebeu uma requisição do tipo 'POST'.</p>";
}
?>

<!DOCTYPE html>

<html lang="pt-BR">

<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

    <meta charset="UTF-8">
    
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Resposta do formulário - Reposição 02/10</title>
</head>

<body style="display: flex; gap: 2rem; padding: 1rem;">
    <div class="card" style="width: 18rem;">

        <img src="fatec.jpg" class="card-img-top" alt="Guarita da Fatec Jaú">

        <div class="card-body">
            <h5 class="card-title"><?= $nome; ?></h5>

            <p class="card-text">Você está no <?= $semestre; ?>º semestre, restando <?= $semestresfaltando; ?> semestre(s) para conclusão do curso.</p>
        </div>
    </div>

     <table class="table">
        <tr>
            <th>Número</th>

            <th>Multiplicador</th>

            <th>Total</th>
        </tr>

        <tr>
            <td><?= $numero; ?></td>

            <td>0</td>

            <td>0</td>
        </tr>

        <tr>
            <td><?= $numero; ?></td>

            <td>1</td>

            <td><?= $numero; ?></td>
        </tr>

        <tr>
            <td><?= $numero; ?></td>

            <td>2</td>
            
            <td><?= $vezes2; ?></td>
        </tr>

        <tr>
            <td><?= $numero; ?></td>

            <td>3</td>
            
            <td><?= $vezes3; ?></td>
        </tr>

        <tr>
            <td><?= $numero; ?></td>

            <td>4</td>
            
            <td><?= $vezes4; ?></td>
        </tr>

        <tr>
            <td><?= $numero; ?></td>

            <td>5</td>
            
            <td><?= $vezes5; ?></td>
        </tr>

        <tr>
            <td><?= $numero; ?></td>

            <td>6</td>
            
            <td><?= $vezes6; ?></td>
        </tr>

        <tr>
            <td><?= $numero; ?></td>

            <td>7</td>
            
            <td><?= $vezes7; ?></td>
        </tr>

        <tr>
            <td><?= $numero; ?></td>

            <td>8</td>
            
            <td><?= $vezes8; ?></td>
        </tr>

        <tr>
            <td><?= $numero; ?></td>

            <td>9</td>
            
            <td><?= $vezes9; ?></td>
        </tr>

        <tr>
            <td><?= $numero; ?></td>

            <td>10</td>
            
            <td><?= $vezes10; ?></td>
        </tr>
    </table>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>