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
        <h2>Questão 10: Calculando as Horas</h2>
    </header>

    <main>

    <!-- implementação da solução -->
     <form method="post">
        <label for="segundos">Digite a duração do tempo em segundos:</label>
        <input type="number" id="segundos" name="segundos" min="0" required>
        <button type="submit">Calcular</button>
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $totalSegundos = intval($_POST["segundos"]);
        $horas = intdiv($totalSegundos, 3600);
        $minutos = intdiv($totalSegundos % 3600, 60);
        $segundos = $totalSegundos % 60;

        echo "<h3>Resultado:</h3>";
        echo "<p>$totalSegundos segundos equivalem a $horas horas, $minutos minutos e $segundos segundos.</p>";
    }
    ?>
    
     
    </main>
</body>


</html>