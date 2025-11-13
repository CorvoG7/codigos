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
        
        header{
            text-align: center; 
            padding-top: 20px;
        }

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
            max-width: 1250px;
            background: var(--card);
            border-radius: 16px;
            box-shadow: 0 12px 30px rgba(8,15,20,0.08);
            padding: 20px;
            box-sizing: border-box;
            margin: 20px auto; /* Centraliza o contêiner do jogo */
        }

        .controls {
            display: flex;
            gap: 8px;
            align-items: center;
            flex-wrap: wrap;
        }

        .meta {
            display: flex;
            gap: 12px;
            align-items: center;
            font-size: 14px;
        }

        .mode-btn {
            padding: 8px 12px;
            border-radius: 8px;
            border: 1px solid rgba(0,0,0,0.06);
            background: white;
            cursor: pointer;
            font-weight: 600;
        }

        .mode-btn.active {
            background: linear-gradient(90deg, var(--accent), var(--accent-2));
            color: white;
            border-color: transparent;
        }

        #restart {
            background-color: #f0f0f0;
            border-color: #ccc;
        }

        #restart:hover {
            background-color: #e0e0e0;
        }

        main {
            display:grid;
            grid-template-columns: 1fr 360px;
            gap:18px;
            align-items:start;
        }

        /* Playground / items */
        .board {
            background: linear-gradient(180deg, rgba(255,255,255,0.85), rgba(255,255,255,0.9));
            border-radius:12px;
            padding:16px;
            min-height:420px;
            box-shadow:inset 0 1px 0 rgba(0,0,0,0.02);
        }

        .items-area{
            display:flex;
            gap:12px;
            flex-wrap:wrap;
            align-items:flex-start;
            padding:8px;
        }
        .item {
            width:120px;
            height:120px;
            background:linear-gradient(180deg,#fff,#fbfbfb);
            border-radius:12px;
            box-shadow:0 6px 18px rgba(9,20,30,0.06);
            display:flex;
            flex-direction:column;
            align-items:center;
            justify-content:center;
            gap:6px;
            user-select:none;
            cursor:grab;
            border:3px solid transparent;
            transition:transform .18s ease, box-shadow .18s ease;
        }
        .item:active{ cursor:grabbing; transform:scale(.98); }
        .item img{ width:48px; height:48px; object-fit:contain; }
        .item .label{ font-size:13px; font-weight:600; text-align:center; }

        /* Dropzones (lixeiras) */
        .trash-row{
            display:flex;
            gap:12px;
            justify-content:space-around;
            margin-top:14px;
        }
        .trash {
            flex:1;
            min-width:120px;
            max-width:180px;
            background:linear-gradient(180deg,rgba(255,255,255,0.6),rgba(255,255,255,0.75));
            border-radius:12px;
            padding:8px;
            text-align:center;
            border:2px dashed rgba(0,0,0,0.06);
            transition:transform .14s ease, border-color .14s ease, box-shadow .14s ease;
            position:relative;
            min-height:120px;
        }
        .trash.highlight{
            transform:translateY(-6px) scale(1.02);
            border-color: rgba(34,87,122,0.8);
            box-shadow: 0 10px 30px rgba(34,87,122,0.08);
        }
        .trash .name{
            font-weight:700;
            font-size:14px;
            margin-top:8px;
        }
        .trash .hint{
            font-size:12px;
            margin-top:6px;
            opacity:0.6;
        }

        /* feedback animation */
        .item.correct {
            animation: pop-success .7s ease;
            border-color: rgba(46,204,113,0.9);
            box-shadow:0 16px 30px rgba(46,204,113,0.12);
        }
        .item.wrong {
            animation: pop-wrong .6s ease;
            border-color: rgba(231,76,60,0.9);
            box-shadow: 0 10px 30px rgba(231,76,60,0.08);
        }
        @keyframes pop-success{
            0%{ transform: scale(1); }
            40%{ transform: scale(1.12) rotate(-3deg); }
            100%{ transform: scale(1); }
        }
        @keyframes pop-wrong{
            0%{ transform: translateX(0) }
            25%{ transform: translateX(-8px) rotate(-4deg) }
            50%{ transform: translateX(8px) rotate(4deg) }
            100%{ transform: translateX(0) }
        }

        /* side panel */
        .side {
            display:flex;
            flex-direction:column;
            gap:12px;
        }
        .card{
            background:linear-gradient(180deg,#fff,#fbfeff);
            padding:12px;
            border-radius:12px;
            box-shadow:0 8px 26px rgba(9,20,30,0.04);
        }
        .card h3{ margin:0 0 8px 0; font-size:15px; color:var(--accent); }
        .score{
            display:flex;
            gap:8px;
            align-items:center;
            justify-content:space-between;
            font-size:16px;
            font-weight:700;
        }
        .progress{
            height:10px;
            background:rgba(0,0,0,0.06);
            border-radius:8px;
            overflow:hidden;
            margin-top:8px;
        }
        .progress > div{
            height:100%;
            width:0%;
            background:linear-gradient(90deg,var(--accent),var(--accent-2));
            transition:width .4s ease;
        }
        .lives{
            display:flex;
            gap:6px;
            align-items:center;
        }
        .life {
            width:18px; height:18px; border-radius:4px; background:var(--accent-2);
        }
        .life.empty{ background:rgba(0,0,0,0.08); }

        /* footer small tips */
        .tips{ font-size:13px; color:#445; opacity:0.9; }

        /* confetti pieces */
        .confetti-piece{
            position:fixed;
            pointer-events:none;
            z-index:9999;
            width:8px; height:12px;
            opacity:0.95;
            transform-origin:center;
        }

        /* small responsive */
        @media(max-width:980px){
            main{ grid-template-columns: 1fr; }
            .side{ order:2; }
        }

        /* --- ESTILOS DO RODAPÉ --- */
        footer {
            margin-top: auto; /* Empurra o rodapé para o final da página */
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
        <img src="imagens/logo inovaciclo-Photoroom.png" alt="Logo InovaCiclo" style="height: 200px;" />
    </header>

    <nav> 
        <ul>
            <li><a href="inicial.php">Página Inicial</a></li>
            <li><a href="index.php">Calendário</a></li>
            <li><a href="mapa.php">Mapa da Cidade</a></li>
            <li><a href="dicas.php">Dicas de Reciclagem</a></li>
            <li><a href="paginajogo.php"  class="active-link">Jogos Interativos</a></li>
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

    <div class="app" role="application" aria-label="Jogo de separação do lixo">
        <h1>♻️ Separação do Lixo - Arrasta e Solta</h1>
        <div class="controls">
            <div class="meta">
                <div>Modo:</div>
                <button class="mode-btn active" data-mode="easy">Fácil</button>
                <button class="mode-btn" data-mode="medium">Médio</button>
                <button class="mode-btn" data-mode="hard">Difícil</button>
            </div>
            <div style="width:8px"></div>
            <button id="restart" class="mode-btn" title="Reiniciar jogo">Reiniciar</button>
        </div>

        <main>
            <section class="board" aria-live="polite">
                <div id="instructions" style="font-size:14px; margin-bottom:8px;">Arraste cada item para a lixeira correta.</div>
                <div id="itemsArea" class="items-area" aria-label="Itens arrastáveis"></div>
                <div class="trash-row" aria-label="Lixeiras">
                    <div class="trash" data-accept="plastico" id="trash-plastico" tabindex="0">
                        <div style="font-size:28px">🟥</div>
                        <div class="name">Plástico</div>
                    </div>
                    <div class="trash" data-accept="papel" id="trash-papel" tabindex="0">
                        <div style="font-size:28px">🟦</div>
                        <div class="name">Papel</div>
                    </div>
                    <div class="trash" data-accept="vidro" id="trash-vidro" tabindex="0">
                        <div style="font-size:28px">🟩</div>
                        <div class="name">Vidro</div>
                    </div>
                    <div class="trash" data-accept="organico" id="trash-organico" tabindex="0">
                        <div style="font-size:28px">🟫</div>
                        <div class="name">Orgânico</div>
                    </div>
                    <div class="trash" data-accept="metal" id="trash-metal" tabindex="0">
                        <div style="font-size:28px">🟨</div>
                        <div class="name">Metal</div>
                    </div>
                    <div class="trash" data-accept="perigoso" id="trash-perigoso" tabindex="0">
                        <div style="font-size:28px">⚠️</div>
                        <div class="name">Não reciclável / Perigoso</div>
                    </div>
                </div>
            </section>
            <aside class="side">
                <div class="card">
                    <h3>Pontuação</h3>
                    <div class="score">
                        <div>Score: <span id="score">0</span></div>
                        <div>Acertos: <span id="correctCount">0</span></div>
                    </div>
                    <div class="progress" aria-hidden="true">
                        <div id="progressBar" style="width:0%"></div>
                    </div>
                    <div style="margin-top:8px" class="tips">Streak: <span id="streak">0</span></div>
                </div>
                <div class="card">
                    <h3>Vidas & Tempo</h3>
                    <div class="lives" id="livesArea" aria-hidden="true"></div>
                    <div style="margin-top:8px">Tempo restante: <strong id="timer">—</strong></div>
                </div>
                <div class="card">
                    <h3>Instruções rápidas</h3>
                    <ul style="margin:6px 0 0 18px; padding:0; font-size:13px;">
                        <li>Arraste um item e solte sobre a lixeira correta.</li>
                        <li>Modo difícil reduz tempo e aumenta itens.</li>
                        <li>Pontos extras por sequência de acertos.</li>
                    </ul>
                </div>
            </aside>
        </main>
    </div>

    <div class="modal fade" id="endGameModal" tabindex="-1" aria-labelledby="endGameModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="endGameModalLabel"></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body" id="endGameModalBody">
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-primary" data-bs-dismiss="modal" style="background-color: #22577a; border: none">Fechar</button>
                    <button type="button" class="btn btn-success" onclick="restartGame()" style="background-color: #38A3A5; border: none">Jogar Novamente</button>
                </div>
            </div>
        </div>
    </div>
    
    <div class="modal fade" id="instructionModal" tabindex="-1" aria-labelledby="instructionModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="instructionModalLabel">🌱 Bem-vindo ao Arrasta e Solta!</h5>
                </div>
                <div class="modal-body">
                    <p>O objetivo é arrastar cada item para a lixeira de reciclagem correta antes que o tempo acabe. Preste atenção nas categorias!</p>
                    <ul>
                        <li>✅ Acerte para ganhar pontos e manter sua vida.</li>
                        <li>❌ Erre e perca uma vida. Quando as vidas acabam, o jogo termina!</li>
                        <li>💥 Fique atento à sua sequência de acertos para conseguir mais pontos.</li>
                    </ul>
                    <p>Pronto para começar?</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-primary" id="start-game-btn" style="background-color: #22577a; border: none">Começar Jogo!</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>

    // --- Dados: itens e categorias ---
    const ITEM_POOL = [
        { id: 'pet', label: 'Garrafa PET', category: 'plastico', emoji: '🧴' },
        { id: 'jornal', label: 'Jornal velho', category: 'papel', emoji: '📰' },
        { id: 'caixa', label: 'Caixa de papelão', category: 'papel', emoji: '📦' },
        { id: 'pote_vidro', label: 'Pote de vidro', category: 'vidro', emoji: '🍶' },
        { id: 'frasco', label: 'Frasco de vidro', category: 'vidro', emoji: '🍾' },
        { id: 'casca', label: 'Casca de banana', category: 'organico', emoji: '🍌' },
        { id: 'resto_comida', label: 'Resto de comida', category: 'organico', emoji: '🥬' },
        { id: 'pilha', label: 'Pilha usada', category: 'perigoso', emoji: '🔋' },
        { id: 'lixa', label: 'Lâmpada quebrada', category: 'perigoso', emoji: '💡' },
        { id: 'copos_plastico', label: 'Copos descartáveis', category: 'plastico', emoji: '🥤' },
        { id: 'papel_engordurado', label: 'Papel engordurado', category: 'organico', emoji: '🍕' },
        { id: 'fio_eletrico', label: 'Cabo eletrônico', category: 'perigoso', emoji: '🔌' },
        { id: 'garfo', label: 'Talheres', category: 'metal', emoji: '🍴'},
        { id: 'corrente', label: 'Corrente', category: 'metal', emoji: '⛓'}
    ];

    // mapeamento de pontuação por dificuldade
    const DIFFICULTY = {
        easy:   { items: 6, time: 90, lives: 4 },
        medium: { items: 9, time: 70, lives: 3 },
        hard:   { items: 12, time: 50, lives: 2 }
    };

    // estado do jogo
    let state = {
        mode: 'easy',
        items: [],
        score: 0,
        correct: 0,
        streak: 0,
        lives: 4,
        timeLeft: 90,
        timerInterval: null
    };

    // referências DOM
    const itemsArea = document.getElementById('itemsArea');
    const scoreEl = document.getElementById('score');
    const correctCountEl = document.getElementById('correctCount');
    const streakEl = document.getElementById('streak');
    const progressBar = document.getElementById('progressBar');
    const livesArea = document.getElementById('livesArea');
    const timerEl = document.getElementById('timer');
    const modeButtons = document.querySelectorAll('.mode-btn[data-mode]');
    const restartBtn = document.getElementById('restart');

    // audio (WebAudio quick synth)
    const AudioContext = window.AudioContext || window.webkitAudioContext;
    const audioCtx = new AudioContext();

    // make quick beep
    function playTone(type='success') {
        if (!audioCtx) return;
        const o = audioCtx.createOscillator();
        const g = audioCtx.createGain();
        o.connect(g); g.connect(audioCtx.destination);
        o.type = 'sine';
        if (type === 'success') {
            o.frequency.value = 880;
            g.gain.value = 0.0001;
            g.gain.exponentialRampToValueAtTime(0.18, audioCtx.currentTime + 0.02);
            o.start();
            o.frequency.exponentialRampToValueAtTime(1320, audioCtx.currentTime + 0.12);
            setTimeout(()=>{ g.gain.exponentialRampToValueAtTime(0.0001, audioCtx.currentTime + 0.06); o.stop(audioCtx.currentTime + 0.06); },160);
        } else {
            o.frequency.value = 220;
            g.gain.value = 0.0001;
            g.gain.exponentialRampToValueAtTime(0.14, audioCtx.currentTime + 0.02);
            o.start();
            o.frequency.exponentialRampToValueAtTime(120, audioCtx.currentTime + 0.18);
            setTimeout(()=>{ g.gain.exponentialRampToValueAtTime(0.0001, audioCtx.currentTime + 0.06); o.stop(audioCtx.currentTime + 0.06); },220);
        }
    }

    // confetti simples
    function spawnConfetti(x, y) {
        const colors = ['#FF6B6B','#FFD93D','#6BCB77','#4D96FF','#A66CFF'];
        for (let i=0;i<16;i++){
            const el = document.createElement('div');
            el.className = 'confetti-piece';
            document.body.appendChild(el);
            el.style.left = (x + (Math.random()*80 - 40)) + 'px';
            el.style.top = (y + (Math.random()*20 - 20)) + 'px';
            el.style.background = colors[Math.floor(Math.random()*colors.length)];
            el.style.transform = `rotate(${Math.random()*360}deg)`;
            el.style.width = (6 + Math.random()*8)+'px';
            el.style.height = (8 + Math.random()*10)+'px';
            const dur = 1200 + Math.random()*1200;
            el.animate([
                { transform: `translateY(0) rotate(${Math.random()*360}deg)`, opacity:1 },
                { transform: `translateY(${200 + Math.random()*200}px) rotate(${Math.random()*720}deg)`, opacity:0.1 }
            ], { duration: dur, easing: 'cubic-bezier(.2,.7,.2,1)'});
            setTimeout(()=> el.remove(), dur+50);
        }
    }

    // util: embaralhar array
    function shuffle(arr){ return arr.slice().sort(()=>Math.random()-0.5); }

    // cria itens no DOM conforme dificuldade
    function setupItems(mode){
        const cfg = DIFFICULTY[mode];
        // pegar uma amostra aleatória do pool (evitar repetir id)
        const shuffled = shuffle(ITEM_POOL);
        const sample = shuffled.slice(0, cfg.items);
        state.items = sample.map(it => ({...it}));
        renderItems();
        updateProgress();
    }

    // renderiza itens como elementos arrastáveis
    function renderItems(){
        itemsArea.innerHTML = '';
        state.items.forEach((it, i) => {
            const el = document.createElement('div');
            el.className = 'item';
            el.draggable = true;
            el.id = 'item-'+it.id+'-'+i;
            el.dataset.category = it.category;
            el.dataset.id = it.id;
            el.innerHTML = `<div style="font-size:32px">${it.emoji}</div><div class="label">${it.label}</div>`;
            itemsArea.appendChild(el);

            // drag events
            el.addEventListener('dragstart', (e) => {
                e.dataTransfer.setData('text/plain', JSON.stringify({category: it.category, id: it.id, domId: el.id}));
                // subtle cue
                el.style.opacity = '0.6';
                setTimeout(()=> el.classList.add('dragging'), 10);
            });
            el.addEventListener('dragend', () => {
                el.style.opacity = '';
                el.classList.remove('dragging');
            });
        });
    }

    // eventos dropzones
    const trashEls = document.querySelectorAll('.trash');
    trashEls.forEach(t => {
        t.addEventListener('dragover', (e) => {
            e.preventDefault();
            t.classList.add('highlight');
        });
        t.addEventListener('dragleave', (e) => {
            t.classList.remove('highlight');
        });
        t.addEventListener('drop', (e) => {
            e.preventDefault();
            t.classList.remove('highlight');
            let payload;
            try{ payload = JSON.parse(e.dataTransfer.getData('text/plain')); }catch(e){ return; }
            if (!payload) return;
            handleDrop(payload, t);
        });

        // keyboard accessibility: allow pressing Enter to "drop" currently focused item (basic)
        t.addEventListener('keydown', (e) => {
            if (e.key === 'Enter' || e.key === ' ') {
                // no full keyboard drag/drop implementation, but we can give hint
                const message = 'Para acessibilidade completa, arraste com o mouse ou toque.';
                alert(message);
            }
        });
    });

    // lógica quando soltar item
    function handleDrop(payload, trashEl){
        const correctCategory = trashEl.dataset.accept;
        const itemCategory = payload.category;
        const domId = payload.domId;
        const itemEl = document.getElementById(domId);
        // if element doesn't exist (already removed), return
        if (!itemEl) return;

        if (itemCategory === correctCategory){
            // acerto
            state.score += 10 + Math.floor(state.streak/3)*5;
            state.correct += 1;
            state.streak += 1;
            playTone('success');
            itemEl.classList.add('correct');
            // confetti at trash position
            const rect = trashEl.getBoundingClientRect();
            spawnConfetti(rect.left + rect.width/2, rect.top + 20);
            // animação: fade out and remove
            setTimeout(()=> itemEl.remove(), 400);
        } else {
            // erro
            state.score = Math.max(0, state.score - 5);
            state.streak = 0;
            state.lives -= 1;
            playTone('error');
            itemEl.classList.add('wrong');
            // shake then return (no removal)
            setTimeout(()=> itemEl.classList.remove('wrong'), 700);
        }
        updateUI();

        // check win/lose
        if (state.lives <= 0) endGame(false, 'Você ficou sem vidas.');
        // if no items left in DOM -> win
        const remaining = itemsArea.querySelectorAll('.item').length;
        if (remaining === 1 && itemCategory === correctCategory) endGame(true);
    }

    // atualiza UI
    function updateUI(){
        scoreEl.textContent = state.score;
        correctCountEl.textContent = state.correct;
        streakEl.textContent = state.streak;
        updateProgress();
        renderLives();
    }

    // progress bar: percent of items completed
    function updateProgress(){
        const total = DIFFICULTY[state.mode].items;
        const done = state.correct;
        const pct = Math.min(100, Math.round((done / total) * 100));
        progressBar.style.width = pct + '%';
    }

    // desenha vidas
    function renderLives(){
        livesArea.innerHTML = '';
        const total = DIFFICULTY[state.mode].lives;
        for (let i=0;i<total;i++){
            const div = document.createElement('div');
            div.className = 'life' + (i < state.lives ? '' : ' empty');
            livesArea.appendChild(div);
        }
    }

    // tempo
    function startTimer(){
        if (state.timerInterval) clearInterval(state.timerInterval);
        state.timerInterval = setInterval(()=>{
            state.timeLeft -= 1;
            timerEl.textContent = formatTime(state.timeLeft);
            if (state.timeLeft <= 0){
                clearInterval(state.timerInterval);
                endGame(false, 'Tempo esgotado');
            }
        }, 1000);
    }
    function stopTimer(){
        if (state.timerInterval) clearInterval(state.timerInterval);
        state.timerInterval = null;
    }
    function formatTime(t){
        if (t === null || t === undefined) return '—';
        const mm = Math.floor(t/60).toString().padStart(2,'0');
        const ss = (t%60).toString().padStart(2,'0');
        return `${mm}:${ss}`;
    }

    // final do jogo (AGORA COM MODAL)
    function endGame(win, reason) {
        stopTimer();
        // bloquear drag (remover draggable)
        document.querySelectorAll('.item').forEach(it => it.draggable = false);

        // Get a referência para o modal e seus elementos
        const modal = new bootstrap.Modal(document.getElementById('endGameModal'));
        const modalTitle = document.getElementById('endGameModalLabel');
        const modalBody = document.getElementById('endGameModalBody');

        if (win) {
            modalTitle.textContent = '🏆 Parabéns! Você venceu!';
            modalBody.innerHTML = `<p>Você conseguiu reciclar todos os itens a tempo e com as vidas restantes. Sua pontuação final foi de: <strong>${state.score}</strong>!</p>`;
            playTone('success'); // Toca o som de sucesso
            spawnConfetti(window.innerWidth / 2, window.innerHeight / 2); // Exibe o confetti no centro
        } else {
            modalTitle.textContent = '❌ Fim de Jogo';
            modalBody.innerHTML = `<p>O jogo terminou. ${reason ? reason : ''} Sua pontuação final foi de: <strong>${state.score}</strong>. Tente novamente!</p>`;
            playTone('error'); // Toca o som de erro
        }

        // Exibe o modal
        modal.show();
    }

    // modos
    modeButtons.forEach(btn => {
        btn.addEventListener('click', () => {
            modeButtons.forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
            state.mode = btn.dataset.mode;
            restartGame();
        });
    });

    // reiniciar
    restartBtn.addEventListener('click', restartGame);

    function restartGame(){
        // reset estado
        const cfg = DIFFICULTY[state.mode];
        state.score = 0;
        state.correct = 0;
        state.streak = 0;
        state.lives = cfg.lives;
        state.timeLeft = cfg.time;
        stopTimer();
        setupItems(state.mode);
        updateUI();
        timerEl.textContent = formatTime(state.timeLeft);
        startTimer();
    }

    // NOVO CÓDIGO AQUI: MODAL DE INSTRUÇÕES E INÍCIO
    function showInstructionModal() {
        const instructionModalEl = document.getElementById('instructionModal');
        const instructionModal = new bootstrap.Modal(instructionModalEl);
        instructionModal.show();
    }

    // O jogo só deve iniciar após o clique no botão "Começar Jogo"
    document.getElementById('start-game-btn').addEventListener('click', () => {
        const instructionModal = bootstrap.Modal.getInstance(document.getElementById('instructionModal'));
        if (instructionModal) {
            instructionModal.hide();
        }
        restartGame();
    });

    // Chama a função de inicialização após o DOM ser totalmente carregado
    document.addEventListener('DOMContentLoaded', () => {
        // Exibe o modal de instruções ao carregar a página
        showInstructionModal();
    });

    // small UX: allow touch devices to simulate drag by long-press - minimal approach
    // (native HTML5 drag on touch isn't great; for production consider pointer events)
    (function addTouchSupport(){
        let touchStartEl = null;
        let longPressTimer = null;
        document.addEventListener('touchstart', (e) => {
            const t = e.target.closest('.item');
            if (!t) return;
            touchStartEl = t;
            longPressTimer = setTimeout(() => {
                // begin "drag" by cloning element and following touch
                const clone = t.cloneNode(true);
                clone.style.position = 'fixed';
                clone.style.left = (e.touches[0].clientX - 40) + 'px';
                clone.style.top = (e.touches[0].clientY - 40) + 'px';
                clone.style.opacity = '0.9';
                clone.style.pointerEvents = 'none';
                clone.id = 'touch-clone';
                document.body.appendChild(clone);
                function move(ev){
                    const c = document.getElementById('touch-clone');
                    if (c) {
                        c.style.left = (ev.touches[0].clientX - 40) + 'px';
                        c.style.top = (ev.touches[0].clientY - 40) + 'px';
                    }
                }
                function end(ev){
                    document.removeEventListener('touchmove', move);
                    document.removeEventListener('touchend', end);
                    const c = document.getElementById('touch-clone');
                    if (c) c.remove();
                    // find trash under last touch
                    const el = document.elementFromPoint(ev.changedTouches[0].clientX, ev.changedTouches[0].clientY);
                    const trash = el ? el.closest('.trash') : null;
                    if (trash){
                        // simulate drop
                        const payload = { category: t.dataset.category, id: t.dataset.id, domId: t.id };
                        handleDrop(payload, trash);
                        t.remove(); // remove original on success case will be attempted in handleDrop
                    }
                }
                document.addEventListener('touchmove', move);
                document.addEventListener('touchend', end);
            }, 220); // long press
        });

        document.addEventListener('touchend', (e) => {
            if (longPressTimer) clearTimeout(longPressTimer);
            longPressTimer = null;
        });
    })();

    </script>

    <footer>
        <p style="margin-top: 15px; font-size: 15px;">Desenvolvido por: Ana Julia, Eduarda, Geovana, Julia e Rodrigo.</p>
    </footer>

</body>
</html>