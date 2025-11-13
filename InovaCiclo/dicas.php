<?php
session_start(); // Inicia a sessão para acessar as variáveis de sessão
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>🌱 Dicas de Reciclagem - InovaCiclo</title>
    <link rel="stylesheet" href="InovaCiclo.css?v=<?php echo time(); // Adiciona um timestamp para evitar cache do CSS ?>" />
    <style>
        /* --- ESTILOS DA NAVBAR PADRONIZADOS --- */
        nav{
            background-color:#38a3a5;
            padding:0 20px;
            margin-bottom:20px;
            }

        nav ul{
            list-style:none;
            margin:0;
            padding:0;
            display:flex;
            justify-content:center;
            align-items:center;
            position:relative;
            min-height:60px;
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
            color: #EAF2F7;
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
        .container {
            max-width: 1000px;
            margin: 0 auto;
            padding: 20px;
            }

        .section {
            background-color: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            margin-top: 20px;
            }

        h2 {
            color: #22577a;
            }

        .dicas-container {
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
            }

        .dica-col-left, .dica-col-right {
            width: 48%;
            margin-bottom: 20px;
            }

        .container .section ul {
            list-style-type: none;
             padding-left: 0;
             }

        .container .section ul li {
            font-size: 1.1em;
            margin-bottom: 15px;
            position: relative;
            cursor: pointer;
            padding-left: 20px;
            transition: color 0.3s ease;
            }

        .container .section ul li .explanation {
            display: none; 
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            width: 300px;
            padding: 10px;
            background-color: #f7f7f7;
            border: 2px solid #22577a;
            border-radius: 5px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
            font-size: 0.9em;
            color: #333;
            white-space: normal;
            z-index:999;
            }

        .dica-col-right .explanation {
            left: 110%;
            }

        .dica-col-left .explanation {
            right: 110%;
            }

        .container .section ul li:hover .explanation {
            display: block;
            }

        .container .section ul li:hover {
            color: #1d4f67;
            }

        .container .section ul li .explanation {
            max-width: 400px;
            }

        .fundo { 
            background-color: #F8FCF5!important;
             color: #042A43 !important;
             
             }

        .section img {
  display: block;
  max-width: 20%;
  height: auto;
  margin: 0 auto;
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
            <li><a href="mapa.php">Mapa da Cidade</a></li>
            <li><a href="dicas.php" class="active">Dicas de Reciclagem</a></li>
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
             <img src="imagens/LIXUDO.jpeg">
            <h2>➤ Dicas de Reciclagem </h2>
            <p>Veja algumas dicas simples que podem fazer grande diferença para o meio ambiente:</p>

            <div class="dicas-container">
                <div class="dica-col-left">
                    <ul>
                        <li>
                            <strong>Limpe as embalagens</strong>
                            <div class="explanation fundo" >Retire restos de comida ou líquidos das embalagens antes de descartá-las. Isso evita mau cheiro e a contaminação de outros recicláveis.</div>
                        </li>
                        <li>
                            <strong>Desmonte caixas e embalagens</strong>
                            <div class="explanation fundo">Amasse caixas de papelão e outras embalagens para diminuir o volume. Isso facilita o transporte e a triagem.</div>
                        </li>
                        <li>
                            <strong>Separe os materiais corretamente</strong>
                            <div class="explanation fundo">Recicle papel, vidro, plástico e metal separadamente sempre que possível. Verifique as orientações da sua cidade.</div>
                        </li>
                        <li>
                            <strong>Não recicle papel sujo ou contaminado</strong>
                            <div class="explanation fundo">Guardanapos usados, papel higiênico, papel engordurado (como caixas de pizza com muita gordura) ou com restos de comida devem ser descartados no lixo comum.</div>
                        </li>
                        <li>
                            <strong>Cuidado com vidros quebrados</strong>
                            <div class="explanation fundo">Embale cacos de vidro em jornal grosso ou em uma caixa de papelão para evitar acidentes com os coletores. Identifique o conteúdo.</div>
                        </li>
                    </ul>
                </div>

                <div class="dica-col-right">
                    <ul>
                        <li>
                            <strong>Eletrônicos e pilhas</strong>
                            <div class="explanation fundo">Equipamentos eletrônicos, baterias e pilhas contêm substâncias tóxicas. Entregue em pontos específicos de descarte — não coloque junto do reciclável comum nem no lixo orgânico.</div>
                        </li>
                        <li>
                            <strong>Evite o uso de descartáveis</strong>
                            <div class="explanation fundo">Prefira produtos reutilizáveis sempre que possível, como sacolas de pano, garrafas de água reutilizáveis e potes para alimentos.</div>
                        </li>
                        <li>
                            <strong>Óleo de cozinha usado</strong>
                            <div class="explanation fundo">Nunca descarte no ralo da pia ou no vaso sanitário, pois contamina a água. Armazene em garrafas PET bem fechadas e leve a pontos de coleta especializados.</div>
                        </li>
                        <li>
                            <strong>Isopor</strong>
                            <div class="explanation fundo">Verifique se o isopor é reciclável na sua região. Muitas vezes, ele não é aceito devido ao baixo valor de revenda e dificuldade no processo.</div>
                        </li>
                        <li>
                            <strong>Medicamentos vencidos ou não utilizados</strong>
                            <div class="explanation fundo">Não descarte no lixo comum ou no esgoto. Procure farmácias ou postos de saúde que realizam a coleta adequada.</div>
                        </li>
                    </ul>
                </div>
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

