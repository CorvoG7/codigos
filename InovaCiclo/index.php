<?php
session_start();

date_default_timezone_set('America/Sao_ Paulo');

$mesExibir = isset($_GET['mes']) ? (int)$_GET['mes'] : (int)date('m');
$anoExibir = isset($_GET['ano']) ? (int)$_GET['ano'] : date('Y');


if ($mesExibir < 1 || $mesExibir > 12) {
    $mesExibir = (int)date('m');
}


$mesAnterior = $mesExibir - 1;
$anoAnterior = $anoExibir;
if ($mesAnterior < 1) {
    $mesAnterior = 12;
    $anoAnterior--;
}


$mesProximo = $mesExibir + 1;
$anoProximo = $anoExibir;
if ($mesProximo > 12) {
    $mesProximo = 1;
    $anoProximo++;
}

function gerarCalendarioMes($ano, $mes, $diaAtual, $mesAtual, $anoAtual, $mesAnterior, $anoAnterior, $mesProximo, $anoProximo) {
    $nomesMeses = [
        1 => 'Janeiro', 2 => 'Fevereiro', 3 => 'Março', 4 => 'Abril',
        5 => 'Maio', 6 => 'Junho', 7 => 'Julho', 8 => 'Agosto',
        9 => 'Setembro', 10 => 'Outubro', 11 => 'Novembro', 12 => 'Dezembro'
    ];

    // Array de feriados nacionais fixos (formato dd-mm)
    $feriados = [
        '01-01' => 'Ano Novo',
        '21-04' => 'Tiradentes',
        '01-05' => 'Dia do Trabalho',
        '07-09' => 'Independência',
        '12-10' => 'Nossa Senhora Aparecida',
        '02-11' => 'Finados',
        '15-11' => 'Proclamação da República',
        '25-12' => 'Natal'
    ];
    
    $feriadosDoMes = [];
    foreach ($feriados as $data => $nome) {
        list($d, $m) = explode('-', $data);
        if ((int)$m == $mes) {
            $feriadosDoMes[$d] = $nome;
        }
    }

    $primeiroDiaTimestamp = mktime(0, 0, 0, $mes, 1, $ano); 

    $diaDaSemanaPrimeiroDia = date('w', $primeiroDiaTimestamp); 

    $totalDiasNoMes = cal_days_in_month(CAL_GREGORIAN, $mes, $ano);

    $coresPorDia = [
        1=> 'setor1', 
        2=> 'setor2', 
        3=> 'setor3', 
        4=> 'setor4', 
        5=> 'setor5'
    ];

    echo '<h2>➤ Calendário de Coleta</h2>';
    
    echo '<div class="calendario-nav">';
    echo '<a href="?mes=' . $mesAnterior . '&ano=' . $anoAnterior . '" class="button"> ◀ </a>';
    echo '<h3>' . $nomesMeses[$mes] . ' ' . $ano . '</h3>';
    echo '<a href="?mes=' . $mesProximo . '&ano=' . $anoProximo . '" class="button"> ▶</a>';
    echo '</div>'; 
    
    if (!empty($feriadosDoMes)) {
        echo '<div class="lista-feriados">';
        echo '<h4>Feriados do Mês:</h4>';
        echo '<ul>';
        foreach ($feriadosDoMes as $diaFeriado => $nomeFeriado) {
            echo '<li>Dia ' . $diaFeriado . ': ' . $nomeFeriado . '</li>';
        }
        echo '</ul>';
        echo '</div>';
    }


    echo '<div class="calendario">'; 


    echo '<div class="dia-semana dia-folga">Dom</div>';
    echo '<div class="dia-semana dia-sem-seg">Seg</div>';
    echo '<div class="dia-semana dia-sem-ter">Ter</div>';
    echo '<div class="dia-semana dia-sem-qua">Qua</div>';
    echo '<div class="dia-semana dia-sem-qui">Qui</div>';
    echo '<div class="dia-semana dia-sem-sex">Sex</div>';
    echo '<div class="dia-semana dia-folga">Sáb</div>';


    for ($i = 0; $i < $diaDaSemanaPrimeiroDia; $i++) {
        echo '<div class="dia-calendario dia-vazio"></div>'; 
    }


    for ($dia = 1; $dia <= $totalDiasNoMes; $dia++) {
        $classeExtra = '';
        $nomeFeriado = '';

        $chaveFeriado = sprintf('%02d-%02d', $dia, $mes);
        
        if (array_key_exists($chaveFeriado, $feriados)) {
            $classeExtra = ' feriado';
            $nomeFeriado = $feriados[$chaveFeriado];
        } else {
            $diaDaSemanaNumero = date('N', mktime(0, 0, 0, $mes, $dia, $ano));
            if(isset($coresPorDia[$diaDaSemanaNumero])) {
                $classeExtra = ' ' . $coresPorDia[$diaDaSemanaNumero];
            } else {
                $classeExtra = ' folga';
            }
        }

        if ($dia == $diaAtual && (int)$mes == (int)$mesAtual && (int)$ano == (int)$anoAtual) {
            $classeExtra .= ' coleta-hoje';
        }
        
        echo '<div class="dia-calendario' . $classeExtra . '">';
        echo '<div class="dia-numero">' . $dia . '</div>';
        if ($nomeFeriado) {
            echo '<div class="feriado-nome">' . $nomeFeriado . '</div>';
        }
        echo '</div>';
    }

    echo '</div>';
    return $feriadosDoMes;
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title> 🌱 Calendário de Coleta - InovaCiclo</title>
    <link rel="stylesheet" href="InovaCiclo.css?v=<?php echo time();?>" />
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

        .button, .dropbtn {
            background-color: #fff;
            color: black;
            padding: 10px 16px;
            text-decoration: none;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            transition: background-color 0.3s, transform 0.2s;
            display: inline-block;
            text-align: center;
            cursor: pointer;
            }

        .dropdown {
            position: relative;
            display: inline-block;
            }

        .dropdown-content, .dropdown-content2, .dropdown-content3, .dropdown-content4, .dropdown-content5, .dropdown-content-folga {
            display: none;
            position: absolute;
            min-width: 160px;
            z-index: 1;
            top: 100%;
            border-radius: 6px;
            box-shadow: 0px 8px 16px 0px rgba(0,0,0,0.2);
            }

        .dropdown-content a, .dropdown-content2 a, .dropdown-content3 a, .dropdown-content4 a, .dropdown-content5 a, .dropdown-content-folga a {
            color: #fff;
            padding: 12px 16px;
            text-decoration: none;
            display: block;
            font-size: 15px;
            text-align: left;
            }

        .dropdown:hover .dropdown-content, .dropdown:hover .dropdown-content2, .dropdown:hover .dropdown-content3, .dropdown:hover .dropdown-content4, .dropdown:hover .dropdown-content5, .dropdown:hover .dropdown-content-folga {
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

        .dropdown-content-folga {
             background-color: #FDC1C1;
              }

        .dropdown-content-folga a {
             color: #581818 !important;
              }


        .dia-calendario.coleta-hoje {
            background-color: #FFD700;
             border: 1px solid #FFA500;
        }

        .dia-calendario.dia-vazio {
            background-color: #f8f8f8;
            border: 1px dashed #C0C0C0;
        }

        .calendario-nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .calendario-nav .button {
            background-color: #22577a;
             color: white;
             padding: 10px 15px;
             border-radius: 5px;
             text-decoration: none;
             font-size: 1.2em;
        }

        .calendario-nav .button:hover {
            background-color: #122E5F;
        }

        .calendario-nav h3 {
            color: #22577a; 
            margin: 0; 
            font-size: 1.5em; 
            border-bottom: 2px solid #80ed99;
        }
        
        .lista-feriados { 
            padding: 15px;
            margin-bottom: 20px; 
            background-color: #FFC3C3;
            border: 1px solid #DA7878; 
            border-radius: 8px; 
            text-align: center;
        }

        .lista-feriados h4 {
             margin-top: 0;
             margin-bottom: 10px; 
             color: #7C1919; 
        }

        .lista-feriados ul { 
            list-style: none;
            padding: 0; 
            margin: 0;
        }

        .lista-feriados li {
            margin-bottom: 5px;
            color: #7C1919; 
        }

        .dia-calendario.feriado {
            background-color: #FDC1C1;
            border: 1px solid #DA6060;
        }

        .feriado-nome { 
            font-size: 0.75em;
            margin-top: 4px;
            color: #581818;
            font-weight: bold;
            foverflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
            padding: 0 2px;
        }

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
            <li><a href="index.php" class="active">Calendário</a></li>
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

    <div class="container">
        <section id="calendario" class="section">
            <?php
            $feriadosEsteMes = gerarCalendarioMes($anoExibir, $mesExibir, date('d'), date('m'), date('Y'), $mesAnterior, $anoAnterior, $mesProximo, $anoProximo);
            ?>

            <div style="margin-top: 20px; display: flex; gap: 15px; flex-wrap: wrap; justify-content: center;">
                <div style="display: flex; align-items: center;">
                    <div style="width: 20px; height: 20px; background-color: #FFD700; margin-right: 8px; border: 1px solid #FFA500;"></div>
                    <span>Hoje</span>
                </div>
                <div class="dropdown">
                    <div class="dropbtn" style="display: flex; align-items: center;">
                        <div style="width: 20px; height: 20px; background-color: #C367F7; margin-right: 8px; border-left: 4px solid #700C8E;"></div>
                        <span>Setor 1</span>
                    </div>
                    <div class="dropdown-content">
                        <a style="font-weight: bold;"> Bairros - Setor 1</a>
                        <a> • Jd. Santa Rosa<br>• Jd. Santa Paula<br>•Agostinho Franco<br>•Paulicéia<br>•Jd. Nogara<br>•Ana Maria</br>•Labor</a>
                    </div>
                </div>
                <div class="dropdown">
                    <div class="dropbtn" style="display: flex; align-items: center;">
                        <div style="width: 20px; height: 20px; background-color: #60BDEB; margin-right: 8px; border-left: 4px solid #115F9B;"></div>
                        <span>Setor 2</span>
                    </div>
                    <div class="dropdown-content2">
                        <a style="font-weight: bold;"> Bairros - Setor 2</a>
                        <a> •Jd. Sampaio I<br>•Jd. Sampaio II<br>•Jd. Esplanada<br>•Jd. Ipê<br>•Jd. Paulista<br>•Portal dos Nobres</a>
                    </div>
                </div>
                <div class="dropdown">
                    <div class="dropbtn" style="display: flex; align-items: center;">
                        <div style="width: 20px; height: 20px; background-color: #F978D2; margin-right: 8px; border-left: 4px solid #A5078B;"></div>
                        <span>Setor 3</span>
                    </div>
                    <div class="dropdown-content3">
                        <a style="font-weight: bold;"> Bairros - Setor 3</a>
                        <a>•Centro A<br>•Jd. São Lourenço<br>•Jd. Meguita<br>•Vila Brasília</a>
                    </div>
                </div>
                <div class="dropdown">
                    <div class="dropbtn" style="display: flex; align-items: center;">
                        <div style="width: 20px; height: 20px; background-color: #F3AF48; margin-right: 8px; border-left: 4px solid #D16B05;"></div>
                        <span>Setor 4</span>
                    </div>
                    <div class="dropdown-content4">
                        <a style="font-weight: bold;"> Bairros - Setor 4</a>
                        <a>•Centro B<br>•Jd. Aeroporto<br>•Alianças<br>•Amandaba</a>
                    </div>
                </div>
                <div class="dropdown">
                    <div class="dropbtn" style="display: flex; align-items: center;">
                        <div style="width: 20px; height: 20px; background-color: #9CD768; margin-right: 8px; border-left: 4px solid #6FB00D; "></div>
                        <span>Setor 5</span>
                    </div>
                    <div class="dropdown-content5">
                        <a style="font-weight: bold;"> Bairros - Setor 5</a>
                        <a> •Jd. Nsa. de Fátima<br>•São Lourenço de Fátima<br>•São João da Saudade<br>•Colina verde<br>•Morada do sol<br>•Sonho Meu<br>•Vale do Sol</a>
                    </div>
                </div>
                <div class="dropdown">
                    <div class="dropbtn" style="display: flex; align-items: center;">
                        <div style="width: 20px; height: 20px; background-color: #FDC1C1; margin-right: 8px; border: 1px solid #E87878;"></div>
                        <span>Folga / Feriados</span>
                    </div>
                    <div class="dropdown-content dropdown-content-folga">
                        <?php if (!empty($feriadosEsteMes)): ?>
                            <a style="font-weight: bold;">Feriados do Mês</a>
                            <?php foreach ($feriadosEsteMes as $diaFeriado => $nomeFeriado): ?>
                                <a> • Dia <?php echo $diaFeriado; ?>: <?php echo $nomeFeriado; ?></a>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <a>Nenhum feriado este mês</a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </section>
    </div>

    <div class="container">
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

