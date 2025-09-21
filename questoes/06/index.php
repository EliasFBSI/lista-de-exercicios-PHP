<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF--8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Página Inicial - Exercícios PHP</title>
    <link rel="stylesheet" href="./../../styles.css">
</head>

<body>

    <header>
        <h2>Questão 06: Ordem Decrescente</h2>
    </header>

    <main>

    <!-- implementação da solução -->
    <form method="post" action="">
        <label for="num1">Digite o primeiro número:</label>
        <input type="number" id="num1" name="num1" required>
        <br>
        <label for="num2">Digite o segundo número:</label>
        <input type="number" id="num2" name="num2" required>
        <br>
        <label for="num3">Digite o terceiro número:</label>
        <input type="number" id="num3" name="num3" required>
        <br>
        <input type="submit" value="Ordenar">
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $numeros = [
            $num1 = $_POST['num1'],
            $num2 = $_POST['num2'],
            $num3 = $_POST['num3']
        ];
        rsort($numeros);
        echo "<h3>Números em ordem decrescente:</h3>" . implode(", ", $numeros);
    }
    ?>

     
    </main>
</body>


</html>