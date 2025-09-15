<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro de nome e idade</title>
</head>
<body>
    <form action="processa.php" method="post">
        <label for="nome">Nome:</label>
       
        <input type="text" name="nome"><br>
        <label for="idade">Idade:</label> 
        <input type="number" name="idade"><br>
       
        
        <label for="interesse">Tem interesse em participar?</label>
        <br>
        <select name="interesse" required>
            <option value="">--Selecione--</option>
            <option value="sim">Sim</option>
            <option value="nao">Não</option>
        </select><br><br>

        <input type="submit" value="Enviar">

    
    </form>
