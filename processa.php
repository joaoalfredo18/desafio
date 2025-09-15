<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $nome = $_POST['nome'];
        $idade = $_POST['idade'];
         $interesse = $_POST['interesse'];


       if (!empty($nome) && is_numeric($idade) && !empty($interesse)) {
        echo "Olá, $nome!<br>";
        echo "Idade: $idade anos<br>";

        if ($interesse === "sim") {
            echo " Parabéns! Sua inscrição no evento foi confirmada. <br>";
        } else {
            echo " Que pena! Talvez na próxima você participe...  <br>";
        }
    } else {
        echo "Dados inválidos! Por favor, preencha todos os campos corretamente.<br>";
        echo "<a href='index.php'>Voltar</a>";
    }
} else {
    echo "<p>Formulário não enviado!</p>";
}

    ?>
    
 

</body>
</html>
</body>
</html>