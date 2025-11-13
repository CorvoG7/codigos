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
        :root{
            --bg: #f4f7f6;
            --card: #ffffff;
            --accent: #22577a;
            --accent-2: #2aa198;
            --good: #2ecc71;
            --bad: #e74c3c;
            --glass: #9ad0d6;
            font-family: "Poppins", system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial;
        }
        body{
            margin:0;
            min-height:100vh;
            background: #c7f9cc;
            color:#123;
            display: flex;
            flex-direction: column;
        }
        
        /* --- ESTILOS DO CABEÇALHO --- */
        header{
            text-align: center;
            padding-top: 20px;
        }

        /* --- ESTILOS DA NAVBAR PADRONIZADOS --- */
        nav{
            background-color:#38a3a5;
            padding:0 20px;
            margin-bottom:20px;
            width: 100%;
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
        nav ul li a:hover, nav ul li a.active-link{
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
        .nav-login-link, .nav-perfil-link{
            background-color:#5bc0de;
        }
        .nav-login-link:hover, .nav-perfil-link:hover{
            background-color:#31b0d5;
        }
        .nav-logout-link{
            background-color:#d9534f;
        }
        .nav-logout-link:hover{
            background-color:#c9302c;
        }

        /* --- Estilos do jogo (ajustados para o novo layout) --- */
        .app {
            width: 100%;
            max-width: 1100px;
            background: var(--card);
            border-radius: 16px;
            box-shadow: 0 12px 30px rgba(8,15,20,0.08);
            padding: 20px;
            box-sizing: border-box;
            margin: 20px auto; /* Centraliza o contêiner do jogo */
        }
        
        main {
            display:grid;
            grid-template-columns: 1fr 360px;
            gap:18px;
            align-items:start;
        }
        
        /* Estilos do jogo da memória - Início */
        .app h1 {
            color: #22577a;
            margin-bottom: 10px;
        }
        #info {
            margin: 15px 0;
            font-size: 18px;
            font-weight: bold;
            color: #495057; /* Cor alterada para combinar com o tema */
        }

        .app button {
            padding: 10px 15px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 16px;
            margin: 5px;
            background: #38A3A5;
            color: white;
            font-weight: bold;
        }

        #game-board {
            display: grid;
            justify-content: center;
            gap: 12px;
            margin-top: 20px;
        }
        .card {
            width: 90px;
            height: 90px;
            background: #fefae0;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 40px;
            cursor: pointer;
            transition: transform 0.3s, background 0.3s;
            box-shadow: 0 4px 8px rgba(0,0,0,0.2);
        }
        .card:hover {
            transform: scale(1.05);
        }
        .card.flipped {
            background: #80ed99;
            color: #22577a;
            cursor: default;
        }
        .card.wrong {
            background: #e63946 !important;
            color: #fff !important;
        }
        #message {
            margin-top: 20px;
            font-size: 20px;
            font-weight: bold;
            color: #495057;
        }
        /* --- ESTILOS DO RODAPÉ --- */
        footer {
            margin-top: auto;
            text-align: center;
            padding: 20px;
            font-size: 15px;
        }

        h1 {
            color: #22577a;
        }
    </style>
</head>
<body>
    <header>
        <img src="imagens/logo inovaciclo-Photoroom.png" alt="Logo InovaCiclo" style="height: 200px; ">
    </header>

    <nav>
        <ul>
            <li><a href="inicial.php">Página Inicial</a></li>
            <li><a href="index.php">Calendário</a></li>
            <li><a href="mapa.php">Mapa da Cidade</a></li>
            <li><a href="dicas.php">Dicas de Reciclagem</a></li>
            <li><a href="paginajogo.php" class="active-link">Jogos Interativos</a></li>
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
    
    <div class="app">
        <div class="modal fade" id="instructionModal" tabindex="-1" aria-labelledby="instructionModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="instructionModalLabel">🌱 Bem-vindo ao Jogo da Memória!</h5>
                    </div>
                    <div class="modal-body">
                        <p>Seu objetivo é combinar cartas com os mesmos ícones de reciclagem.</p>
                        <p>Complete todos os níveis antes do tempo acabar e aprenda a reciclar de forma divertida!</p>
                        <p>Pronto para começar?</p>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-primary" id="start-game-btn" style="background-color: #22577a; border: none">Começar Jogo!</button>
                    </div>
                </div>
            </div>
        </div>

        <div class="modal fade" id="endGameModal" tabindex="-1" aria-labelledby="endGameModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="endGameModalLabel"></h5>
                    </div>
                    <div class="modal-body" id="endGameModalBody">
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" style="background-color: #22577a; border: none">Fechar</button>
                        <button type="button" class="btn btn-success" onclick="restartGame()" style="background-color: #38A3A5; border: none">Jogar Novamente</button>
                    </div>
                </div>
            </div>
        </div>

        <h1>🌱 Jogo da Memória </h1>

        <div id="info">
            Nível: <span id="level-name">Fácil</span> | 
            ⏱ Tempo: <span id="timer">0</span> segundos | 
            ⭐ Pontos: <span id="score">0</span>
        </div>

        <button onclick="restartGame()">Reiniciar</button>

        <div id="game-board"></div>
        <div id="message"></div>
    </div>
    <footer>
        <p style="margin-top: 15px; font-size: 15px;">Desenvolvido por: Ana Julia, Eduarda, Geovana, Julia e Rodrigo.</p>
    </footer>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const levels = [
            { name: "Fácil", pairs: 4, time: 60, grid: "repeat(4, 90px)" },
            { name: "Médio", pairs: 6, time: 90, grid: "repeat(4, 90px)" },
            { name: "Difícil", pairs: 8, time: 120, grid: "repeat(4, 90px)" }
        ];

        const allIcons = ["📰","🥤","🍾","🥫","♻","🌱","🍎","📦","🛍","🍂","🚮","🌍"];

        let firstCard, secondCard, lock, score, timeLeft, timer;
        let currentLevelIndex = 0;

        function shuffle(array) {
            return array.sort(() => Math.random() - 0.5);
        }

        function startGame() {
            const level = levels[currentLevelIndex];
            const board = document.getElementById("game-board");

            board.innerHTML = "";
            board.style.gridTemplateColumns = level.grid;
            document.getElementById("message").innerText = "";
            document.getElementById("level-name").innerText = level.name;

            score = score || 0;
            document.getElementById("score").innerText = score;

            timeLeft = level.time;
            document.getElementById("timer").innerText = timeLeft;
            clearInterval(timer);

            let icons = shuffle(allIcons).slice(0, level.pairs);
            let cards = shuffle([...icons, ...icons]);

            cards.forEach(icon => {
                const card = document.createElement("div");
                card.classList.add("card");
                card.dataset.icon = icon;
                card.innerText = "❓";
                card.addEventListener("click", flipCard);
                board.appendChild(card);
            });

            timer = setInterval(() => {
                timeLeft--;
                document.getElementById("timer").innerText = timeLeft;
                if (timeLeft <= 0) {
                    clearInterval(timer);
                    showEndGameModal(false, "O tempo esgotou!");
                    lock = true;
                }
            }, 1000);
        }

        function flipCard() {
            if (lock || this.classList.contains("flipped")) return;

            this.classList.add("flipped");
            this.innerText = this.dataset.icon;

            if (!firstCard) {
                firstCard = this;
            } else {
                secondCard = this;
                checkMatch();
            }
        }

        function checkMatch() {
            if (firstCard.dataset.icon === secondCard.dataset.icon) {
                score += 10;
                document.getElementById("score").innerText = score;
                resetCards();
                if (document.querySelectorAll(".card.flipped").length === levels[currentLevelIndex].pairs * 2) {
                    clearInterval(timer);
                    nextLevel();
                }
            } else {
                lock = true;
                firstCard.classList.add("wrong");
                secondCard.classList.add("wrong");

                setTimeout(() => {
                    firstCard.classList.remove("flipped", "wrong");
                    secondCard.classList.remove("flipped", "wrong");
                    firstCard.innerText = "❓";
                    secondCard.innerText = "❓";
                    resetCards();
                }, 1000);
            }
        }

        function resetCards() {
            [firstCard, secondCard] = [null, null];
            lock = false;
        }

        function nextLevel() {
            if (currentLevelIndex < levels.length - 1) {
                document.getElementById("message").innerText = `🎉 Você concluiu o nível ${levels[currentLevelIndex].name}! Avançando...`;
                setTimeout(() => {
                    currentLevelIndex++;
                    startGame();
                }, 1500);
            } else {
                showEndGameModal(true, "");
            }
        }

        // FUNÇÃO PARA EXIBIR O MODAL DE FIM DE JOGO
        function showEndGameModal(win, reason) {
            const modalElement = document.getElementById('endGameModal');
            const modalTitle = document.getElementById('endGameModalLabel');
            const modalBody = document.getElementById('endGameModalBody');

            if (win) {
                modalTitle.textContent = '🎉 Parabéns!';
                modalBody.innerHTML = `<p>Você completou todos os níveis do Jogo da Memória.</p><p>Pontuação Final: <span id="final-score">${score}</span> ⭐</p>`;
            } else {
                modalTitle.textContent = '⏳ Tempo Esgotado!';
                modalBody.innerHTML = `<p>${reason}</p><p>Sua pontuação final foi de: <span id="final-score">${score}</span> ⭐</p>`;
            }

            const endGameModal = new bootstrap.Modal(modalElement);
            endGameModal.show();
        }

        // FUNÇÃO PARA REINICIAR O JOGO
        function restartGame() {
            score = 0;
            currentLevelIndex = 0;
            const endGameModal = bootstrap.Modal.getInstance(document.getElementById('endGameModal'));
            if (endGameModal) {
                endGameModal.hide();
            }
            startGame();
        }
        
        // Exibe o modal de instruções quando a página é carregada
        document.addEventListener('DOMContentLoaded', () => {
            const instructionModal = new bootstrap.Modal(document.getElementById('instructionModal'));
            instructionModal.show();
        });

        // Inicia o jogo quando o botão do modal de instruções é clicado
        document.getElementById('start-game-btn').addEventListener('click', () => {
            const instructionModal = bootstrap.Modal.getInstance(document.getElementById('instructionModal'));
            if (instructionModal) {
                instructionModal.hide();
            }
            startGame();
        });

    </script>
</body>
</html>