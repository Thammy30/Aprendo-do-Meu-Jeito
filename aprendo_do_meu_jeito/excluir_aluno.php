<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "aprendo_db";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Falha na conexão: " . $conn->connect_error);
}

if (isset($_GET['id']) && !empty($_GET['id'])) {
    $id_aluno = $_GET['id'];

    $sql = "DELETE FROM alunos WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id_aluno); 

    if ($stmt->execute()) {
        header("Location: visualizar_alunos.php?status=deleted");
        exit(); 
    } else {
        echo "Erro ao excluir registro: " . $stmt->error;
    }

    $stmt->close();
} else {
    echo "ID de aluno inválido ou não especificado.";
}

$conn->close();
?>
