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
        <h2>Questão 09: Dias de Vida</h2>
    </header>

    <main>

    <!-- implementação da solução -->
     <form method="post">
        <label for="nome">Digite seu nome:</label>
        <input type="text" id="nome" name="nome" required>
        <br><br>
        <label for="idade">Digite sua idade (em anos completos):</label>
        <input type="number" id="idade" name="idade" min="0" required>
        <br><br>
        <input type="submit" value="Calcular Dias de Vida">
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $nome = htmlspecialchars($_POST['nome']);
        $idade = (int)$_POST["idade"];
        $diasDeVida = $idade * 365;

        echo "<p>Olá, $nome! Você tem aproximadamente $diasDeVida dias de vida.</p>";
    }
    ?>
     
    </main>
</body>


</html>