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
        <h2>Questão 03: Horas trabalhadas</h2>
    </header>

    <main>
         <!-- implementação da solução -->
        <form method="post">
            <label for="valor_hora">Quanto você ganha por hora? (R$)</label>
            <input type="number" step="0.01" name="valor_hora" id="valor_hora" required>
            <br><br>
            <label for="horas_trabalhadas">Número de horas trabalhadas no mês:</label>
            <input type="number" name="horas_trabalhadas" id="horas_trabalhadas" required>
            <br><br>
            <button type="submit">Calcular Salário</button>
        </form>

        <?php
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $valor_hora = floatval($_POST['valor_hora']);
            $horas_trabalhadas = floatval($_POST['horas_trabalhadas']);
            $salario = $valor_hora * $horas_trabalhadas;
            echo "<h3>Seu salário no mês é: R$ " . number_format($salario, 2, ',', '.') . "</h3>";
        }
        ?>

   
     
    </main>
</body>


</html>