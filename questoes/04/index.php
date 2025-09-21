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
        <h2>Questão 04: Tinta para Pintura</h2>
    </header>

    <main>

    <!-- implementação da solução -->
     <form method="post">
        <label for="area">Digite a área em metros quadrados a ser pintada:</label>
        <input type="number" id="area" name="area" required>
        <br><br>
        <input type="submit" value="Calcular">
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $area = $_POST["area"];
        $litros = $area / 3;
        $latas = ceil($litros / 18);
        $custo = $latas * 80;
        echo "<h3>Resultado:</h3>";
        echo "<p>Área a ser pintada: " . $area . " m²</p>";
        echo "<p>Litros de tinta necessários: " . number_format($litros, 2) . " litros</p>";
        echo "<p>Número de latas de tinta a serem compradas: " . $latas . "</p>";
        echo "<p>Custo total: R$ " . number_format($custo, 2) . "</p>";
    }
    ?>   
     
    </main>
</body>


</html>