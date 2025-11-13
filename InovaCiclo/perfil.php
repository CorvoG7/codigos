<?php
session_start();
include("conexao.php");

// 1. Verifica se o usuário está logado
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// 2. Busca os dados do usuário de forma segura
$user_id = $_SESSION['user_id'];
$usuario = null;

$sql = "SELECT nome, sobrenome, email, telefone, endereco, foto_perfil FROM usuario WHERE codigo = ?";
$stmt = $conn->prepare($sql);

if ($stmt) {
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $usuario = $result->fetch_assoc();
    } else {
        session_destroy();
        header("Location: login.php?erro=usuario_invalido");
        exit;
    }
    $stmt->close();
}

// 3. FUNÇÃO PARA "LIMPAR" E NORMALIZAR O TEXTO
function normalizarString($str) {
    $str = strtolower($str);
    $comAcentos = ['à', 'á', 'â', 'ã', 'ä', 'å', 'ç', 'è', 'é', 'ê', 'ë', 'ì', 'í', 'î', 'ï', 'ñ', 'ò', 'ó', 'ô', 'õ', 'ö', 'ù', 'ú', 'û', 'ü'];
    $semAcentos = ['a', 'a', 'a', 'a', 'a', 'a', 'c', 'e', 'e', 'e', 'e', 'i', 'i', 'i', 'i', 'n', 'o', 'o', 'o', 'o', 'o', 'u', 'u', 'u', 'u'];
    $str = str_replace($comAcentos, $semAcentos, $str);
    $str = preg_replace('/[^a-z0-9\s]/', '', $str);
    $str = preg_replace('/\s+/', ' ', $str);
    return trim($str);
}

// 4. Lógica para determinar o setor de coleta com a normalização
function determinarSetor($endereco) {
    $setores = [
        'Setor 1' => ['cor' => '#C367F7', 'dia' => 'Segunda-feira', 'bairros' => ['Jd. Santa Rosa', 'Jd. Santa Paula', 'Agostinho Franco', 'Paulicéia', 'Jd. Nogara', 'Ana Maria', 'Labor']],
        'Setor 2' => ['cor' => '#60BDEB', 'dia' => 'Terça-feira', 'bairros' => ['Jd. Sampaio I', 'Jd. Sampaio II', 'Jd. Esplanada', 'Jd. Ipê', 'Jd. Paulista', 'Portal dos Nobres']],
        'Setor 3' => ['cor' => '#F978D2', 'dia' => 'Quarta-feira', 'bairros' => ['Centro A', 'Jd. São Lourenço', 'Jd. Meguita', 'Vila Brasília']],
        'Setor 4' => ['cor' => '#F3AF48', 'dia' => 'Quinta-feira', 'bairros' => ['Centro B', 'Jd. Aeroporto', 'Alianças', 'Amandaba']],
        'Setor 5' => ['cor' => '#9CD768', 'dia' => 'Sexta-feira', 'bairros' => ['Jd. Nsa. de Fátima', 'São Lourenço de Fátima', 'São João da Saudade', 'Colina verde', 'Morada do sol', 'Sonho Meu', 'Vale do Sol']]
    ];

    $enderecoNormalizado = normalizarString($endereco);

    foreach ($setores as $nomeSetor => $dadosSetor) {
        foreach ($dadosSetor['bairros'] as $bairro) {
            $bairroNormalizado = normalizarString($bairro);
            if (strpos($enderecoNormalizado, $bairroNormalizado) !== false) {
                return ['nome' => $nomeSetor, 'cor' => $dadosSetor['cor'], 'dia' => $dadosSetor['dia']];
            }
        }
    }
    return null;
}

$setorUsuario = null;
if ($usuario && !empty($usuario['endereco'])) {
    $setorUsuario = determinarSetor($usuario['endereco']);
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>🌱 Perfil - InovaCiclo</title>
  <link rel="stylesheet" href="InovaCiclo.css">
  <style>
    nav{background-color:#38a3a5;padding:0 20px;margin-bottom:20px}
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
    .perfil-container { display: flex; gap: 30px; align-items: center; flex-wrap: wrap; }
    .perfil-foto { width: 150px; height: 150px; border-radius: 50%; object-fit: cover; border: 4px solid #80ed99; box-shadow: 0 4px 12px rgba(0,0,0,0.1); }
    .perfil-dados p { margin: 8px 0; font-size: 1.1em; }
    .perfil-dados strong { color: #22577a; }
    .acoes-container { display: flex; justify-content: center; gap: 20px; margin-top: 30px; flex-wrap: wrap; }
    .btn-acao { padding: 12px 25px; border: none; border-radius: 8px; color: white; font-size: 1em; font-weight: bold; cursor: pointer; transition: transform 0.2s, box-shadow 0.2s; }
    .btn-acao:hover { transform: translateY(-2px); box-shadow: 0 4px 10px rgba(0,0,0,0.2); }
    .btn-editar { background-color: #5bc0de; } /* AZUL CLARO */
    .btn-voltar { background-color: #38a3a5; } /* VERDE ÁGUA */
    .btn-sair { background-color: #d9534f; } /* VERMELHO */
    .setor-info { display: flex; align-items: center; gap: 20px; background-color: #f8f9fa; padding: 20px; border-radius: 8px; margin-top: 15px; }
    .setor-cor { width: 60px; height: 60px; border-radius: 50%; }
    .setor-texto p { margin: 0; font-size: 1.1em; }
  </style>
</head>
<body>
  <header>
      <div style="text-align: center;">
          <img src="imagens/logo inovaciclo-Photoroom.png" alt="Logo InovaCiclo" style="height: 200px; " />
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

  <div class="container">
    <section class="section">
      <h2>👤 Minhas Informações</h2>
      <?php if ($usuario): ?>
        <div class="perfil-container">
          <img src="<?php echo !empty($usuario['foto_perfil']) ? htmlspecialchars($usuario['foto_perfil']) : 'https://placehold.co/150x150/c7f9cc/22577a?text=Perfil'; ?>" alt="Foto de perfil" class="perfil-foto">
          <div class="perfil-dados">
            <p><strong>Nome:</strong> <?php echo htmlspecialchars($usuario['nome'] . ' ' . $usuario['sobrenome']); ?></p>
            <p><strong>Email:</strong> <?php echo htmlspecialchars($usuario['email']); ?></p>
            <p><strong>Telefone:</strong> <?php echo htmlspecialchars($usuario['telefone']); ?></p>
          </div>
        </div>
      <?php else: ?>
        <p>Não foi possível carregar as informações do usuário.</p>
      <?php endif; ?>
    </section>

    <section class="section">
        <h2>📍 Meu Setor de Coleta</h2>
        <?php if ($usuario && !empty($usuario['endereco'])): ?>
            <p><strong>Bairro Cadastrado:</strong> <?php echo htmlspecialchars($usuario['endereco']); ?></p>
            
            <?php if ($setorUsuario): ?>
                <div class="setor-info">
                    <div class="setor-cor" style="background-color: <?php echo $setorUsuario['cor']; ?>;"></div>
                    <div class="setor-texto">
                        <p>Seu Bairro pertence ao <strong><?php echo $setorUsuario['nome']; ?></strong>.</p>
                        <p>O dia da coleta seletiva é toda <strong><?php echo $setorUsuario['dia']; ?></strong>.</p>
                    </div>
                </div>
            <?php else: ?>
                <div class="setor-info" style="background-color: #fff3cd;">
                    <p>Não foi possível identificar o seu setor de coleta. Verifique se o nome do seu bairro está completo e correto no seu endereço.</p>
                </div>
            <?php endif; ?>

        <?php else: ?>
            <p>Você ainda não cadastrou um endereço.</p>
        <?php endif; ?>
    </section>

    <section class="section" style="text-align:center;">
      <h2>🚀 Ações</h2>
      <div class="acoes-container">
        <button class="btn-acao btn-editar" onclick="window.location.href='editar_perfil.php'">Editar Perfil</button>
        <button class="btn-acao btn-voltar" onclick="window.location.href='inicial.php'">Voltar ao Início</button>
        <button class="btn-acao btn-sair" onclick="window.location.href='logout.php'">Sair da Conta</button>
      </div>
    </section>
  </div>

  <footer>
    <p style="margin-top: 15px; font-size: 15px;">Desenvolvido por: Ana Julia, Eduarda, Geovana, Julia e Rodrigo.</p>
  </footer>

</body>
</html>
