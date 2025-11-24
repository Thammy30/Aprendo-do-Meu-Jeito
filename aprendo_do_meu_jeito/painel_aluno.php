<?php
session_start();

$db_conexao_path = __DIR__ . DIRECTORY_SEPARATOR . "db_conexao.php";

if (!file_exists($db_conexao_path)) {
    die("Erro fatal: O arquivo de conexão com o banco de dados 'db_conexao.php' não foi encontrado no local esperado.");
}

require_once $db_conexao_path;

if (!isset($_SESSION['user_id'])) {
    header("Location: login.html");
    exit();
}

$aluno_id = $_SESSION['user_id'];
$nome_aluno = $_SESSION['user_name'];

$stmt = $mysqli->prepare("SELECT estrelinhas FROM alunos WHERE id = ?");

if ($stmt === false) {
    die("Erro na preparação da consulta SQL: " . $mysqli->error);
}

$stmt->bind_param("i", $aluno_id);
$stmt->execute();
$stmt->bind_result($estrelinhas);
$stmt->fetch();
$stmt->close();

?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Painel do Aluno - Aprendo do Meu Jeito</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <h1>Bem-vindo(a), <?php echo htmlspecialchars($nome_aluno); ?>!</h1>
    <p>Este é o seu painel de atividades.</p>
    
    <div style="background-color: #d1fae5; padding: 20px; border-radius: 8px; width: 320px;">
        <h2>Suas Recompensas:</h2>
        <p style="font-size: 24px; color: #f59e0b;">
            Você tem <strong><?php echo (int)$estrelinhas; ?></strong> estrelinhas! ⭐
        </p>
    </div>

    <br><br>

    <h2>Atividades Disponíveis</h2>

    <ul style="font-size: 20px; line-height: 36px;">
        <li><a href="atividade_cores.html">🎨 Atividade de Cores</a></li>
        <li><a href="atividade_formas.html">🟦 Atividade de Formas</a></li>
        <li><a href="atividade_letras.html">🔤 Atividade de Letras</a></li>
        <li><a href="memoria.php">🧠 Jogo da Memória</a></li>
        <li><a href="leitura_guiada.php">📖 Leitura Guiada com Áudio</a></li>
    </ul>

    <br><br>

    <a href="logout.php" style="color: #991b1b; font-size: 18px;">Sair (Logout)</a>

</body>
</html>

