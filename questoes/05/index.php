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
        <h2>Questão 05: Maior de Três Números</h2>
    </header>

    <main>

    <!-- implementação da solução -->
     <form method="post">
        <label for="num1">Digite o primeiro número:</label>
        <input type="number" id="num1" name="num1" required>
        <br><br>
        <label for="num2">Digite o segundo número:</label>
        <input type="number" id="num2" name="num2" required>
        <br><br>
        <label for="num3">Digite o terceiro número:</label>
        <input type="number" id="num3" name="num3" required>
        <br><br>
        <input type="submit" value="Verificar Maior">
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $num1 = $_POST['num1'];
        $num2 = $_POST['num2'];
        $num3 = $_POST['num3'];

        $maior = max($num1, $num2, $num3);

        echo "<h3>O maior número é: " . $maior . "</h3>";
    }
    ?>
     
    </main>
</body>


</html>