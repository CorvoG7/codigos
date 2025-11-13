<?php
session_start(); 
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title> 🌱 InovaCiclo</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"/>
    <link rel="stylesheet" href="InovaCiclo.css?v=<?php echo time();?>"/>
    <style>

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

        .carousel-section {
            flex: 1;
            min-width: 300px;
            max-width: 500px;
            display: flex;
            flex-direction: column;
        }
        
        #carouselExampleCaptions {
            height: 100%;
        }
        .carousel-inner, .carousel-item {
            height: 100%;
        }

        h2, h4 {
            font-weight: bold; 
            text-align: center;
            color: #22577a;
            margin-bottom: 20px;
        }
        
        .about-title {
            display: flex;
            align-items: center;
            justify-content: center; 
            border-bottom: 2px solid #80ed99;
            padding-bottom: 10px;
            position: relative;
        }

        .carousel-item img {
            border-radius: 15px;
            height: 100%;
            object-fit: cover;
        }
        
        .carousel-caption h5 {
            color: #22577a !important;
            font-weight: bold;
            background-color: rgba(255, 255, 255, 0.7);
            padding: 5px;
            border-radius: 5px;
        }
        
        /* --- ESTILOS DA ÁRVORE (AJUSTADO) --- */
        .tree {
            position: absolute;
            left: 5px;
            top: -20px;
            width: 40px;
            height: 40px;
            transform-style: preserve-3d;
            transform: rotateX(-20deg) rotateY(30deg);
            animation: treeAnimate 5s linear infinite;
        }

        @keyframes treeAnimate {
            0% {
                transform: rotateX(-20deg) rotateY(360deg);
            }
            100% {
                transform: rotateX(-20deg) rotateY(0deg);
            }
        }

        .tree div {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            transform-style: preserve-3d;
            transform: translateY(calc(20px * var(--x))) translateZ(0);
        }

        .tree div.branch span {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, #22577a, #63D060);
            clip-path: polygon(50% 0, 0 100%, 100% 100%);
            border-bottom: 3px solid #00000019;
            transform-origin: bottom;
            transform: rotateY(calc(90deg * var(--i))) rotateX(30deg) translateZ(22px);
        }

        .tree div.stem span {
            position: absolute;
            top: 40px; 
            left: calc(50% - 5px);
            width: 10px;
            height: 50%;
            background: linear-gradient(90deg, #bb4622, #df7214);
            border-bottom: 3px solid #00000019;
            transform-origin: bottom;
            transform: rotateY(calc(90deg * var(--i))) translateZ(5px);
        }

        .shadow {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, .4);
            filter: blur(15px);
            transform-style: preserve-3d;
            transform: rotateX(90deg) translateZ(-45px); 
        }
        
        /* --- ESTILOS ADICIONAIS PARA AS SETAS E BARRAS DO CARROSSEL --- */
        .carousel-control-prev-icon,
        .carousel-control-next-icon {
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16' fill='%2308436B'%3e%3cpath d='M11.354 1.646a.5.5 0 0 1 0 .708L5.707 8l5.647 5.646a.5.5 0 0 1-.708.708l-6-6a.5.5 0 0 1 0-.708l6-6a.5.5 0 0 1 .708 0z'/%3e%3c/svg%3e");
        }
        
        .carousel-control-next-icon {
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16' fill='%2308436B'%3e%3cpath d='M4.646 1.646a.5.5 0 0 1 .708 0l6 6a.5.5 0 0 1 0 .708l-6 6a.5.5 0 0 1-.708-.708L10.293 8 4.646 2.354a.5.5 0 0 1 0-.708z'/%3e%3c/svg%3e");
        }

        .carousel-indicators button {
            background-color: #08436B;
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
            <li><a href="inicial.php" class="active">Página Inicial</a></li>
            <li><a href="index.php">Calendário</a></li>
            <li><a href="mapa.php">Mapa da Cidade</a></li>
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

    <div class="main-container">
        <div class="about-section">
            <div class="about-title">
                <div class="tree"><div class="branch" style="--x:0"><span style="--i:0;"></span><span style="--i:1;"></span><span style="--i:2;"></span><span style="--i:3;"></span></div><div class="branch" style="--x:1"><span style="--i:0;"></span><span style="--i:1;"></span><span style="--i:2;"></span><span style="--i:3;"></span></div><div class="stem"><span style="--i:0;"></span><span style="--i:1;"></span><span style="--i:2;"></span><span style="--i:3;"></span></div><span class="shadow"></span></div>
                <h2>Sobre InovaCiclo</h2>
            </div>
            <p></P>
            <p>O InovaCiclo nasceu do desejo de transformar Mirandópolis em um lugar mais limpo, saudável e sustentável. Criado por Ana Dias, Eduarda Dias, Geovana Alborgueti, Julia Rocha e Rodrigo Martini, o projeto tem como missão cuidar do meio ambiente e melhorar a qualidade de vida de cada morador.</p>
            <p>Hoje, sabemos que cerca de 30% do lixo produzido no Brasil poderia ser reciclado, mas apenas 3% realmente é. Além disso, mais de 40% dos resíduos sólidos ainda vão parar em lixões e aterros irregulares, o que gera sérios impactos à saúde e ao meio ambiente. Esses números mostram a urgência de repensarmos nossos hábitos e reforçam a importância da reciclagem.</p>
            <p>Com o InovaCiclo, oferecemos um calendário de coleta organizado semanalmente e compartilhamos dicas práticas de reciclagem e consumo consciente. Também incentivamos pequenas atitudes que fazem toda a diferença, como reduzir o desperdício de água, dar o destino correto a materiais prejudiciais e evitar o descarte de lixo nas ruas.</p>
            <p>Acreditamos que, juntos, podemos construir um futuro mais verde e justo para nossa cidade. Cada gesto conta, e quando a comunidade se une em prol do bem comum, os resultados aparecem em forma de ruas mais limpas, ar mais puro e qualidade de vida para todos.</p>
        </div>

        <div class="carousel-section">
            <h4>Taxa de Reciclagem no Brasil</h4>
            <div id="carouselExampleCaptions" class="carousel slide" data-bs-ride="carousel">
                <div class="carousel-indicators">
                    <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
                    <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="1" aria-label="Slide 2"></button>
                    <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="2" aria-label="Slide 3"></button>
                    <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="3" aria-label="Slide 4"></button>
                    <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="4" aria-label="Slide 5"></button>
                    <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="5" aria-label="Slide 6"></button>
                    <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="6" aria-label="Slide 7"></button>
                </div>
                <div class="carousel-inner">
                    <div class="carousel-item active"><img src="imagens/plastico.jpg" class="d-block w-100" alt="Plástico"><div class="carousel-caption d-none d-md-block"><h5>Ano base 2022</h5></div></div>
                    <div class="carousel-item"><img src="imagens/acu.png" class="d-block w-100" alt="Aço"><div class="carousel-caption d-none d-md-block"><h5>Ano base 2023</h5></div></div>
                    <div class="carousel-item"><img src="imagens/alumiinio.jpg" class="d-block w-100" alt="Alumínio"><div class="carousel-caption d-none d-md-block"><h5>Ano base 2023</h5></div></div>
                    <div class="carousel-item"><img src="imagens/caixaa.png" class="d-block w-100" alt="Caixa de papelão"><div class="carousel-caption d-none d-md-block"><h5>Ano base 2021</h5></div></div>
                    <div class="carousel-item"><img src="imagens/vidroo.jpg" class="d-block w-100" alt="Vidro"><div class="carousel-caption d-none d-md-block"><h5>Ano base 2023</h5></div></div>
                    <div class="carousel-item"><img src="imagens/papel.jpg" class="d-block w-100" alt="Papel"><div class="carousel-caption d-none d-md-block"><h5>Ano base 2022</h5></div></div>
                    <div class="carousel-item"><img src="imagens/pia.jpg" class="d-block w-100" alt="Pia com resíduos"><div class="carousel-caption d-none d-md-block"><h5>Ano base 2024</h5></div></div>
                </div>
                <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide="prev"><span class="carousel-control-prev-icon" aria-hidden="true"></span><span class="visually-hidden">Previous</span></button>
                <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide="next"><span class="carousel-control-next-icon" aria-hidden="true"></span><span class="visually-hidden">Next</span></button>
            </div>
        </div>
    </div>

    <footer>
        <p style="margin-top: 15px; font-size: 15px;">Desenvolvido por: Ana Julia, Eduarda, Geovana, Julia e Rodrigo.</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>