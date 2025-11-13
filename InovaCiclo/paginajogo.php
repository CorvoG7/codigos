<?php
session_start();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title> 🌱 InovaCiclo</title>
    <link rel="stylesheet" href="InovaCiclo.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        /* --- ESTILOS GERAIS E LAYOUT --- */
        body {
            margin: 0;
            min-height: 100vh;
            background-color: #c7f9cc;
            color: #22577a;
            font-family: "Poppins", system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial;
            display: flex;
            flex-direction: column;
        }

        header {
            text-align: center;
            padding-top: 20px;
        }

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

                    header {
            text-align: center;
            padding-top: 20px;
        }

        .main-container {
            display: flex;
            flex-wrap: wrap-reverse;
            justify-content: center;
            align-items: stretch;
            gap: 40px;
            padding: 20px;
            max-width: 1200px;
            margin: 0 auto;
        }

        .about-section {
            flex: 1.5;
            min-width: 300px;
            background-color: white;
            padding: 25px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            display: flex;
            flex-direction: column;
        }

        .custom-btn {
            display: flex;
            flex-direction: column; /* texto em cima, Imagem embaixo */
            align-items: center;
            justify-content: center;
            background: #fff;
            border-radius: 10px;
            padding: 20px;
            text-decoration: none;
            font-size: 18px;
            font-weight: bold;
            color: #22577a;
            box-shadow: 0 4px 6px rgba(56,163,165,0.1);
            transition: all 0.2s ease-in-out;
            width: 350px;
            height: 500px;
            margin: 10px;
        }

        .custom-btn img {
            width: 350px;
            height: auto;
            margin-bottom: 15px;
        }

        .custom-btn:hover {
            transform: scale(1.05);
        }


        /* --- ESTILOS DO RODAPÉ --- */
        footer {
            margin-top: auto;
            text-align: center;
            padding: 20px;
            font-size: 15px;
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
            <li><a href="dicas.php">Dicas de Reciclagem</a></li>
            <li><a href="paginajogo.php" style="background-color: #22577a;">Jogos Interativos</a></li>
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

   <div class="main-container">
      <a href="jogomemoria.php" class="custom-btn">
          <img src="imagens/jogu.png" alt="Jogo da memória"> 
          Jogo da memória
      </a>

      <a href="jogo.php" class="custom-btn">
          <img src="imagens/solta.png" alt="Jogo Arrasta e solta">
          Jogo Arrasta e solta
      </a>
   </div>


    <footer>
        <p style="margin-top: 15px; font-size: 15px;">Desenvolvido por: Ana Julia, Eduarda, Geovana, Julia e Rodrigo.</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>