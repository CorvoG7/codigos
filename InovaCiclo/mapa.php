<?php
session_start(); // Inicia a sessão para acessar as variáveis de sessão
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title> 🌱 Mapa da Cidade - InovaCiclo</title>
 <link rel="stylesheet" href="InovaCiclo.css?v=<?php echo time(); // Adiciona um timestamp para evitar cache do CSS ?>" />
 <style>
    /* --- ESTILOS DA NAVBAR PADRONIZADOS --- */
    nav{
      background-color:#38a3a5;
      padding:0 20px;
      margin-bottom:20px
      }

    nav ul{
      list-style:none;
      margin:0;
      padding:0;
      display:flex;
      justify-content:center;
      align-items:center;
      position:relative;
      min-height:60px
      }

    nav ul li a{
      display:block;
      padding:10px 15px;
      color:white;
      text-decoration:none;
      font-weight:bold;
      border-radius:5px;
      transition:background-color .3s;
      }

    nav ul li a:hover,nav ul li a.active{
      background-color:#22577a;
      }
    .nav-user-area{
      position:absolute;
      right:0;
      display:flex;
      align-items:center;
      }

    .nav-welcome-user{
      padding-right:15px;
      color:white;
      font-weight:bold;
      white-space:nowrap;
      }

    .nav-user-area a{
      padding:8px 15px;
      color:white;
      text-decoration:none;
      display:inline-block;
      margin-left:10px;
      border-radius:5px;
      font-weight:bold;
      transition:background-color .3s;
      }

    .nav-login-link{
      background-color:#5bc0de;
      }
    .nav-login-link:hover{
      background-color:#31b0d5;
      }

    .nav-perfil-link{
      background-color:#5bc0de;
      }

    .nav-perfil-link:hover{
      background-color:#31b0d5;
      }

    .nav-logout-link{
      background-color:#d9534f;
      }

    .nav-logout-link:hover{
      background-color:#c9302c;
      }

    /* --- DEMAIS ESTILOS DA PÁGINA --- */
    .mapa-container {
      width: 100%;
      height: 500px;
      margin-bottom: 20px;
      border: 1px solid #ccc;
      border-radius: 8px;
       overflow: hidden;
       }

    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 20px;
      }

    th, td {
      border: 1px solid #ddd;
      padding: 10px;text-align: left;
      }

    th {
      background-color: #C7F9CC;
      color: #345C38;
      }

    tr:nth-child(even) {
      background-color: #F1FFEE;
      }

    tr:nth-child(odd) {
      background-color: #ffffff;
      }

    tr:hover td {
      background-color: #E3FFDD;
      }

    .dropdown {
      position: relative;
      display: inline-block;
      z-index: 10;
      }

    .dropdown-content, .dropdown-content2, .dropdown-content3, .dropdown-content4, .dropdown-content5 {
      display: none;
      position: absolute;
      min-width: 160px;
      z-index: 999;
      top: 25;
      left: calc(100% + 7px);
      border-radius: 6px;
      box-shadow: 0px 8px 16px 0px rgba(0,0,0,0.2);
      }

    .dropdown-content a, .dropdown-content2 a, .dropdown-content3 a, .dropdown-content4 a, .dropdown-content5 a {
      color: #fff;
      padding: 12px 16px;
      text-decoration: none;
      display: block;
      font-size: 15px;
      text-align: left;
      }

    .dropdown:hover .dropdown-content, .dropdown:hover .dropdown-content2, .dropdown:hover .dropdown-content3, .dropdown:hover .dropdown-content4, .dropdown:hover .dropdown-content5 {
      display: block;
      }

    .dropdown-content { 
      background-color: #C367F7; 
      }

    .dropdown-content2 {
       background-color: #60BDEB; 
       }

    .dropdown-content3 {
       background-color: #F978D2; 
       } 

    .dropdown-content4 { 
      background-color: #F3AF48; 
      }

    .dropdown-content5 {
       background-color: #9CD768; 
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
        <li><a href="inicial.php">Página Inicial</a></li>
        <li><a href="index.php">Calendário</a></li>
        <li><a href="mapa.php" class="active">Mapa da Cidade</a></li>
        <li><a href="dicas.php">Dicas de Reciclagem</a></li>
        <li><a href="paginajogo.php">Jogos Interativos</a></li>
        
        <div class="nav-user-area">
            <?php if (isset($_SESSION['user_id']) && isset($_SESSION['user_nome'])): ?>
                <span class="nav-welcome-user">Olá, <?php echo htmlspecialchars($_SESSION['user_nome']); ?>!</span>
                <a href="perfil.php" class="nav-perfil-link">Perfil</a>
                <a href="logout.php" class="nav-logout-link">Sair</a>
            <?php else: ?>
                <a href="login.php" class="nav-login-link">Login / Cadastro</a>
            <?php endif; ?>
        </div>
    </ul>
</nav>

  <div class="container">
    <section class="section">
      <h2>➤ Mapa da Cidade - Rotas de Coleta em Mirandópolis</h2>
      <p>Visualize o mapa de Mirandópolis e as rotas de coleta seletiva. Cada cor na tabela representa uma rota diferente.</p>

      <div class="mapa-container">
        <iframe 
            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d29737.95379892727!2d-51.00000000000001!3d-21.133333!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x9495a0d75ffffff%3A0x3646d2f0e2f22e0!2sMirand%C3%B3polis%2C%20SP!5e0!3m2!1spt-BR!2sbr!4v1716415000000!5m2!1spt-BR!2sbr" 
            width="100%" 
            height="100%" 
            style="border:0;" 
            allowfullscreen="" 
            loading="lazy" 
            referrerpolicy="no-referrer-when-downgrade">
        </iframe>
      </div>

      <div>
        <table>
          <thead>
            <tr>
              <th>Rota</th>
              <th>Cor Indicativa</th>
              <th>Setores Atendidos</th>
              <th>Dias de Coleta</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td>Rota 1</td>
              <td style="position: relative;">
              <div class="dropdown">
              <div class="dropbtn" style="display: flex; align-items: center;">
              <div style="width: 20px; height: 20px; background-color: #C367F7; border-radius: 4px;"></div>
              <div class="dropdown-content">
                            <a style="font-weight: bold;"> Bairros - Setor 1</a>
                            <a> • Jd. Santa Rosa<br>• Jd. Santa Paula<br>•Agostinho Franco<br>•Paulicéia<br>•Jd. Nogara<br>•Ana Maria</br>•Labor</a>
                </div>
              </td>
              <td>Setor 1</td>
              <td>Segunda-feira</td>
            </tr>
            <tr>
              <td>Rota 2</td>
              <td style="position: relative;">
              <div class="dropdown">
              <div class="dropbtn" style="display: flex; align-items: center;">
              <div style="width: 20px; height: 20px; background-color: #60BDEB; border-radius: 4px;"></div>
              <div class="dropdown-content2">
                            <a style="font-weight: bold;"> Bairros - Setor 2</a>
                            <a> •Jd. Sampaio I<br>•Jd. Sampaio II<br>•Jd. Esplanada<br>•Jd. Ipê<br>•Jd. Paulista<br>•Portal dos Nobres</a>
                        </div>
              </td>
              <td>Setor 2</td>
              <td>Terça-feira</td>
            </tr>
            <tr>
              <td>Rota 3</td>
              <td style="position: relative;">
              <div class="dropdown">
              <div class="dropbtn" style="display: flex; align-items: center;">
              <div style="width: 20px; height: 20px; background-color: #F978D2; border-radius: 4px;"></div>
              <div class="dropdown-content3">
                            <a style="font-weight: bold;"> Bairros - Setor 3</a>
                            <a>•Centro A<br>•Jd. São Lourenço<br>•Jd. Meguita<br>•Vila Brasília</a> 
              </div>
              </td>
              <td>Setor 3</td>
              <td>Quarta-feira</td>
            </tr>
            <tr>
              <td>Rota 4</td>
              <td style="position: relative;">
              <div class="dropdown">
              <div class="dropbtn" style="display: flex; align-items: center;">
              <div style="width: 20px; height: 20px; background-color: #F3AF48; border-radius: 4px;"></div>
              <div class="dropdown-content4">
                            <a style="font-weight: bold;"> Bairros - Setor 4</a>
                            <a>•Centro B<br>•Jd. Aeroporto<br>•Alianças<br>•Amandaba</a>
                        </div>
              </td>
              <td>Setor 4</td>
              <td>Quinta-feira</td>
            </tr>
            <tr>
              <td>Rota 5</td>
              <td style="position: relative;">
              <div class="dropdown">
              <div class="dropbtn" style="display: flex; align-items: center;">
              <div style="width: 20px; height: 20px; background-color: #9CD768; border-radius: 4px;"></div>
              <div class="dropdown-content5">
                            <a style="font-weight: bold;"> Bairros - Setor 5</a>
                            <a> •Jd. Nsa. de Fátima<br>•São Lourenço de Fátima<br>•São João da Saudade<br>•Colina verde<br>•Morada do sol<br>•Sonho Meu<br>•Vale do Sol</a>
                        </div>
              </td>
               <td>Setor 5</td>
              <td>Sexta-feira</td>
            </tr>
          </tbody>
        </table>
      </div>
    </section>

    <section id="contato" class="section">
         <h2>➤ Contato e Informações</h2>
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
    <p style="margin-top: 15px; font-size: 15px;">Desenvolvido por: Ana Julia, Eduarda, Geovana, Julia e Rodrigo.</p>
  </footer>
</body>
</html>

