<?php
session_start(); // Inicia a sessão para acessar as variáveis de sessão
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Bairros e Dias de Coleta - InovaCiclo</title>
 <link rel="stylesheet" href="InovaCiclo.css?v=<?php echo time(); // Adiciona um timestamp para evitar cache do CSS ?>" />
 <style>
    /* Estilo básico para o botão de sair e nome do usuário, pode ser ajustado ou movido para o InovaCiclo.css */
    .nav-logout-link, .nav-welcome-user {
        padding: 10px 15px;
        color: white; /* Ajuste a cor conforme o design do seu menu */
        text-decoration: none;
        display: inline-block;
        margin-left: 10px;
    }
    .nav-logout-link {
        background-color: #d9534f; /* Cor vermelha para o botão sair */
        border-radius: 5px;
    }
    .nav-logout-link:hover {
        background-color: #c9302c;
    }
    .nav-welcome-user {
        font-weight: bold;
    }
    table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 20px;
    }
    th, td {
        border: 1px solid #ddd;
        padding: 10px;
        text-align: left;
    }
    th {
        background-color: #f2f2f2;
    }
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
    <li><a href="sobre.php">Sobre nós</a></li>
    <li><a href="index.php">Calendário</a></li>
    <li><a href="mapa.php">Mapa da Cidade</a></li>
    <li><a href="bairros.php" class="active" style="background-color: #22577a;">Bairros e Dias</a></li>
    <li><a href="dicas.php">Dicas de Reciclagem</a></li>
    <?php if (isset($_SESSION['user_id']) && isset($_SESSION['user_nome'])): ?>
        <li><span class="nav-welcome-user">Olá, <?php echo htmlspecialchars($_SESSION['user_nome']); ?>!</span></li>
        <li><a href="logout.php" class="nav-logout-link">Sair</a></li>
    <?php else: ?>
        <li><a href="login.php">Login/Cadastro</a></li>
    <?php endif; ?>
  </ul>
</nav>


  <div class="container">
    <section class="section">
      <h2>Bairros e Dias da Coleta em Mirandópolis</h2>
      <p>Consulte abaixo os bairros de Mirandópolis e os respectivos dias de coleta seletiva (exemplos):</p>

      <div style="overflow-x: auto;">
        <table>
          <thead>
            <tr>
              <th>Bairro (Exemplo)</th>
              <th>Rota Designada (Exemplo)</th>
              <th>Dias de Coleta (Exemplo)</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td>Jardim Santa Rosa</td>
              <td>Setor 1</td>
              <td>Terça, Quarta, Quinta e Sexta</td>
            </tr>
            <tr>
              <td>Jardim Santa Paula</td>
              <td>Setor 1</td>
              <td>Terça, Quarta, Quinta e Sexta</td>
            </tr>
            <tr>
              <td>Agostinho Franco</td>
              <td>Setor 1</td>
              <td>Terça, Quarta, Quinta e Sexta</td>
            </tr>
            <tr>
              <td>Paulicéia</td>
              <td>Setor 1</td>
              <td>Terça, Quarta, Quinta e Sexta</td>
            </tr>
            <tr>
              <td>Jardim Nogara</td>
              <td>Setor 1</td>
              <td>Terça, Quarta, Quinta e Sexta</td>
            </tr>
            <tr>
              <td>Ana Maria</td>
              <td>Setor 1</td>
              <td>Terça, Quarta, Quinta e Sexta</td>
            </tr>
            <tr>
              <td>Bela Vista</td>
              <td>Setor 1</td>
              <td>Terça, Quarta, Quinta e Sexta</td>
            </tr>
            <tr>
              <td>Jardim Sampaio 1</td>
              <td>Setor 2</td>
              <td>Terça, Quarta, Quinta e Sexta</td>
            </tr>
            <tr>
              <td>Jardim Sampaio 2</td>
              <td>Setor 2</td>
              <td>Terça, Quarta, Quinta e Sexta</td>
            </tr>
            <tr>
              <td>Jardim Esplanada</td>
              <td>Setor 2</td>
              <td>Terça, Quarta, Quinta e Sexta</td>
            </tr>
          </tbody>
        </table>
      </div>
    </section>

    <section id="contato" class="section">
         <h2>Contato e Informações</h2>
         <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 30px;">
             <div>
                 <h3>Departamento de Meio Ambiente</h3>
                 <p><strong>Endereço:</strong> Rua Seimi Sadano, 1193 - Jardim Esplanada, Mirandópolis-SP</p>
                 <p><strong>Telefone:</strong> (18) 3701-4455</p>
                 <p><strong>E-mail:</strong> meioambiente@mirandopolis.sp.gov.br</p>
                 <p><strong>Horário de funcionamento:</strong> Segunda a sexta, das 8h às 11h - 13h às 16h</p>
             </div>
             <div>
                 <h3>Dúvidas Frequentes</h3>
                 <p><strong>O que fazer se a coleta não passou no meu bairro?</strong><br>
                 Entre em contato com o Departamento de Meio Ambiente para reportar o problema.</p>

                 <p><strong>Posso solicitar um coletor especial para eventos?</strong><br>
                 Sim, com 15 dias de antecedência para eventos que gerem grande volume de recicláveis.</p>

                 <p><strong>Onde descartar eletrônicos e pilhas?</strong><br>
                 Você pode procurar por pontos de coleta específicos, como lojas que vendem produtos eletrônicos ou de informática, ou locais que fazem a coleta de resíduos eletrônicos.</p>
            </div>
         </div>
    </section>
  </div>

  <footer>
    <p style="margin-top: 15px; font-size: 0.9em;">Desenvolvido por: Ana Julia, Geovana, Julia e Rodrigo.</p>
  </footer>
</body>
</html>
