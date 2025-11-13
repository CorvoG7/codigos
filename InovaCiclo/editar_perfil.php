<?php
session_start();
// Use um arquivo de conexão_segura.php ou configure o mysqli para reportar exceções.
// mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
include("conexao.php"); // Seu arquivo de conexão com o banco de dados

// 1. Verifica se o usuário está logado
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$mensagem_erro = '';
$mensagem_sucesso = '';

// 2. Processa o formulário quando enviado
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Coleta e limpa os dados do formulário
    $nome = trim($_POST['nome']);
    $sobrenome = trim($_POST['sobrenome']);
    $email = trim($_POST['email']);
    $telefone = trim($_POST['telefone']);
    $endereco = trim($_POST['endereco']);
    $foto_path = null;

    // Lógica para upload da foto de perfil
    if (isset($_FILES['foto_perfil']) && $_FILES['foto_perfil']['error'] == 0) {
        $target_dir = "uploads/";
        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0777, true); // Cria o diretório se ele não existir
        }
        $file_extension = strtolower(pathinfo($_FILES['foto_perfil']['name'], PATHINFO_EXTENSION));
        $unique_filename = 'perfil_' . $user_id . '_' . time() . '.' . $file_extension;
        $target_file = $target_dir . $unique_filename;

        // Move o arquivo para o diretório de uploads
        if (move_uploaded_file($_FILES['foto_perfil']['tmp_name'], $target_file)) {
            $foto_path = $target_file;
        } else {
            $mensagem_erro = "Houve um erro ao carregar sua foto.";
        }
    }

    // Atualiza o banco de dados
    if (empty($mensagem_erro)) {
        if ($foto_path) {
            // Se uma nova foto foi enviada, atualiza o caminho no banco
            $sql = "UPDATE usuario SET nome = ?, sobrenome = ?, email = ?, telefone = ?, endereco = ?, foto_perfil = ? WHERE codigo = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("ssssssi", $nome, $sobrenome, $email, $telefone, $endereco, $foto_path, $user_id);
        } else {
            // Se nenhuma foto foi enviada, mantém a antiga
            $sql = "UPDATE usuario SET nome = ?, sobrenome = ?, email = ?, telefone = ?, endereco = ? WHERE codigo = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("sssssi", $nome, $sobrenome, $email, $telefone, $endereco, $user_id);
        }

        if ($stmt->execute()) {
            $_SESSION['user_nome'] = $nome; // Atualiza o nome na sessão para a saudação
            header("Location: perfil.php?sucesso=1"); // Redireciona para o perfil com mensagem de sucesso
            exit;
        } else {
            $mensagem_erro = "Erro ao atualizar o perfil. Tente novamente.";
        }
        $stmt->close();
    }
}

// 3. Busca os dados atuais do usuário para preencher o formulário
$sql_fetch = "SELECT nome, sobrenome, email, telefone, endereco, foto_perfil FROM usuario WHERE codigo = ?";
$stmt_fetch = $conn->prepare($sql_fetch);
$stmt_fetch->bind_param("i", $user_id);
$stmt_fetch->execute();
$result = $stmt_fetch->get_result();
$usuario = $result->fetch_assoc();
$stmt_fetch->close();
$conn->close();

// Se o usuário não for encontrado no banco, desloga por segurança
if (!$usuario) {
    session_destroy();
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>🌱 Editar Perfil - InovaCiclo</title>
  <link rel="stylesheet" href="InovaCiclo.css">
   <style>
    /* Estilos da Navbar (Consistente com outras páginas) */
    nav{background-color:#38a3a5;padding:0 20px;border-radius:10px;margin-bottom:20px}
    nav ul{list-style:none;margin:0;padding:0;display:flex;justify-content:center;align-items:center;position:relative;min-height:60px}
    nav ul li a{display:block;padding:10px 15px;color:white;text-decoration:none;font-weight:bold;border-radius:5px;transition:background-color .3s}
    nav ul li a:hover,nav ul li a.active{background-color:#22577a}
    .nav-user-area{position:absolute;right:0;display:flex;align-items:center}
    .nav-welcome-user{padding-right:15px;color:white;font-weight:bold;white-space:nowrap}
    .nav-user-area a{padding:8px 15px;color:white;text-decoration:none;display:inline-block;margin-left:10px;border-radius:5px;font-weight:bold;transition:background-color .3s}
    .nav-perfil-link{background-color:#5bc0de}
    .nav-perfil-link:hover{background-color:#31b0d5}
    .nav-logout-link{background-color:#d9534f}
    .nav-logout-link:hover{background-color:#c9302c}

    /* Estilos para o formulário de edição */
    .edit-container {
        background-color: #fff;
        padding: 30px;
        border-radius: 12px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        max-width: 700px;
        margin: 20px auto;
    }
    .edit-container h2 {
        text-align: center;
        color: #22577a;
        margin-bottom: 25px;
        font-weight: bold;
    }
    .form-group {
        margin-bottom: 20px;
    }
    .form-group label {
        display: block;
        margin-bottom: 8px;
        font-weight: bold;
        color: #333;
    }
    .form-group input[type="text"],
    .form-group input[type="email"],
    .form-group input[type="tel"] {
        width: 100%;
        padding: 12px;
        border: 1px solid #ccc;
        border-radius: 8px;
        font-size: 1em;
        transition: border-color 0.3s;
    }
    .form-group input:focus {
        outline: none;
        border-color: #38a3a5;
    }
    .profile-photo-group {
        display: flex;
        align-items: center;
        gap: 20px;
        flex-wrap: wrap;
    }
    .profile-photo-preview {
        width: 100px;
        height: 100px;
        border-radius: 50%;
        object-fit: cover;
        border: 3px solid #80ed99;
    }
    .file-input-wrapper {
        flex: 1;
    }
    .form-actions {
        display: flex;
        justify-content: center;
        gap: 20px;
        margin-top: 30px;
    }
    .btn {
        padding: 12px 30px;
        border: none;
        border-radius: 8px;
        color: white;
        font-size: 1em;
        font-weight: bold;
        cursor: pointer;
        transition: transform 0.2s, box-shadow 0.2s;
    }
    .btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 10px rgba(0,0,0,0.2);
    }
    .btn-salvar {
        background-color: #5cb85c;
    }
    .btn-cancelar {
        background-color: #d9534f;
        text-decoration: none;
        display: inline-block;
        text-align: center;
    }
  </style>
</head>
<body>
  <header>
      <div style="text-align: center;">
          <img src="imagens/logo inovaciclo-Photoroom.png" alt="Logo InovaCiclo" style="height: 200px;" />
      </div>
  </header>
  <nav>
      <ul>
          <li><a href="inicial.php">Página Inicial</a></li>
          <li><a href="index.php">Calendário</a></li>
          <li><a href="mapa.php">Mapa da Cidade</a></li>
          <li><a href="dicas.php">Dicas de Reciclagem</a></li>
          <li><a href="paginajogo.php">Jogos Interativos</a></li>
          <div class="nav-user-area">
              <?php if (isset($_SESSION['user_id']) && isset($_SESSION['user_nome'])): ?>
                  <span class="nav-welcome-user">Olá, <?php echo htmlspecialchars($_SESSION['user_nome']); ?>!</span>
                  <a href="perfil.php" class="nav-perfil-link active">Perfil</a>
                  <a href="logout.php" class="nav-logout-link">Sair</a>
              <?php endif; ?>
          </div>
      </ul>
  </nav>

  <div class="edit-container">
    <h2>✏️ Editar Perfil</h2>
    <form action="editar_perfil.php" method="post" enctype="multipart/form-data">

      <div class="form-group profile-photo-group">
        <img src="<?php echo !empty($usuario['foto_perfil']) ? htmlspecialchars($usuario['foto_perfil']) : 'https://placehold.co/100x100/c7f9cc/22577a?text=Foto'; ?>" alt="Foto de perfil" class="profile-photo-preview">
        <div class="file-input-wrapper">
          <label for="foto_perfil">Alterar Foto de Perfil</label>
          <input type="file" id="foto_perfil" name="foto_perfil" accept="image/*">
        </div>
      </div>

      <div class="form-group">
        <label for="nome">Nome</label>
        <input type="text" id="nome" name="nome" value="<?php echo htmlspecialchars($usuario['nome']); ?>" required>
      </div>

      <div class="form-group">
        <label for="sobrenome">Sobrenome</label>
        <input type="text" id="sobrenome" name="sobrenome" value="<?php echo htmlspecialchars($usuario['sobrenome']); ?>" required>
      </div>
      
      <div class="form-group">
        <label for="email">Email</label>
        <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($usuario['email']); ?>" required>
      </div>

      <div class="form-group">
        <label for="telefone">Telefone</label>
        <input type="tel" id="telefone" name="telefone" value="<?php echo htmlspecialchars($usuario['telefone']); ?>">
      </div>

      <div class="form-group">
        <label for="endereco">Endereço (Bairro)</label>
        <input type="text" id="endereco" name="endereco" value="<?php echo htmlspecialchars($usuario['endereco']); ?>">
      </div>

      <div class="form-actions">
        <button type="submit" class="btn btn-salvar">Salvar Alterações</button>
        <a href="perfil.php" class="btn btn-cancelar">Cancelar</a>
      </div>
    </form>
  </div>

  <footer>
    <p style="margin-top: 15px; font-size: 15px;">Desenvolvido por: Ana Julia, Eduarda, Geovana, Julia e Rodrigo.</p>
  </footer>
</body>
</html>
