<?php
include __DIR__ . '/../conexao.php';

/* ---------- Ajudantes visuais (geram SVG/HTML decorativo) ---------- */

// Fios de espaguete que descem do fim da secção EspaCat
function espaguete() {
    mt_srand(42);
    $sombra = $fios = '';
    for ($k = 0; $k < 30; $k++) {
        $x = 15 + $k * 47 + mt_rand(-12, 12);
        $len = mt_rand(70, 175);
        $a = mt_rand(10, 26) * (mt_rand(0, 1) ? 1 : -1);
        $d = "M$x 12 C" . ($x + $a) . " " . ($len * .33) . " " . ($x - $a) . " " . ($len * .66) . " " . ($x + $a / 2) . " $len";
        $atraso = mt_rand(0, 40) / 10;
        $sombra .= "<path class=\"fio-sombra\" style=\"animation-delay:-{$atraso}s\" d=\"$d\"/>";
        $fios   .= "<path class=\"fio\" style=\"animation-delay:-{$atraso}s\" d=\"$d\"/>";
    }
    // faixa de molho no topo, com bordas irregulares
    mt_srand(5);
    $molho = 'M0 0 L1400 0 L1400 16';
    for ($x = 1400; $x > 0; $x -= 70) {
        $molho .= ' Q' . ($x - 35) . ' ' . (16 + mt_rand(14, 44)) . ' ' . ($x - 70) . ' 16';
    }
    $molho .= ' Z';
    return $sombra . $fios . "<path class=\"molho\" d=\"$molho\"/>";
}

// Gotas de ouro (esquerda) e sangue (direita) para a transição do Souls Pong
function gotas() {
    mt_srand(11);
    $o = '<rect x="0" y="0" width="700" height="22" fill="#cf9f2e"/><rect x="700" y="0" width="700" height="22" fill="#8e0d18"/>';
    for ($x = 6; $x < 1400; $x += mt_rand(34, 58)) {
        $w = mt_rand(12, 26);
        $l = mt_rand(40, 130);
        $cor = ($x < 700) ? '#cf9f2e' : '#8e0d18';
        $r = $w / 2;
        $o .= "<path class=\"gota\" style=\"animation-delay:-" . mt_rand(0, 40) / 10 . "s\" fill=\"$cor\" d=\"M$x 0 V" . ($l - $r) . " A$r $r 0 0 0 " . ($x + $w) . " " . ($l - $r) . " V0 Z\"/>";
    }
    return $o;
}

// Asa de anjo: três fiadas de penas (primárias, secundárias, coberturas)
function asa() {
    $fiadas = [
        ['n' => 10, 'len' => 330, 'w' => 34, 'ini' => -84, 'passo' => 9.5, 'op' => .06],
        ['n' => 9,  'len' => 235, 'w' => 28, 'ini' => -78, 'passo' => 9.5, 'op' => .09],
        ['n' => 8,  'len' => 140, 'w' => 22, 'ini' => -72, 'passo' => 9.5, 'op' => .13],
    ];
    $o = '';
    foreach ($fiadas as $f) {
        for ($k = 0; $k < $f['n']; $k++) {
            $rot = $f['ini'] + $k * $f['passo'];
            $L = $f['len'] - $k * 6;
            $w = $f['w'];
            $d = "M0 0 C$w " . (-$L * .25) . " $w " . (-$L * .8) . " 0 -$L C-$w " . (-$L * .8) . " -$w " . (-$L * .25) . " 0 0Z";
            $o .= "<g transform=\"rotate($rot)\"><path fill=\"rgba(255,255,255,{$f['op']})\" d=\"$d\"/><path fill=\"none\" d=\"M0 -6 V" . (-$L * .92) . "\"/></g>";
        }
    }
    return $o;
}

// Costelas (lado da carne)
function costelas() {
    $o = '<path d="M0 -10 V250" stroke-width="9"/>';
    for ($k = 0; $k < 6; $k++) {
        $y = 10 + $k * 36;
        $w = 120 - abs($k - 2) * 12;
        $o .= "<path d=\"M0 $y C" . ($w * .5) . " " . ($y - 24) . " $w " . ($y - 6) . " " . ($w * 1.05) . " " . ($y + 40) . "\"/>";
        $o .= "<path d=\"M0 $y C" . (-$w * .5) . " " . ($y - 24) . " " . (-$w) . " " . ($y - 6) . " " . (-$w * 1.05) . " " . ($y + 40) . "\"/>";
    }
    return $o;
}

// Detalhes de comida / cozinha para o EspaCat
function chapeu($estilo) {
    return "<svg class=\"deco\" style=\"$estilo\" viewBox=\"0 0 100 100\"><g fill=\"#fff8e8\" stroke=\"#2b1408\" stroke-width=\"4\" stroke-linejoin=\"round\"><circle cx=\"28\" cy=\"40\" r=\"19\"/><circle cx=\"72\" cy=\"40\" r=\"19\"/><circle cx=\"50\" cy=\"28\" r=\"22\"/><path d=\"M26 52 H74 V84 Q50 92 26 84Z\"/></g><path d=\"M26 70 H74\" stroke=\"#d62828\" stroke-width=\"5\"/></svg>";
}
function tomate($estilo) {
    return "<svg class=\"deco\" style=\"$estilo\" viewBox=\"0 0 100 100\"><circle cx=\"50\" cy=\"56\" r=\"38\" fill=\"#e63946\" stroke=\"#2b1408\" stroke-width=\"4\"/><path d=\"M30 30 Q40 40 50 30 Q60 40 70 30 Q62 22 50 26 Q38 22 30 30Z\" fill=\"#3f8f3a\" stroke=\"#2b1408\" stroke-width=\"3\"/><ellipse cx=\"34\" cy=\"52\" rx=\"6\" ry=\"10\" fill=\"#fff\" opacity=\".35\"/></svg>";
}
function folha($estilo) {
    return "<svg class=\"deco\" style=\"$estilo\" viewBox=\"0 0 100 100\"><path d=\"M10 90 C0 40 40 5 92 10 C95 60 60 95 10 90Z\" fill=\"#3f8f3a\" stroke=\"#2b1408\" stroke-width=\"4\"/><path d=\"M14 86 C40 60 60 40 86 16\" stroke=\"#bfe3a8\" stroke-width=\"3\" fill=\"none\"/></svg>";
}
// Toldo listrado da barraquinha
function toldo() {
    $o = '';
    for ($x = 0; $x < 1400; $x += 70) {
        $cor = (($x / 70) % 2) ? '#fff3d6' : '#d62828';
        $o .= "<path fill=\"$cor\" d=\"M$x 0 H" . ($x + 70) . " V38 A35 28 0 0 1 $x 38Z\"/>";
    }
    return $o . '<rect width="1400" height="7" fill="#2b1408" opacity=".25"/>';
}
// Lanternas (chōchin) do Yomi's Hunger
function lanterna($estilo, $delay = 0) {
    return "<div class=\"lanterna\" style=\"$estilo;animation-delay:-{$delay}s\"><i></i><b>食</b></div>";
}

// Pétalas de sakura
function petalas($n = 20) {
    mt_srand(9);
    $o = '';
    for ($k = 0; $k < $n; $k++) {
        $l = mt_rand(0, 100); $s = mt_rand(10, 22);
        $d = mt_rand(9, 18);  $a = mt_rand(0, 150) / 10;
        $o .= "<i class=\"petala\" style=\"left:{$l}%;width:{$s}px;height:" . round($s * .8) . "px;animation-duration:{$d}s;animation-delay:-{$a}s\"></i>";
    }
    return $o;
}

// Penas a cair (lado dourado)
function penas($n = 11) {
    mt_srand(3);
    $o = '';
    for ($k = 0; $k < $n; $k++) {
        $l = mt_rand(2, 46); $d = mt_rand(10, 20); $a = mt_rand(0, 180) / 10; $h = mt_rand(46, 84);
        $o .= "<i class=\"pena\" style=\"left:{$l}%;height:{$h}px;animation-duration:{$d}s;animation-delay:-{$a}s\"></i>";
    }
    return $o;
}

function pata($estilo) {
    return "<svg class=\"pata\" style=\"$estilo\" viewBox=\"0 0 64 64\"><ellipse cx=\"32\" cy=\"43\" rx=\"15\" ry=\"12\"/><ellipse cx=\"13\" cy=\"27\" rx=\"6\" ry=\"8\"/><ellipse cx=\"25\" cy=\"16\" rx=\"6\" ry=\"8.5\"/><ellipse cx=\"39\" cy=\"16\" rx=\"6\" ry=\"8.5\"/><ellipse cx=\"51\" cy=\"27\" rx=\"6\" ry=\"8\"/></svg>";
}

/* ---------- Temas por jogo ---------- */
$aliases = [
    'espacat'     => 'espacat',
    'soulpong'    => 'soulpong',
    'soulspong'   => 'soulpong',
    'yomishunger' => 'yomishunger',
    'yomihunger'  => 'yomishunger',
];
$divisores = [
    'espacat'     => '🐾 🐾 🐾',
    'soulpong'    => '✦ ♥ ✦',
    'yomishunger' => '❀ ❀ ❀',
    'padrao'      => '◆',
];
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dark Bite</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Chewy&family=Cinzel:wght@400;700&family=Fredoka:wght@400;600&family=Shippori+Mincho:wght@500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="games.css">
    <link rel="stylesheet" href="navegacao.css">
</head>
<body>
    <nav class="menu">
    <a href="../Merchandising/Merchandising.php">Merchandising</a>
    <a href="Games.php" class="ativo">Games</a>
    </nav>
    <section class="hero">
        <h1>Dark Bite</h1>
        <p>Três mundos. Três histórias.</p>
        <a href="#jogos" class="seta">▼</a>
    </section>

    <main id="jogos">
        <?php
        $resultado = $conn->query("SELECT * FROM games ORDER BY id");
        $i = 0;
        while ($jogo = $resultado->fetch_assoc()):
            $lado = ($i % 2 == 0) ? 'esquerda' : 'direita';
            $i++;

            // descobre o tema pelo nome da imagem ou pelo nome do jogo
            $chaveImg  = strtolower(preg_replace('/[^a-z]/i', '', pathinfo($jogo['imagem'], PATHINFO_FILENAME)));
            $chaveNome = strtolower(preg_replace('/[^a-z]/i', '', $jogo['nome']));
            $tema = $aliases[$chaveImg] ?? ($aliases[$chaveNome] ?? 'padrao');
        ?>
        <section class="jogo tema-<?= $tema ?>">

            <!-- ===== Cenário de fundo ===== -->
            <div class="fundo">
            <?php if ($tema == 'espacat'): ?>
                <div class="toalha"></div>
                <svg class="toldo" viewBox="0 0 1400 70" preserveAspectRatio="none"><?= toldo() ?></svg>
                <?= chapeu('left:1.5%;bottom:5%;width:96px;transform:rotate(-12deg)') ?>
                <?= chapeu('right:30%;top:15%;width:64px;transform:rotate(14deg)') ?>
                <?= tomate('left:44%;bottom:6%;width:66px') ?>
                <?= tomate('right:2%;top:24%;width:54px;transform:rotate(20deg)') ?>
                <?= folha('left:38%;bottom:12%;width:44px;transform:rotate(-30deg)') ?>
                <?= folha('right:8%;bottom:20%;width:50px;transform:rotate(50deg)') ?>
                <?= pata('left:4%;top:18%;transform:rotate(-20deg);width:70px') ?>
                <?= pata('left:14%;top:78%;transform:rotate(25deg);width:54px') ?>
                <?= pata('left:47%;top:6%;transform:rotate(10deg);width:46px') ?>
                <?= pata('right:6%;top:14%;transform:rotate(-35deg);width:64px') ?>
                <?= pata('right:12%;top:70%;transform:rotate(18deg);width:80px') ?>
                <?= pata('left:42%;top:82%;transform:rotate(-8deg);width:40px') ?>
                <svg class="novelo n1" viewBox="0 0 100 100"><circle cx="50" cy="50" r="44" fill="#e63946"/><g fill="none" stroke="#ffd6d9" stroke-width="3" opacity=".85"><path d="M10 40 Q50 8 90 40"/><path d="M6 56 Q50 24 94 56"/><path d="M12 72 Q50 42 88 72"/><path d="M26 86 Q56 58 86 80"/><path d="M30 14 Q60 40 40 94"/></g><path d="M92 70 C 130 90 110 110 150 100" fill="none" stroke="#e63946" stroke-width="3"/></svg>
                <svg class="novelo n2" viewBox="0 0 100 100"><circle cx="50" cy="50" r="44" fill="#f4a261"/><g fill="none" stroke="#fff1d6" stroke-width="3" opacity=".85"><path d="M10 40 Q50 8 90 40"/><path d="M6 56 Q50 24 94 56"/><path d="M12 72 Q50 42 88 72"/><path d="M30 14 Q60 40 40 94"/></g></svg>
                <i class="vapor" style="left:56%;top:18%"></i>
                <i class="vapor" style="left:62%;top:26%;animation-delay:-1.6s"></i>
                <i class="vapor" style="left:69%;top:20%;animation-delay:-3.1s"></i>

            <?php elseif ($tema == 'soulpong'): ?>
                <div class="carne">
                    <svg class="veias" viewBox="0 0 700 700" preserveAspectRatio="none">
                        <g class="veia-escura">
                            <path d="M700 40 C560 90 540 200 430 230 S300 330 220 450"/>
                            <path d="M430 230 C470 300 440 380 480 470"/>
                            <path d="M700 380 C600 360 560 450 470 500 S380 620 300 700"/>
                            <path d="M470 500 C540 560 600 540 700 600"/>
                            <path d="M600 0 C580 80 640 150 590 260"/>
                            <path d="M700 700 C640 620 600 640 540 560"/>
                            <path d="M330 300 C 290 260 300 200 250 170"/>
                        </g>
                        <g class="veia-luz">
                            <path d="M700 40 C560 90 540 200 430 230 S300 330 220 450"/>
                            <path d="M700 380 C600 360 560 450 470 500 S380 620 300 700"/>
                            <path d="M600 0 C580 80 640 150 590 260"/>
                        </g>
                    </svg>
                    <svg class="costelas" viewBox="-140 -20 280 290"><g fill="none" stroke="#f0dcc0" stroke-linecap="round"><?= costelas() ?></g></svg>
                    <svg class="coracao" viewBox="0 0 100 100"><path d="M50 90 C10 62 6 36 22 24 C36 14 48 24 50 34 C52 24 64 14 78 24 C94 36 90 62 50 90Z" fill="#a5101c" stroke="#3a0307" stroke-width="3"/><path d="M50 34 C46 20 54 10 60 6 M34 32 C30 40 36 50 44 54 M62 36 C70 40 72 50 64 58" fill="none" stroke="#ff6b75" stroke-width="3" stroke-linecap="round"/></svg>
                </div>
                <!-- quadra de pong: rede ao centro, raquetes e bola -->
                <div class="rede"></div>
                <i class="raquete ouro-r"></i>
                <i class="raquete sangue-r"></i>
                <i class="bola"></i>
                <div class="costura">
                    <div class="ouro">
                        <svg class="halo" viewBox="0 0 300 120"><g fill="none" stroke="#fff6c4" stroke-linecap="round"><ellipse cx="150" cy="60" rx="120" ry="34" stroke-width="5"/><ellipse cx="150" cy="60" rx="95" ry="26" stroke-width="2" opacity=".7"/><ellipse cx="150" cy="60" rx="70" ry="18" stroke-width="1.5" opacity=".5"/></g></svg>
                        <svg class="asa" viewBox="-345 -345 420 370"><g><?= asa() ?></g></svg>
                        <?= penas() ?>
                    </div>
                </div>

            <?php elseif ($tema == 'yomishunger'): ?>
                <div class="lua"></div>
                <span class="kanji">黄泉</span>
                <i class="lamina"></i>
                <div class="bambu b1"></div><div class="bambu b2"></div><div class="bambu b3"></div>
                <?= lanterna('left:52%;top:10px', 0) ?>
                <?= lanterna('left:59%;top:10px', 2.4) ?>
                <?= lanterna('right:9%;top:10px', 1.1) ?>
                <svg class="galho" viewBox="0 0 430 300">
                    <defs>
                        <g id="flor-y">
                            <ellipse cx="0" cy="-9" rx="6" ry="9" fill="#ffc2d4"/>
                            <ellipse cx="0" cy="-9" rx="6" ry="9" fill="#ffb0c8" transform="rotate(72)"/>
                            <ellipse cx="0" cy="-9" rx="6" ry="9" fill="#ffc2d4" transform="rotate(144)"/>
                            <ellipse cx="0" cy="-9" rx="6" ry="9" fill="#ffb0c8" transform="rotate(216)"/>
                            <ellipse cx="0" cy="-9" rx="6" ry="9" fill="#ffc2d4" transform="rotate(288)"/>
                            <circle r="3" fill="#ffd166"/>
                        </g>
                    </defs>
                    <g fill="none" stroke="#1d0c14" stroke-linecap="round">
                        <path d="M-10 20 C90 40 150 90 230 80 S340 150 415 140" stroke-width="9"/>
                        <path d="M120 66 C130 130 170 150 200 195" stroke-width="5"/>
                        <path d="M230 80 C250 30 300 20 355 42" stroke-width="5"/>
                        <path d="M300 120 C320 170 300 210 330 250" stroke-width="4"/>
                    </g>
                    <use href="#flor-y" x="40" y="32" transform="translate(0 0)"/>
                    <use href="#flor-y" x="95" y="62" transform="translate(95 62) scale(1.3) translate(-95 -62)"/>
                    <use href="#flor-y" x="150" y="86"/>
                    <use href="#flor-y" x="200" y="190" transform="translate(200 190) scale(1.2) translate(-200 -190)"/>
                    <use href="#flor-y" x="235" y="72" transform="translate(235 72) scale(1.4) translate(-235 -72)"/>
                    <use href="#flor-y" x="285" y="34"/>
                    <use href="#flor-y" x="352" y="44" transform="translate(352 44) scale(1.2) translate(-352 -44)"/>
                    <use href="#flor-y" x="330" y="250"/>
                    <use href="#flor-y" x="388" y="136" transform="translate(388 136) scale(1.3) translate(-388 -136)"/>
                    <use href="#flor-y" x="300" y="122"/>
                </svg>
                <svg class="montanhas" viewBox="0 0 1400 260" preserveAspectRatio="none">
                    <defs>
                        <linearGradient id="nevoa-y" x1="0" y1="0" x2="0" y2="1">
                            <stop offset="0" stop-color="#ffc8dc" stop-opacity="0"/>
                            <stop offset=".5" stop-color="#ffc8dc" stop-opacity=".16"/>
                            <stop offset="1" stop-color="#ffc8dc" stop-opacity="0"/>
                        </linearGradient>
                    </defs>
                    <path fill="#1b1033" d="M0 260 L0 150 L120 90 L220 140 L340 60 L470 150 L600 100 L720 170 L860 70 L980 150 L1120 100 L1250 160 L1400 110 L1400 260Z"/>
                    <rect y="120" width="1400" height="46" fill="url(#nevoa-y)"/>
                    <path fill="#120a26" d="M0 260 L0 190 L160 140 L300 200 L460 130 L620 210 L780 150 L940 215 L1100 140 L1260 205 L1400 160 L1400 260Z"/>
                    <rect y="170" width="1400" height="40" fill="url(#nevoa-y)"/>
                </svg>
                <svg class="torii" viewBox="0 0 200 170">
                    <path fill="#b3121c" d="M0 20 Q100 -4 200 20 L190 38 Q100 20 10 38Z"/>
                    <rect x="18" y="38" width="164" height="9" fill="#8f0e17"/>
                    <rect x="44" y="47" width="14" height="123" fill="#b3121c"/>
                    <rect x="142" y="47" width="14" height="123" fill="#b3121c"/>
                    <rect x="26" y="72" width="148" height="10" fill="#b3121c"/>
                </svg>
                <svg class="montanhas frente" viewBox="0 0 1400 260" preserveAspectRatio="none"><path fill="#07040f" d="M0 260 L0 228 Q350 190 700 232 T1400 214 L1400 260Z"/></svg>
                <!-- samurai de kasa, de costas para a lua, mão na katana -->
                <svg class="samurai" viewBox="0 0 160 260">
                    <g fill="#07040f">
                        <path d="M80 6 L128 46 Q80 54 32 46Z"/>
                        <rect x="72" y="46" width="16" height="12"/>
                        <circle cx="80" cy="60" r="12"/>
                        <path d="M48 70 Q80 58 112 70 L124 150 L36 150Z"/>
                        <path d="M30 76 Q38 70 52 74 L50 100 L28 98Z"/>
                        <path d="M130 76 Q122 70 108 74 L110 100 L132 98Z"/>
                        <path d="M36 150 L124 150 L142 250 L18 250Z"/>
                        <path d="M16 142 L148 112 L150 118 L18 150Z"/>
                        <rect x="108" y="108" width="10" height="26" rx="3"/>
                    </g>
                    <path d="M148 112 L156 108" stroke="#d9d9e8" stroke-width="2.5" stroke-linecap="round"/>
                    <path d="M44 100 L116 100" stroke="#b3121c" stroke-width="5"/>
                </svg>
                <?= petalas() ?>
            <?php endif; ?>
            </div>

            <!-- ===== Conteúdo ===== -->
            <div class="conteudo <?= $lado ?>">
                <a class="moldura" href="../Merchandising/Merchandising.php#produto-<?= (int)$jogo['id'] ?>">
                    <img src="img/<?= htmlspecialchars($jogo['imagem']) ?>"
                        alt="<?= htmlspecialchars($jogo['nome']) ?>"
                        onerror="this.style.display='none'">
                    <span class="reserva"><?= htmlspecialchars($jogo['nome']) ?></span>
                    <span class="ver">Ver produto ▸</span>
                </a>
                <div class="texto">
                    <span class="genero"><?= htmlspecialchars($jogo['genero']) ?> · <?= htmlspecialchars($jogo['plataforma']) ?></span>
                    <h2><?= htmlspecialchars($jogo['nome']) ?></h2>
                    <div class="divisor"><?= $divisores[$tema] ?></div>
                    <p><?= htmlspecialchars($jogo['descricao']) ?></p>
                </div>
            </div>

            <!-- ===== Transição para o próximo jogo ===== -->
            <?php if ($tema == 'espacat'): ?>
                <svg class="transicao massa" viewBox="0 0 1400 200" preserveAspectRatio="none"><?= espaguete() ?></svg>
            <?php elseif ($tema == 'soulpong'): ?>
                <svg class="transicao gotejar" viewBox="0 0 1400 150" preserveAspectRatio="none"><?= gotas() ?></svg>
            <?php elseif ($tema == 'yomishunger'): ?>
                <div class="transicao nevoa"></div>
            <?php endif; ?>

        </section>
        <?php endwhile; ?>
    </main>

    <footer>◆ Projeto escolar ◆</footer>

</body>
</html>