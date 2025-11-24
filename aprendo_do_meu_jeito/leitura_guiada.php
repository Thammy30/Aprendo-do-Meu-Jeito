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
<title>Leitura Guiada - Aprendo do Meu Jeito</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="stylesheet" href="style.css">

<style>
.container {
    max-width: 700px;
    margin: auto;
    background: #f1f5f9;
    padding: 20px;
    border-radius: 12px;
}
.story-box {
    margin-top: 25px;
    padding: 18px;
    background: #fff;
    border-radius: 10px;
}
button { padding: 10px 18px; font-size: 18px; margin-top: 10px; }
#msg { font-weight: bold; margin-top: 15px; font-size: 20px; }
</style>

</head>

<body>

<h1 style="text-align:center;">📖 Leitura Guiada</h1>
<p style="text-align:center;">Escolha uma história e clique no botão para ouvir.</p>
<a href="painel_aluno.php">Voltar ao Painel</a>

<div class="container">

    <label><strong>Escolha uma história:</strong></label>
    <select id="historia">
    <option value="1">O Passarinho que Não Sabia Cantar</option>
    <option value="2">O Peixinho Brilhante</option>
    <option value="3">A Aventura da Borboletinha Azul</option>
    <option value="4">O Cachorrinho Corajoso</option>
    <option value="5">O Gatinho e as Cores</option>
</select>

    <div id="texto" class="story-box"></div>

    <audio id="audio" controls style="width: 100%; margin-top: 15px;">
        Seu navegador não suporta áudio HTML5.
    </audio>

    <button id="concluir" disabled>Concluir Leitura</button>
    <p id="msg"></p>

</div>

<script src="script_leitura.js"></script>

</body>
</html>
