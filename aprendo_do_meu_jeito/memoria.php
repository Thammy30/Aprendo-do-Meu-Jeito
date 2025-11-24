<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.html");
    exit();
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Jogo da Memória - Aprendo do Meu Jeito</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="style.css">

    <style>
        .game-board {
            width: 600px;
            margin: auto;
            display: grid;
            grid-template-columns: repeat(4, 120px);
            gap: 15px;
            margin-top: 40px;
        }

        .card {
            width: 120px;
            height: 120px;
            background: #3b82f6;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0;
            cursor: pointer;
            transition: background 0.3s;
        }

        .card img {
            width: 80px;
            display: none;
        }

        .card.revealed {
            background: #ffffff;
        }

        .card.revealed img {
            display: block;
        }

        #msg {
            text-align: center;
            font-size: 24px;
            margin-top: 20px;
            font-weight: bold;
        }
    </style>

</head>
<body>

<h1 style="text-align:center;">Jogo da Memória</h1>
<p style="text-align:center;">Encontre todos os pares para ganhar uma estrelinha ⭐</p>
<a href="painel_aluno.php">Voltar ao Painel</a>

<div class="game-board" id="board"></div>

<p id="msg"></p>

<script src="script_memoria.js"></script>

</body>
</html>
