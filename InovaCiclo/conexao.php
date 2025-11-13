




<?php
// Credenciais do banco de dados (não alteradas)
$servername = "sql304.infinityfree.com"; 
$username = "if0_38497020"; 
$password = "aElS1ThzuvpwFh"; 
$dbname = "if0_38497020_inovaciclo"; 

// Cria a conexão
$conn = new mysqli($servername, $username, $password, $dbname);

// Verifica a conexão
if ($conn->connect_error) {
    // Para ambientes de produção, não mostre detalhes do erro ao usuário
    // Apenas registre o erro e exiba uma mensagem genérica
    error_log("Falha na conexão com o banco de dados: " . $conn->connect_error);
    die("Desculpe, estamos enfrentando problemas técnicos. Por favor, tente novamente mais tarde.");
}

// Define o charset para UTF-8 (recomendado para suportar caracteres especiais)
if (!$conn->set_charset("utf8mb4")) {
    error_log("Erro ao definir o charset UTF-8: " . $conn->error);
}

// Nota: A variável $conn está agora no escopo global e pode ser acessada
// por qualquer arquivo que inclua este arquivo de conexão.










/*
function conectarBanco() {

  $servername = "sql304.infinityfree.com"; 
  $username = "if0_38497020";           
  $password = "aElS1ThzuvpwFh";           
  $dbname = "if0_38497020_inovaciclo";      

  // Cria a conexão
  $conn = new mysqli($servername, $username, $password, $dbname);

  // Verifica a conexão
  if ($conn->connect_error) {
      error_log("Falha na conexão com o banco de dados: " . $conn->connect_error);
      die("Desculpe, estamos enfrentando problemas técnicos. Por favor, tente novamente mais tarde.");
  }

  // Define o charset para UTF-8 (recomendado para suportar caracteres especiais)
  if (!$conn->set_charset("utf8mb4")) {
      error_log("Erro ao definir o charset UTF-8: " . $conn->error);
   
  }
}

*/
?>