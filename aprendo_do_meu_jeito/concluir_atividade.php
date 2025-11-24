<?php
session_start();
header("Content-Type: application/json");
ob_clean(); 
$db_conexao_path = __DIR__ . DIRECTORY_SEPARATOR . "db_conexao.php";

if (!file_exists($db_conexao_path)) {
    echo json_encode(["success" => false, "error" => "Erro interno: Arquivo de conexão db_conexao.php não encontrado."]);
    exit(); 
}
require_once $db_conexao_path;

if (!isset($_SESSION['user_id'])) {
    echo json_encode(["success" => false, "error" => "Não está logado"]);
    exit(); 
}
$input = json_decode(file_get_contents("php://input"), true);
$atividade = $input["atividade"] ?? null;

if (!$atividade) {
    echo json_encode(["success" => false, "error" => "Atividade não informada"]);
    exit(); 
}
$aluno_id = $_SESSION["user_id"];
$check = $mysqli->prepare("SELECT id FROM progresso WHERE aluno_id = ? AND atividade = ?");
$check->bind_param("is", $aluno_id, $atividade);
$check->execute();
$check->store_result();

if ($check->num_rows > 0) {
    echo json_encode(["success" => false, "error" => "Atividade já concluída"]);
    $check->close();
    exit(); 
}
$check->close();

$insert = $mysqli->prepare("INSERT INTO progresso (aluno_id, atividade, concluido_em) VALUES (?, ?, NOW())");
$insert->bind_param("is", $aluno_id, $atividade);
$insert->execute();
$insert->close();

$up = $mysqli->prepare("UPDATE alunos SET estrelinhas = estrelinhas + 1 WHERE id = ?");
$up->bind_param("i", $aluno_id);
$up->execute();
$up->close();

echo json_encode(["success" => true]);
exit(); 
?>
