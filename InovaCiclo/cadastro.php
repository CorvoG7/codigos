<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
session_start();

include 'conexao.php';

if (!isset($conn) || $conn->connect_error) {
    die("Erro: Não foi possível conectar ao banco de dados. Verifique o arquivo conexao.php.");
}

$erro = '';
$sucesso = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // 1. Lógica para Upload da Foto de Perfil
    $foto_perfil_path = null; // Valor padrão, caso o usuário não envie foto

    if (isset($_FILES['foto_perfil']) && $_FILES['foto_perfil']['error'] === UPLOAD_ERR_OK) {
        $foto_info = $_FILES['foto_perfil'];
        $foto_nome = basename($foto_info['name']);
        $foto_tmp_path = $foto_info['tmp_name'];
        $foto_tamanho = $foto_info['size'];
        
        $diretorio_upload = 'perfil_foto/';
        if (!is_dir($diretorio_upload)) {
            mkdir($diretorio_upload, 0755, true); // Cria o diretório se não existir
        }

        $extensao = strtolower(pathinfo($foto_nome, PATHINFO_EXTENSION));
        $extensoes_permitidas = ['jpg', 'jpeg', 'png', 'gif'];

        if (!in_array($extensao, $extensoes_permitidas)) {
            $erro = 'Formato de imagem inválido. Use JPG, JPEG, PNG ou GIF.';
        } elseif ($foto_tamanho > 5242880) { // Limite de 5MB
            $erro = 'A imagem é muito grande. O limite é 5MB.';
        } else {
            // Cria um nome de arquivo único para evitar conflitos
            $novo_nome_arquivo = uniqid('perfil_', true) . '.' . $extensao;
            $foto_perfil_path = $diretorio_upload . $novo_nome_arquivo;

            if (!move_uploaded_file($foto_tmp_path, $foto_perfil_path)) {
                $erro = 'Falha ao salvar a imagem. Tente novamente.';
                $foto_perfil_path = null; // Reseta em caso de falha
            }
        }
    }

    // 2. Validação dos outros campos do formulário (só continua se não houve erro na foto)
    if (empty($erro)) {
        $campos_obrigatorios = ['nome', 'sobrenome', 'email', 'telefone', 'endereco', 'senha', 'senha2'];
        $campos_vazios = [];

        foreach ($campos_obrigatorios as $campo) {
            if (empty(trim($_POST[$campo]))) {
                $campos_vazios[] = ucfirst(str_replace('_', ' ', $campo));
            }
        }

        if (!empty($campos_vazios)) {
            $erro = 'Os seguintes campos são obrigatórios: ' . implode(', ', $campos_vazios) . '.';
        } else {
            $nome = trim($_POST['nome']);
            $sobrenome = trim($_POST['sobrenome']);
            $email = trim($_POST['email']);
            $telefone = trim($_POST['telefone']);
            $endereco = trim($_POST['endereco']);
            $senha = $_POST['senha'];
            $senha2 = $_POST['senha2'];

            if (strlen($senha) < 6) {
                $erro = 'A senha deve ter pelo menos 6 caracteres.';
            } elseif ($senha !== $senha2) {
                $erro = 'As senhas não conferem.';
            } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $erro = 'Formato de e-mail inválido.';
            } else {
                // Verifica se o e-mail já existe
                $check_sql = "SELECT codigo FROM usuario WHERE email = ?";
                $stmt_check = $conn->prepare($check_sql);
                if (!$stmt_check) {
                    error_log('Erro na preparação da consulta de checagem: ' . $conn->error);
                    $erro = 'Ocorreu um erro interno. Por favor, tente novamente.';
                } else {
                    $stmt_check->bind_param("s", $email);
                    $stmt_check->execute();
                    $result_check = $stmt_check->get_result();

                    if ($result_check && $result_check->num_rows > 0) {
                        $erro = 'E-mail já cadastrado.';
                    } else {
                        // Hash da senha
                        $senhaHash = password_hash($senha, PASSWORD_DEFAULT);

                        // SQL INSERT com o novo campo foto_perfil
                        $sql = "INSERT INTO usuario (nome, sobrenome, email, telefone, endereco, senha, foto_perfil) VALUES (?, ?, ?, ?, ?, ?, ?)";
                        
                        $stmt = $conn->prepare($sql);
                        if (!$stmt) {
                            error_log('Erro na preparação da consulta de inserção: ' . $conn->error);
                            $erro = 'Ocorreu um erro interno. Por favor, tente novamente.';
                        } else {
                            // Tipos: sssssss (7 strings)
                            $stmt->bind_param("sssssss", $nome, $sobrenome, $email, $telefone, $endereco, $senhaHash, $foto_perfil_path);

                            if ($stmt->execute()) {
                                header('Location: login.php?cadastro=sucesso');
                                exit;
                            } else {
                                error_log('Erro no cadastro: ' . $stmt->error);
                                $erro = 'Erro ao realizar o cadastro. Tente novamente mais tarde.';
                            }
                            $stmt->close();
                        }
                    }
                    $stmt_check->close();
                }
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> 🌱 Cadastro - InovaCiclo</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #22577a; --secondary: #38a3a5; --accent: #57cc99; --light: #80ed99;
            --lightest: #c7f9cc; --dark: #1a3c57; --text-dark: #333; --text-light: #555;
            --error-bg: #ffebee; --error-text: #c62828; --error-border: #ef9a9a;
            --success-bg: #e8f5e9; --success-text: #2e7d32; --success-border: #a5d6a7;
        }
        body {
            font-family: 'Poppins', sans-serif; background: linear-gradient(135deg, var(--light), var(--secondary));
            display: flex; flex-direction: column; align-items: center; justify-content: center;
            min-height: 100vh; margin: 0; padding: 20px; box-sizing: border-box;
        }
        .container {
            background: #ffffff; padding: 30px 40px; border-radius: 16px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1); width: 100%; max-width: 520px;
            text-align: center; transition: transform 0.3s ease-in-out, box-shadow 0.3s ease-in-out;
        }
        .container:hover { transform: translateY(-5px); box-shadow: 0 15px 35px rgba(0, 0, 0, 0.15); }
        .logo-header { text-align: center; margin-bottom: 25px; }
        .logo-header h2 { font-family: 'Playfair Display', serif; color: var(--primary); margin: 0; font-size: 2rem; }
        .form-group { position: relative; margin-bottom: 18px; text-align: left; }
        .form-row { display: flex; gap: 15px; }
        .form-row .form-group { flex: 1; }
        label { display: block; margin-bottom: 6px; font-weight: 500; color: var(--text-dark); font-size: 0.9em; }
        input[type="text"], input[type="email"], input[type="password"], input[type="tel"] {
            width: 100%; padding: 10px 12px; border: 1px solid #ddd; border-radius: 8px;
            font-size: 0.95em; box-sizing: border-box; transition: border-color 0.3s, box-shadow 0.3s;
        }
        input:focus { outline: none; border-color: var(--primary); box-shadow: 0 0 0 3px rgba(58, 183, 191, 0.2); }
        .toggle-icon { position: absolute; top: calc(58% + 7px); right: 12px; transform: translateY(-50%); cursor: pointer; font-size: 1.1em; color: var(--text-light); z-index: 2; }
        .btn { background: var(--primary); color: #fff; border: none; padding: 12px; width: 100%; border-radius: 8px; cursor: pointer; font-size: 1em; font-weight: 600; transition: background-color 0.3s, box-shadow 0.3s, transform 0.2s; text-transform: uppercase; letter-spacing: 0.5px; margin-top: 10px; }
        .btn:hover { background: var(--dark); box-shadow: 0 6px 15px rgba(0, 131, 143, 0.3); transform: translateY(-2px); }
        .message { padding: 12px 15px; border-width: 1px; border-style: solid; border-radius: 8px; margin-bottom: 20px; font-size: 0.9em; text-align: center; display: block; }
        .error { background: var(--error-bg); color: var(--error-text); border-color: var(--error-border); }
        .link { text-align: center; margin-top: 20px; font-size: 0.9em; }
        .link a { color: var(--primary); text-decoration: none; font-weight: 500; }
        .link a:hover { color: var(--dark); text-decoration: underline; }
        .btn-back { top: 15px; left: 15px; color: var(--primary); font-weight: 800; text-decoration: none; font-size: 25px; }

        /* Estilos para a foto de perfil */
        .profile-pic-container {
            margin-bottom: 20px;
            text-align: center;
        }
        .profile-pic-label {
            display: inline-block;
            position: relative;
            cursor: pointer;
            border-radius: 50%;
        }
        .profile-pic-preview {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            object-fit: cover;
            border: 4px solid #fff;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
            transition: transform 0.3s, box-shadow 0.3s;
        }
        .profile-pic-label:hover .profile-pic-preview {
            transform: scale(1.05);
            box-shadow: 0 6px 16px rgba(0,0,0,0.2);
        }
        .profile-pic-text {
            display: block;
            margin-top: 10px;
            color: var(--primary);
            font-weight: 500;
        }
        #foto_perfil {
            display: none; /* Esconde o input de arquivo padrão */
        }
    </style>
</head>

<body>
    <div class="container">
        <a href="inicial.php" class="btn-back">↩</a>

        <div class="logo-header">
            <h2>Crie sua Conta</h2>
        </div>

        <?php if ($erro): ?>
            <div class="message error"><?= htmlspecialchars($erro) ?></div>
        <?php endif; ?>
        
        <!-- Formulário agora com enctype para suportar upload de arquivos -->
        <form method="POST" action="cadastro.php" enctype="multipart/form-data">
            
            <!-- Seção da Foto de Perfil -->
            <div class="profile-pic-container">
                <label for="foto_perfil" class="profile-pic-label">
                    <img src="https://placehold.co/120x120/c7f9cc/22577a?text=Perfil" alt="Foto de Perfil" id="preview_foto" class="profile-pic-preview">
                    <span class="profile-pic-text">Escolha sua foto</span>
                </label>
                <input type="file" id="foto_perfil" name="foto_perfil" accept="image/png, image/jpeg, image/gif">
            </div>

            <div class="form-row">
                <div class="form-group"><label for="nome">Nome</label><input type="text" id="nome" name="nome" required placeholder="Seu nome" value="<?= isset($_POST['nome']) ? htmlspecialchars($_POST['nome']) : '' ?>"></div>
                <div class="form-group"><label for="sobrenome">Sobrenome</label><input type="text" id="sobrenome" name="sobrenome" required placeholder="Seu sobrenome" value="<?= isset($_POST['sobrenome']) ? htmlspecialchars($_POST['sobrenome']) : '' ?>"></div>
            </div>
            <div class="form-group"><label for="email">E-mail</label><input type="email" id="email" name="email" required placeholder="seu@email.com" value="<?= isset($_POST['email']) ? htmlspecialchars($_POST['email']) : '' ?>"></div>
            <div class="form-group"><label for="telefone">Telefone (com DDD)</label><input type="tel" id="telefone" name="telefone" required placeholder="(00) 00000-0000" value="<?= isset($_POST['telefone']) ? htmlspecialchars($_POST['telefone']) : '' ?>"></div>
            <div class="form-group"><label for="endereco">Bairro Completo</label><input type="text" id="endereco" name="endereco" required placeholder="Digite Seu Bairro(ex.: Jd. Sampaio I)" value="<?= isset($_POST['endereco']) ? htmlspecialchars($_POST['endereco']) : '' ?>"></div>
            <div class="form-row">
                <div class="form-group"><label for="senha">Senha</label><input type="password" id="senha" name="senha" required><span class="toggle-icon" id="toggleSenha">Mostrar</span></div>
                <div class="form-group"><label for="senha2">Confirme a Senha</label><input type="password" id="senha2" name="senha2" required><span class="toggle-icon" id="toggleSenha2">Mostrar</span></div>
            </div>
            <button type="submit" class="btn">Cadastrar</button>
        </form>
        <div class="link">
            <p>Já tem conta? <a href="login.php">Entrar</a></p>
        </div>
    </div>

    <script>
        // Preview da Foto de Perfil
        const fotoInput = document.getElementById('foto_perfil');
        const previewFoto = document.getElementById('preview_foto');
        if(fotoInput && previewFoto) {
            fotoInput.addEventListener('change', (e) => {
                const file = e.target.files[0];
                if (file) {
                    const reader = new FileReader();
                    reader.onload = function(event) {
                        previewFoto.src = event.target.result;
                    }
                    reader.readAsDataURL(file);
                }
            });
        }

        // Formatação do telefone
        const telefoneInput = document.getElementById('telefone');
        if (telefoneInput) {
            telefoneInput.addEventListener('input', (e) => {
                let v = e.target.value.replace(/\D/g, '').slice(0, 11);
                if (v.length > 10) v = v.replace(/^(\d{2})(\d{5})(\d{4}).*/, '($1) $2-$3');
                else if (v.length > 6) v = v.replace(/^(\d{2})(\d{4})(\d{0,4}).*/, '($1) $2-$3');
                else if (v.length > 2) v = v.replace(/^(\d{2})(\d*)/, '($1) $2');
                else if (v.length > 0) v = v.replace(/^(\d*)/, '($1');
                e.target.value = v;
            });
        }

        // Lógica para mostrar/ocultar senha
        function togglePasswordVisibility(toggleId, inputId) {
            const toggleButton = document.getElementById(toggleId);
            const passwordInput = document.getElementById(inputId);
            if (!toggleButton || !passwordInput) return;
            toggleButton.addEventListener('click', () => {
                const isPassword = passwordInput.type === 'password';
                passwordInput.type = isPassword ? 'text' : 'password';
                toggleButton.textContent = isPassword ? 'Ocultar' : 'Mostrar';
            });
        }
        togglePasswordVisibility('toggleSenha', 'senha');
        togglePasswordVisibility('toggleSenha2', 'senha2');
    </script>
</body>
</html>

