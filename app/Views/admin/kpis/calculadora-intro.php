<?php
/**
 * View: Tela cheia animada de entrada da Calculadora KSS-360
 * Rota: /simular  ->  botão leva para /admin/calculadora (ou /login)
 */
$destino = $destino ?? '/admin/calculadora';
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calculadora KSS-360</title>
    <link rel="icon" type="image/png" href="/favicon.png">
    <style>
        *{box-sizing:border-box;margin:0;padding:0}
        html,body{height:100%}
        body{
            font-family:system-ui,-apple-system,"Segoe UI",Roboto,Arial,sans-serif;
            color:#fff;overflow-x:hidden;
            background:radial-gradient(circle at 18% 18%,#3a5a14 0%,transparent 45%),
                       radial-gradient(circle at 85% 85%,#2b4a10 0%,transparent 50%),
                       linear-gradient(135deg,#10140c 0%,#17210d 55%,#0b0f08 100%);
        }
        .tela{position:relative;min-height:100vh;min-height:100dvh;display:flex;flex-direction:column;align-items:center;justify-content:center;padding:20px 16px;text-align:center}

        /* fundo: símbolos flutuando */
        .bg{position:absolute;inset:0;pointer-events:none;overflow:hidden}
        .bg span{position:absolute;bottom:-60px;font-weight:800;color:rgba(161,197,42,.12);animation:subir linear infinite}
        @keyframes subir{from{transform:translateY(0) rotate(0)}to{transform:translateY(-120vh) rotate(200deg)}}

        .logo{background:#fff;border-radius:14px;padding:8px 14px;box-shadow:0 10px 24px rgba(0,0,0,.3);margin-bottom:14px;opacity:0;transform:translateY(-20px);animation:entrar .7s ease .1s forwards}
        .logo img{display:block;height:40px;width:auto}

        .kessi{height:170px;width:auto;margin-bottom:10px;opacity:0;transform:translateY(30px) scale(.8);animation:pop .8s cubic-bezier(.3,1.5,.5,1) .35s forwards}
        .kessi-wrap{animation:balanco 3s ease-in-out 1.3s infinite;transform-origin:bottom center}
        @keyframes balanco{0%,100%{transform:translateY(0) rotate(0)}25%{transform:translateY(-6px) rotate(-3deg)}50%{transform:translateY(0) rotate(0)}75%{transform:translateY(-4px) rotate(2deg)}}

        .titulo{font-size:clamp(26px,4.5vw,42px);font-weight:800;line-height:1.12;letter-spacing:-.5px;max-width:22ch;min-height:2.3em;text-shadow:0 4px 18px rgba(0,0,0,.35)}
        .titulo b{color:#a1c52a}
        .caret{display:inline-block;width:4px;height:.9em;margin-left:6px;vertical-align:-.08em;background:#a1c52a;border-radius:2px;animation:piscar .8s steps(1) infinite}
        .tela.digitado .caret{display:none}
        @keyframes piscar{50%{opacity:0}}

        .btn{margin-top:22px;display:inline-flex;align-items:center;gap:10px;padding:14px 40px;border-radius:999px;background:#a1c52a;color:#17210d;font-size:clamp(18px,2.2vw,22px);font-weight:800;text-decoration:none;box-shadow:0 14px 36px rgba(0,0,0,.35);transition:background .2s;animation:pulso 2s ease-out 1s infinite}
        .btn .seta{display:inline-block;transition:transform .2s}
        .btn:hover{background:#b4d63c}
        .btn:hover .seta{transform:translateX(5px)}
        .btn:focus-visible{outline:4px solid #e3f1b4;outline-offset:4px}
        @keyframes pulso{0%{box-shadow:0 14px 36px rgba(0,0,0,.35),0 0 0 0 rgba(161,197,42,.6)}70%,100%{box-shadow:0 14px 36px rgba(0,0,0,.35),0 0 0 22px rgba(161,197,42,0)}}

        @keyframes entrar{to{opacity:1;transform:none}}
        @keyframes pop{to{opacity:1;transform:none}}

        @media (max-width:520px){
            .kessi{height:130px}
            .logo img{height:34px}
            .btn{width:100%;justify-content:center;padding:14px 24px}
        }
        @media (max-height:600px){
            .logo{margin-bottom:8px}
            .logo img{height:30px}
            .kessi{height:100px;margin-bottom:6px}
            .titulo{font-size:clamp(22px,4vw,32px)}
            .btn{margin-top:14px;padding:11px 32px;font-size:18px}
        }
        @media (prefers-reduced-motion:reduce){
            *,*::before,*::after{animation:none!important;transition:none!important}
            .logo,.kessi{opacity:1!important;transform:none!important}
            .bg{display:none}
        }
    </style>
</head>
<body>
<main class="tela" id="tela">
    <div class="bg" id="bg" aria-hidden="true"></div>

    <div class="logo"><img src="/assets/img/logo-kss.jpg?v=20261111" alt="KSS"></div>

    <div class="kessi-wrap"><img class="kessi" src="/assets/img/kessi.png?v=20261111" alt="Kessi, mascote da KSS"></div>

    <h1 class="titulo" aria-label="Está pronto para simular quanto sua imobiliária pode ganhar de retorno?">
        <span id="typed" aria-hidden="true">Está pronto para simular quanto sua imobiliária pode ganhar de retorno?</span><span class="caret" aria-hidden="true"></span>
    </h1>

    <a class="btn" href="<?= htmlspecialchars($destino, ENT_QUOTES, 'UTF-8') ?>">
        Simular agora <span class="seta">→</span>
    </a>
</main>

<script>
(function () {
    var tela = document.getElementById('tela');
    var alvo = document.getElementById('typed');
    var reduz = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    if (reduz) { tela.classList.add('digitado'); return; }

    var simbolos = ['R$', '%', '+', 'R$', '↑', '%'];
    var bg = document.getElementById('bg');
    for (var k = 0; k < 16; k++) {
        var s = document.createElement('span');
        s.textContent = simbolos[k % simbolos.length];
        s.style.left = (Math.random() * 100) + '%';
        s.style.fontSize = (22 + Math.random() * 40) + 'px';
        s.style.animationDuration = (14 + Math.random() * 14) + 's';
        s.style.animationDelay = (-Math.random() * 20) + 's';
        bg.appendChild(s);
    }

    var frase = alvo.textContent;
    alvo.textContent = '';
    setTimeout(function () {
        var n = 0;
        var tick = setInterval(function () {
            alvo.textContent = frase.slice(0, ++n);
            if (n >= frase.length) {
                clearInterval(tick);
                tela.classList.add('digitado');
            }
        }, 55);
    }, 1100);
})();
</script>
</body>
</html>
