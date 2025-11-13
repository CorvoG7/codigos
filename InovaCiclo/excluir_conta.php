<?php
session_start();
include("conexao.php");

// Verifica se o usuário está logado
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// 1. Opcional, mas recomendado: buscar o caminho da foto de perfil para excluí-la do servidor
$sql_select = "SELECT foto_perfil FROM usuario WHERE codigo = ?";
$stmt_select = $conn->prepare($sql_select);
if($stmt_select) {
    $stmt_select->bind_param("i", $user_id);
    $stmt_select->execute();
    $result = $stmt_select->get_result();
    if($row = $result->fetch_assoc()){
        if(!empty($row['foto_perfil']) && file_exists($row['foto_perfil'])){
            unlink($row['foto_perfil']); // Apaga o arquivo da imagem
        }
    }
    $stmt_select->close();
}


// 2. Prepara e executa a exclusão do registro do usuário no banco de dados
$sql_delete = "DELETE FROM usuario WHERE codigo = ?";
$stmt_delete = $conn->prepare($sql_delete);

if ($stmt_delete) {
    $stmt_delete->bind_param("i", $user_id);
    
    if ($stmt_delete->execute()) {
        // Exclusão bem-sucedida
        
        // Destrói todas as informações da sessão
        session_unset();
        session_destroy();
        
        // Redireciona para a página de login com uma mensagem de sucesso
        header("Location: login.php?exclusao=sucesso");
        exit;
    } else {
        // Se houver um erro, redireciona de volta para o perfil com uma mensagem de erro
        header("Location: perfil.php?erro=exclusao");
        exit;
    }
    
    $stmt_delete->close();
}

$conn->close();

?>
