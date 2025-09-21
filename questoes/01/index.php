<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Página Inicial - Exercícios PHP</title>
    <link rel="stylesheet" href="./../../styles.css">
</head>

<body>

    <header>
        <h2>Questão 1: Antecessor de um Valor</h2>
    </header>

    <main>
        <?php
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (isset($_POST['valor']) && $_POST['valor'] !== '') {
                $valor = (int) $_POST['valor'];
                $antecessor = $valor - 1;

                echo "<p>O antecessor de <strong>{$valor}</strong> é <strong>{$antecessor}</strong>.</p>";
            } else {
                echo "<p style='color:red'>Por favor, insira um número válido.</p>";
            }
        }
        ?>

        <form method="post">
            <label>Digite um número:
                <input type="number" name="valor" required>
            </label>
            <button type="submit">Calcular</button>
        </form>
    </main>
</body>
</html>
