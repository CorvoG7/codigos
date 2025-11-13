<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
session_start();
include 'conexao.php'; 

$erro = '';

// Verifica se há uma mensagem de sucesso do cadastro via GET
$mensagem_sucesso_cadastro = '';
if (isset($_GET['cadastro']) && $_GET['cadastro'] === 'sucesso') {
    $mensagem_sucesso_cadastro = 'Cadastro realizado com sucesso! Faça o login para continuar.';
}


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (empty($_POST['email']) || empty($_POST['senha'])) {
        $erro = 'Preencha todos os campos (e-mail e senha).';
    } else {
        // Limpa e valida o e-mail
        $email = trim($_POST['email']);
        $senha_submetida = $_POST['senha'];

        // A consulta SQL para buscar o usuário pelo e-mail
        $sql = "SELECT codigo, nome, senha FROM usuario WHERE email = ?";
  
        $stmt = $conn->prepare($sql);
        
        if ($stmt) {
            $stmt->bind_param("s", $email);
            $stmt->execute();
            $result = $stmt->get_result(); 

            if ($result && $result->num_rows === 1) {
                $user = $result->fetch_assoc();   

                // Verifica se a senha fornecida corresponde ao hash no banco de dados
                if (password_verify($senha_submetida, $user['senha'])) {
                    // Senha correta, login bem-sucedido
                    session_regenerate_id(true); // Previne session fixation
                    
                    $_SESSION['user_id'] = $user['codigo'];
                    $_SESSION['user_nome'] = $user['nome'];

                    // Redireciona para a página principal
                    header('Location: index.php'); 
                    exit;
                } else {
                    // Senha incorreta
                    $erro = 'E-mail ou senha incorretos.';
                }
            } else {
                // Usuário não encontrado
                $erro = 'E-mail ou senha incorretos.';
            }
            $stmt->close();
        } else {
            // Erro na preparação da consulta
            error_log('Erro ao preparar a consulta de login: ' . $conn->error);
            $erro = 'Ocorreu um erro no sistema. Tente novamente mais tarde.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title> 🌱 Login - InovaCiclo</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
  <style>
    :root {
     --primary: #22577a;
    --secondary: #38a3a5;
    --accent: #57cc99;
    --light: #80ed99;
    --lightest: #c7f9cc;
    --dark: #1a3c57;
    --text-dark: #333;
    --text-light: #555;
    --error-bg: #ffebee;
    --error-text: #c62828;
    --error-border: #ef9a9a;
    --success-bg: #e8f5e9;
    --success-text: #2e7d32;
    --success-border: #a5d6a7;;
    }

    body {
        font-family: 'Poppins', sans-serif;
        background: linear-gradient(135deg, var(--light), var(--secondary));
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        min-height: 100vh;
        margin: 0;
        padding: 20px;
        box-sizing: border-box;
    }

    .container {
        background: #ffffff;
        padding: 30px 40px;
        border-radius: 16px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        width: 100%;
        max-width: 400px;
        text-align: center;
        transition: transform 0.3s ease-in-out, box-shadow 0.3s ease-in-out;
    }

    .container:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 35px rgba(0, 0, 0, 0.15);
    }

    .form-group {
        position: relative;
        margin-bottom: 20px;
        text-align: left;
    }

    label {
        display: block;
        margin-bottom: 8px;
        font-weight: 500;
        color: var(--text-dark);
        font-size: 0.95em;
    }

    input[type="email"],
    input[type="password"] {
        width: 100%;
        padding: 12px 15px;
        border: 1px solid #ddd;
        border-radius: 8px;
        font-size: 1em;
        box-sizing: border-box;
        transition: border-color 0.3s, box-shadow 0.3s;
    }

    .form-group input[type="password"] {
        padding-right: 80px; 
    }

    input[type="email"]:focus,
    input[type="password"]:focus {
        outline: none;
        border-color: var(--primary);
        box-shadow: 0 0 0 3px rgba(58, 183, 191, 0.2);
    }

    .toggle-icon {
        position: absolute;
        top: 50%;
        right: 15px;
        transform: translateY(15%);
        cursor: pointer;
        color: var(--text-light);
        z-index: 2;
        background-color: #f0f0f0;
        padding: 4px 8px;
        border-radius: 6px;
        font-size: 0.8em;
        user-select: none;
    }

    .btn {
        background: var(--primary);
        color: #fff;
        border: none;
        padding: 14px;
        width: 100%;
        border-radius: 8px;
        cursor: pointer;
        font-size: 1.1em;
        font-weight: 600;
        transition: background-color 0.3s, box-shadow 0.3s, transform 0.2s;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .btn:hover {
        background: var(--dark);
        box-shadow: 0 6px 15px rgba(0, 131, 143, 0.3);
        transform: translateY(-2px);
    }
    .btn:active {
        transform: translateY(0px);
    }

    .message {
        padding: 12px 15px;
        border-width: 1px;
        border-style: solid;
        border-radius: 8px;
        margin-bottom: 20px;
        font-size: 0.9em;
        text-align: center;
        display: block;
    }
    .error {
        background: var(--error-bg);
        color: var(--error-text);
        border-color: var(--error-border);
    }
    .success {
        background: var(--success-bg);
        color: var(--success-text);
        border-color: var(--success-border);
    }

    .link {
        text-align: center;
        margin-top: 25px;
        font-size: 0.9em;
    }

    .link a {
        color: var(--primary);
        text-decoration: none;
        font-weight: 500;
    }

    .link a:hover {
        color: var(--dark);
        text-decoration: underline;
    }

    footer {
        font-family: 'Poppins', sans-serif;
        background: transparent;
        color: var(--dark);
        text-align: center;
        padding: 20px 0;
        width: 100%;
        font-size: 1.10em;
        margin-top: 30px;
    }

    .btn-back {
        background: #fff;
        color:  var(--primary);
        font-weight: 800;
        transition: background-color 0.3s, box-shadow 0.3s, transform 0.2s;
        text-decoration: none;
        transform: translate(-10%, -10%);
        margin: 0;
        font-size: 25px;
    }

    .btn-back:hover {
        color: var(--dark);
        transform: translateY(-2px);
    }

  </style>
</head>
<body>
  <div class="container">
   <div>    
     <a href="inicial.php" class="btn-back">↩</a>
   </div>
   <div style="text-align: center; margin-bottom: 25px;">
     <img src="imagens/logo inovaciclo-Photoroom.png" alt="Logo InovaCiclo" style="height: 150px; width:auto; max-width:80%;" />
   </div>

    <?php if (!empty($erro)): ?>
      <div class="message error"><?= htmlspecialchars($erro) ?></div>
    <?php endif; ?>
    <?php if (!empty($mensagem_sucesso_cadastro)): ?>
      <div class="message success"><?= htmlspecialchars($mensagem_sucesso_cadastro) ?></div>
    <?php endif; ?>

    <form method="POST" action="login.php">
      <div class="form-group">
        <label for="email">E-mail</label>
        <input type="email" id="email" name="email" required value="<?= isset($_POST['email']) ? htmlspecialchars($_POST['email']) : '' ?>">
      </div>
      <div class="form-group">
        <label for="senha">Senha</label>
        <input type="password" id="senha" name="senha" required>
        <span class="toggle-icon" id="toggleSenha">Mostrar</span>
      </div>
      <button type="submit" class="btn">Entrar</button>
    </form>
    <div class="link">
      <p>Não tem conta? <a href="cadastro.php">Cadastre-se</a></p>
    </div>
  </div>

  <script>
    function togglePasswordVisibility(toggleId, inputId) {
      const toggleButton = document.getElementById(toggleId);
      const passwordInput = document.getElementById(inputId);
      if (!toggleButton || !passwordInput) return;

      toggleButton.addEventListener('click', () => {
        if (passwordInput.type === 'password') {
          passwordInput.type = 'text';
          toggleButton.textContent = 'Ocultar';
        } else {
          passwordInput.type = 'password';
          toggleButton.textContent = 'Mostrar';
        }
      });
    }
    togglePasswordVisibility('toggleSenha','senha');
  </script>

  <footer>
    🌱PRESERVANDO O MEIO AMBIENTE COM TECNOLOGIA 
  </footer>
</body>
</html>
