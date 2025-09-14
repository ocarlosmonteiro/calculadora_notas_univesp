<?php
$resultado = "";
$situacao = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    include "src/php/calculo.php";
}
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" type="text/css" href="src/css/reset.css">
    <link rel="stylesheet" type="text/css" href="src/css/style.css">
    <link rel="stylesheet" type="text/css" href="src/css/responsive.css">
    <link rel="shortcut icon" href="src/img/icon.png" type="image/x-icon">
    <title>Calculadora de notas Univesp</title>
</head>

<body>
    <header>
        <div class="logo">
            <a href="https://univesp.br/" target="_blank">
                <img src="https://univesp.br/sites/58f6506869226e9479d38201/theme/images/logo-univesp.png?1746625787" alt="Logomarca da Univesp" srcset="">
            </a>

        </div>

    </header>

    <main>

        <section class="calculadora">
            <h1>Calculadora de Média da Univesp</h1>

            <form action="index.php" method="post">
                <section class="box-notas" id="nota-prova">
                    <label for="">Nota da prova:</label>
                    <input type="number" name="nota_prova" id="nota_prova" required min="0" max="10" step="0.01">
                </section>

                <section class="box-notas" id="media-atividades">
                    <label for="">Média das atividades do AVA:</label>
                    <input type="number" name="media_ava" id="media_ava" required min="0" max="10" step="0.01">
                </section>

                <button type="submit">Calcular</button>
            </form>
        </section>


        <section class="resultado">
            <h1>RESULTADO</h1>
            <div class="box-resultado">
                <h2>Nota final:</h2>
                <?php echo $resultado ?>
                <h2>Situação:</h2>
                <?php echo $situacao ?>
            </div>
        </section>


    </main>

    <footer>
        <p><a href="https://github.com/ocarlosmonteiro">Desenvolvido por Carlos Monteiro</a></p>
    </footer>
</body>

</html>