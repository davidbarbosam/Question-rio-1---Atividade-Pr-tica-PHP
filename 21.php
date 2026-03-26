<!DOCTYPE html>
<html>
<head>
    <title>Agenda Estudantil</title>
</head>
<body>
    <h2>Cadastro de Compromissos</h2>
    <form method="post" action="">
        <label>Nome:</label>
        <input type="text" name="nome" required><br><br>

        <label>E-mail:</label>
        <input type="email" name="email" required><br><br>

        <label>Idade:</label>
        <input type="number" name="idade" required><br><br>

        <label>Compromisso do dia:</label><br>
        <textarea name="compromisso" rows="4" cols="50" required></textarea><br><br>

        <input type="submit" value="Enviar">
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $nome = $_POST["nome"];
        $email = $_POST["email"];
        $idade = $_POST["idade"];
        $compromisso = $_POST["compromisso"];

        echo "<h3>Dados Recebidos:</h3>";
        echo "Nome: $nome<br>";
        echo "E-mail: $email<br>";
        echo "Idade: $idade<br>";
        echo "Compromisso: $compromisso<br>";
    }
    ?>
</body>
</html>