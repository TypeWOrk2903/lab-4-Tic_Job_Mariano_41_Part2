<!DOCTYPE html>
<html lang="pt">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= $pageTitle; ?></title>
<link rel="shortcut icon" href="<?=url_asset("img/favicon.ico"); ?>" type="image/x-icon">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@500;600;700;800&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<style>
/* ══════════════════ TOKENS — PALETA CARPOOL ══════════════════ */
:root{
  --bg:#f0f2f5;
  --surface:#ffffff;
  --blue:#1e3a8a;
  --blue-light:#3b82f6;
  --accent:#ffaa44;
  --accent-600:#e8942f;
  --accent-soft:#fff4e0;
  --ink:#0b0f19;
  --muted:#6b7280;
  --line:rgba(30,58,138,.12);
  --radius:16px; --radius-sm:12px;
  --shadow-sm:0 2px 10px rgba(16,24,40,.06);
  --shadow-md:0 14px 40px -16px rgba(30,58,138,.22);
  --head:'Poppins',sans-serif; --body:'Inter',sans-serif;
  --ease:.35s cubic-bezier(.4,0,.2,1);
}
.dark{
  --bg:#0b0f19;
  --surface:#111827;
  --blue:#3b82f6;
  --blue-light:#60a5fa;
  --accent:#ff8a3d;
  --accent-600:#ffaa44;
  --accent-soft:#2a1a07;
  --ink:#f1f5f9;
  --muted:#94a3b8;
  --line:rgba(59,130,246,.15);
  --shadow-sm:0 2px 10px rgba(0,0,0,.4);
  --shadow-md:0 14px 40px -16px rgba(0,0,0,.6);
}

/* ══════════════════ BASE ══════════════════ */
*,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
html{scroll-behavior:smooth}
body{font-family:var(--body);background:var(--bg);color:var(--ink);line-height:1.65;
  overflow-x:hidden;-webkit-font-smoothing:antialiased;transition:background var(--ease),color var(--ease)}
a{color:inherit;text-decoration:none}
img{display:block;max-width:100%}
button{font-family:var(--body);cursor:pointer;border:none;background:none;color:inherit}
::selection{background:var(--accent);color:#111}
::-webkit-scrollbar{width:9px}::-webkit-scrollbar-track{background:var(--bg)}
::-webkit-scrollbar-thumb{background:var(--line);border-radius:99px}::-webkit-scrollbar-thumb:hover{background:var(--accent)}
.container{width:min(1200px,92%);margin-inline:auto}
.section{padding:clamp(3.5rem,8vw,6rem) 0}
.eyebrow{font-family:var(--head);font-weight:700;color:var(--accent);
  text-transform:uppercase;letter-spacing:.12em;font-size:.8rem;margin-bottom:.6rem}
.section-title{font-family:var(--head);font-weight:800;letter-spacing:-.5px;
  font-size:clamp(1.7rem,4vw,2.6rem);line-height:1.15;color:var(--blue);margin-bottom:.6rem}
.dark .section-title{color:var(--blue-light)}
.section-sub{color:var(--muted);font-size:1.02rem;max-width:560px}
.center{text-align:center}.center .section-sub{margin-inline:auto}

/* ══════════════════ BOTÕES ══════════════════ */
.btn{display:inline-flex;align-items:center;gap:.55rem;font-family:var(--head);
  font-weight:600;font-size:.92rem;padding:.85rem 1.7rem;border-radius:99px;transition:all var(--ease)}
.btn-blue{background:var(--blue);color:#fff}
.dark .btn-blue{background:var(--blue-light);color:#0b0f19}
.btn-blue:hover{transform:translateY(-2px);box-shadow:var(--shadow-md)}
.btn-outline{border:1.5px solid var(--line);color:var(--ink)}
.btn-outline:hover{border-color:var(--blue);color:var(--blue)}
.btn-accent{background:var(--accent);color:#111}
.btn-accent:hover{background:var(--accent-600);transform:translateY(-2px)}

/* ══════════════════ NAVBAR ══════════════════ */
.nav{position:sticky;top:0;z-index:100;background:color-mix(in srgb,var(--bg),transparent 12%);
  backdrop-filter:blur(14px) saturate(160%);border-bottom:1px solid var(--line);transition:background var(--ease),border-color var(--ease)}
.nav-inner{display:flex;align-items:center;justify-content:space-between;height:74px}
.brand{display:flex;align-items:center;gap:.6rem;font-family:var(--head);font-weight:800;font-size:1.4rem;letter-spacing:-.5px;color:var(--blue)}
.dark .brand{color:var(--blue-light)}
.brand .mark{width:34px;height:34px;border-radius:10px;background:var(--accent);
  display:grid;place-items:center;color:#111;font-size:1rem;box-shadow:var(--shadow-sm)}
.nav-links{display:flex;gap:2.2rem;list-style:none}
.nav-links a{font-size:.92rem;font-weight:500;color:var(--muted);position:relative;transition:color var(--ease)}
.nav-links a::after{content:"";position:absolute;left:0;bottom:-6px;width:0;height:2px;background:var(--accent);border-radius:2px;transition:width var(--ease)}
.nav-links a:hover{color:var(--ink)}.nav-links a:hover::after{width:100%}
.nav-actions{display:flex;align-items:center;gap:1rem}
.theme-toggle{width:40px;height:40px;border-radius:12px;border:1px solid var(--line);display:grid;place-items:center;color:var(--muted);transition:all var(--ease)}
.theme-toggle:hover{color:var(--accent);border-color:var(--accent)}
.burger{display:none}

/* ══════════════════ HERO ══════════════════ */
.hero{position:relative;overflow:hidden;padding:clamp(2.5rem,6vw,4.5rem) 0 clamp(3rem,7vw,5rem)}
.hero-grid{display:grid;grid-template-columns:1.05fr 1fr;align-items:center;gap:2rem;position:relative;z-index:2}
.hero h1{font-family:var(--head);font-weight:800;letter-spacing:-1.5px;line-height:1.05;
  font-size:clamp(2.4rem,5.5vw,3.9rem);margin-bottom:1.1rem;color:var(--blue)}
.dark .hero h1{color:var(--blue-light)}
.hero h1 .hl{color:var(--accent)}
.hero p{color:var(--muted);font-size:1.08rem;max-width:440px;margin-bottom:1.8rem}
.hero-cta{display:flex;gap:.9rem;flex-wrap:wrap}
.hero-media{position:relative}
.hero-car{width:100%;border-radius:var(--radius);box-shadow:var(--shadow-md);transform:translateY(8px)}
.dotmap{position:absolute;inset:-10% -8% 0 18%;z-index:-1;opacity:.9;pointer-events:none}
.dotmap svg{width:100%;height:100%}

/* ══════════════════ RECALL (6 itens + carro) ══════════════════ */
.recall-stage{display:grid;grid-template-columns:1fr auto 1fr;align-items:center;gap:1.5rem;margin-top:3rem}
.recall-col{display:flex;flex-direction:column;gap:1.6rem}
.recall-col.left{align-items:flex-end;text-align:right}
.recall-item{display:flex;align-items:center;gap:.9rem;max-width:280px}
.recall-col.left .recall-item{flex-direction:row-reverse}
.recall-ico{flex:0 0 auto;width:52px;height:52px;border-radius:50%;background:var(--accent-soft);
  color:var(--accent-600);display:grid;place-items:center;font-size:1.15rem;border:1px solid var(--line);transition:all var(--ease)}
.recall-item:hover .recall-ico{background:var(--accent);color:#111;transform:scale(1.06)}
.recall-item h4{font-family:var(--head);font-weight:600;font-size:1rem;margin-bottom:.1rem;color:var(--blue)}
.dark .recall-item h4{color:var(--blue-light)}
.recall-item span{font-size:.85rem;color:var(--muted)}
.recall-car{position:relative;width:clamp(220px,28vw,340px);aspect-ratio:1;display:grid;place-items:center}
.recall-car::before{content:"";position:absolute;inset:0;border-radius:50%;
  background:radial-gradient(circle,var(--accent-soft) 0%,transparent 70%)}
.recall-car img{position:relative;width:100%;transform:rotate(-8deg);filter:drop-shadow(0 24px 30px rgba(0,0,0,.18))}

/* ══════════════════ COMPANION ══════════════════ */
.companion{background:var(--surface);border-block:1px solid var(--line)}
.comp-grid{display:grid;grid-template-columns:1fr 1fr;gap:clamp(2rem,5vw,4rem);align-items:center}
.comp-media{position:relative;border-radius:var(--radius);overflow:hidden;box-shadow:var(--shadow-md)}
.comp-media img{width:100%;height:100%;object-fit:cover;aspect-ratio:4/3}
.comp-media .badge{position:absolute;left:1.2rem;bottom:1.2rem;background:var(--surface);
  padding:.7rem 1.1rem;border-radius:12px;box-shadow:var(--shadow-sm);font-family:var(--head);font-weight:700;font-size:.85rem;display:flex;gap:.5rem;align-items:center;color:var(--blue)}
.dark .comp-media .badge{color:var(--blue-light)}
.comp-media .badge i{color:var(--accent)}
.comp-copy p{color:var(--muted);margin-bottom:1rem}
.comp-list{list-style:none;display:grid;gap:.7rem;margin:1.4rem 0 1.8rem}
.comp-list li{display:flex;gap:.7rem;align-items:flex-start;font-size:.95rem}
.comp-list i{color:var(--accent);margin-top:.2rem}

/* ══════════════════ APPS / QR ══════════════════ */
.apps-grid{display:grid;grid-template-columns:1fr 1fr;gap:1.5rem;margin-top:2.5rem}
.app-card{display:flex;gap:1.5rem;align-items:center;background:var(--surface);
  border:1px solid var(--line);border-radius:var(--radius);padding:1.6rem}
.qr{flex:0 0 auto;width:118px;height:118px;background:#fff;border:1px solid var(--line);border-radius:14px;padding:8px}
.qr img{width:100%;height:100%}
.app-info h3{font-family:var(--head);font-weight:700;font-size:1.15rem;margin-bottom:.4rem;color:var(--blue)}
.dark .app-info h3{color:var(--blue-light)}
.app-info p{color:var(--muted);font-size:.9rem;margin-bottom:1rem}
.store-badges{display:flex;gap:.6rem;flex-wrap:wrap}
.store{display:inline-flex;align-items:center;gap:.5rem;background:var(--blue);color:#fff;
  padding:.55rem 1rem;border-radius:10px;font-size:.8rem;font-weight:600;transition:transform var(--ease)}
.dark .store{background:var(--blue-light);color:#0b0f19}
.store:hover{transform:translateY(-2px)}
.store svg{width:18px;height:18px;fill:currentColor}

/* ══════════════════ BLOG ══════════════════ */
.blog-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:1.6rem;margin-top:2.5rem}
.post{background:var(--surface);border:1px solid var(--line);border-radius:var(--radius);overflow:hidden;transition:all var(--ease)}
.post:hover{transform:translateY(-6px);box-shadow:var(--shadow-md)}
.post-img{position:relative;aspect-ratio:16/10;overflow:hidden}
.post-img img{width:100%;height:100%;object-fit:cover;transition:transform .6s ease}
.post:hover .post-img img{transform:scale(1.06)}
.tag{position:absolute;top:1rem;left:1rem;background:var(--accent);color:#111;
  font-family:var(--head);font-weight:700;font-size:.72rem;padding:.35rem .7rem;border-radius:99px;letter-spacing:.04em}
.post-body{padding:1.4rem}
.post-body h3{font-family:var(--head);font-weight:700;font-size:1.1rem;line-height:1.3;margin-bottom:.8rem;color:var(--blue)}
.dark .post-body h3{color:var(--blue-light)}
.post-meta{display:flex;align-items:center;gap:.6rem;color:var(--muted);font-size:.82rem}
.post-meta .av{width:28px;height:28px;border-radius:50%;background:linear-gradient(135deg,var(--accent),var(--accent-600));display:grid;place-items:center;color:#111;font-weight:700;font-size:.7rem}

/* ══════════════════ BOOKING FORM ══════════════════ */
.book{background:var(--surface);border-block:1px solid var(--line)}
.book-grid{display:grid;grid-template-columns:1fr 1fr;gap:clamp(2rem,5vw,4rem);align-items:center}
.form-card{background:var(--bg);border:1px solid var(--line);border-radius:var(--radius);
  padding:2rem;box-shadow:var(--shadow-md)}
.dark .form-card{background:var(--surface)}
.form-card h3{font-family:var(--head);font-weight:700;font-size:1.4rem;margin-bottom:.3rem;color:var(--blue)}
.dark .form-card h3{color:var(--blue-light)}
.form-card .hint{color:var(--muted);font-size:.9rem;margin-bottom:1.5rem}
.field{margin-bottom:1rem}
.field label{display:block;font-size:.8rem;font-weight:600;color:var(--muted);margin-bottom:.4rem}
.input{width:100%;padding:.85rem 1rem;border:1px solid var(--line);border-radius:var(--radius-sm);
  background:var(--surface);color:var(--ink);font-size:.95rem;outline:none;transition:all var(--ease)}
.dark .input{background:var(--bg)}
.input:focus{border-color:var(--accent);box-shadow:0 0 0 3px var(--accent-soft);background:var(--surface)}
.row2{display:grid;grid-template-columns:1fr 1fr;gap:1rem}
.form-foot{font-size:.85rem;color:var(--muted);text-align:center;margin-top:1rem}
.form-foot a{color:var(--accent);font-weight:600}

/* ══════════════════ FOOTER ══════════════════ */
footer{background:var(--blue);color:#fff;padding:4rem 0 2rem}
.dark footer{background:#050810;border-top:1px solid var(--line)}
.foot-grid{display:grid;grid-template-columns:2fr 1fr 1fr 1fr;gap:2.5rem;margin-bottom:3rem}
.foot-brand{font-family:var(--head);font-weight:800;font-size:1.6rem;margin-bottom:1rem;display:flex;gap:.5rem;align-items:center;color:#fff}
.foot-brand .mark{width:30px;height:30px;border-radius:9px;background:var(--accent);display:grid;place-items:center;color:#111;font-size:.9rem}
.foot-desc{color:rgba(255,255,255,.65);font-size:.9rem;max-width:280px}
.foot-col h5{font-family:var(--head);font-weight:700;font-size:.95rem;margin-bottom:1.1rem;color:#fff}
.foot-col ul{list-style:none;display:grid;gap:.6rem}
.foot-col a{color:rgba(255,255,255,.6);font-size:.88rem;transition:all var(--ease)}
.foot-col a:hover{color:var(--accent);transform:translateX(4px);display:inline-block}
.foot-bottom{border-top:1px solid rgba(255,255,255,.15);padding-top:1.6rem;display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:1rem}
.foot-bottom small{color:rgba(255,255,255,.5);font-size:.82rem}
.socials{display:flex;gap:.6rem}
.socials a{width:38px;height:38px;border-radius:10px;background:rgba(255,255,255,.08);border:1px solid rgba(255,255,255,.12);
  display:grid;place-items:center;color:rgba(255,255,255,.75);transition:all var(--ease)}
.socials a:hover{background:var(--accent);color:#111;border-color:var(--accent);transform:translateY(-3px)}

/* ══════════════════ ANIMAÇÃO ══════════════════ */
.reveal{opacity:0;transform:translateY(28px);transition:opacity .7s ease,transform .7s ease}
.reveal.in{opacity:1;transform:none}

/* ══════════════════ RESPONSIVO ══════════════════ */
@media(max-width:980px){
  .hero-grid,.comp-grid,.book-grid{grid-template-columns:1fr}
  .hero-media{order:-1}.dotmap{inset:auto -5% 0 -5%;height:60%}
  .recall-stage{grid-template-columns:1fr;gap:2rem}
  .recall-car{order:-1;margin-inline:auto}
  .recall-col{flex-direction:row;flex-wrap:wrap;justify-content:center;gap:1rem}
  .recall-col.left{align-items:center;text-align:center}
  .recall-col.left .recall-item{flex-direction:row}
  .blog-grid,.apps-grid{grid-template-columns:1fr 1fr}
  .foot-grid{grid-template-columns:1fr 1fr}
}
@media(max-width:680px){
  .nav-links{display:none}.burger{display:grid}
  .blog-grid,.apps-grid,.foot-grid{grid-template-columns:1fr}
  .row2{grid-template-columns:1fr}
  .app-card{flex-direction:column;text-align:center}
}
</style>
</head>
<body>

<!-- ══════════ NAVBAR ══════════ -->
<header class="nav">
  <div class="container nav-inner">
    <a href="#" class="brand"><span class="mark"><i class="fa-solid fa-car-side"></i></span>Carpool</a>
    <ul class="nav-links">
      <li><a href="#about">Como funciona</a></li>
      <li><a href="#how">Vantagens</a></li>
      <li><a href="#news">Blog</a></li>
      <li><a href="#book">Registar</a></li>
    </ul>
    <div class="nav-actions">
      <button class="theme-toggle" id="themeBtn" aria-label="Tema"><i class="fa-solid fa-moon"></i></button>
      <a href="<?=url("/login") ?>" class="btn btn-outline" style="padding:.6rem 1.3rem">Entrar</a>
      <a href="#book" class="btn btn-blue" style="padding:.6rem 1.4rem">Oferecer boleia</a>
      <button class="burger theme-toggle"><i class="fa-solid fa-bars"></i></button>
    </div>
  </div>
</header>

<!-- ══════════ HERO ══════════ -->
<section class="hero">
  <div class="container hero-grid">
    <div class="hero-copy reveal">
      <h1>Muito Melhor do que<br><span class="hl">dirigir sozinho</span></h1>
      <p>Partilha boleias com pessoas da tua zona. Divide custos, reduz emissões e conhece gente nova — tudo a partir da app Carpool.</p>
      <div class="hero-cta">
        <a href="#book" class="btn btn-blue"><i class="fa-solid fa-car-side"></i> Oferecer boleia</a>
        <a href="#how" class="btn btn-outline">Procurar boleia</a>
      </div>
    </div>
    <div class="hero-media reveal">
      <div class="dotmap" aria-hidden="true">
        <svg viewBox="0 0 1000 520" xmlns="http://www.w3.org/2000/svg">
          <defs>
            <pattern id="dots" width="11" height="11" patternUnits="userSpaceOnUse">
              <circle cx="2.5" cy="2.5" r="2.4" fill="var(--accent)"/>
            </pattern>
          </defs>
          <g fill="url(#dots)">
            <path d="M150,150 C210,95 320,110 335,175 C350,235 285,265 240,255 C195,245 160,225 150,150 Z"/>
            <path d="M250,300 C295,288 325,322 312,385 C300,445 268,472 248,442 C228,412 228,342 250,300 Z"/>
            <path d="M480,140 C545,118 605,142 602,205 C600,262 560,300 542,362 C522,422 492,422 482,360 C472,300 452,200 480,140 Z"/>
            <path d="M620,120 C725,88 865,112 882,182 C900,252 822,292 760,282 C700,272 640,242 620,182 Z"/>
            <path d="M800,360 C842,348 902,360 900,402 C898,442 850,452 820,432 C792,412 782,382 800,360 Z"/>
          </g>
        </svg>
      </div>
      <img class="hero-car" src="https://images.unsplash.com/photo-1449965408869-eaa3f722e40d?auto=format&fit=crop&w=1200&q=80" alt="Grupo de amigos em boleia">
    </div>
  </div>
</section>

<!-- ══════════ RECALL ══════════ -->
<section class="section" id="how">
  <div class="container">
    <div class="center reveal">
      <p class="eyebrow">Vantagens</p>
      <h2 class="section-title">Tudo o que precisas de saber sobre boleias</h2>
      <p class="section-sub">Partilhar carro é simples, seguro e económico. Eis o que torna a Carpool diferente.</p>
    </div>

    <div class="recall-stage">
      <div class="recall-col left reveal">
        <div class="recall-item"><div class="recall-ico"><i class="fa-solid fa-location-dot"></i></div><div><h4>Ponto de encontro</h4><span>Combina o local mais conveniente</span></div></div>
        <div class="recall-item"><div class="recall-ico"><i class="fa-solid fa-euro-sign"></i></div><div><h4>Custos divididos</h4><span>Preço justo calculado automaticamente</span></div></div>
        <div class="recall-item"><div class="recall-ico"><i class="fa-solid fa-shield-halved"></i></div><div><h4>Perfis verificados</h4><span>Avaliações e identidade confirmada</span></div></div>
      </div>

      <div class="recall-car reveal">
        <img src="https://images.unsplash.com/photo-1549317661-bd32c8ce0db2?auto=format&fit=crop&w=900&q=80" alt="Carro partilhado">
      </div>

      <div class="recall-col reveal">
        <div class="recall-item"><div class="recall-ico"><i class="fa-solid fa-flag-checkered"></i></div><div><h4>Destino final</h4><span>Deixa-te onde precisas, sem desvios</span></div></div>
        <div class="recall-item"><div class="recall-ico"><i class="fa-solid fa-suitcase-rolling"></i></div><div><h4>Espaço para bagagem</h4><span>Indica o volume no pedido</span></div></div>
        <div class="recall-item"><div class="recall-ico"><i class="fa-solid fa-comments"></i></div><div><h4>Chat integrado</h4><span>Combina detalhes em segurança</span></div></div>
      </div>
    </div>
  </div>
</section>

<!-- ══════════ COMPANION ══════════ -->
<section class="section companion" id="about">
  <div class="container comp-grid">
    <div class="comp-media reveal">
      <img src="https://images.unsplash.com/photo-1511632765486-a01980e01a18?auto=format&fit=crop&w=1100&q=80" alt="Amigos a partilhar boleia">
      <div class="badge"><i class="fa-solid fa-leaf"></i> Eco-friendly</div>
    </div>
    <div class="comp-copy reveal">
      <p class="eyebrow">A tua viagem</p>
      <h2 class="section-title">Um companheiro fiável para o teu dia a dia</h2>
      <p>Do trajeto casa-trabalho às viagens de fim de semana, a Carpool conecta-te a condutores e passageiros de confiança. Menos carros na estrada, mais dinheiro no bolso.</p>
      <ul class="comp-list">
        <li><i class="fa-solid fa-circle-check"></i> Reduz até 70% dos custos de combustível</li>
        <li><i class="fa-solid fa-circle-check"></i> Menos emissões CO₂ — contribui para o planeta</li>
        <li><i class="fa-solid fa-circle-check"></i> Comunidade verificada com avaliações reais</li>
      </ul>
      <a href="#book" class="btn btn-accent">Começar agora <i class="fa-solid fa-arrow-right"></i></a>
    </div>
  </div>
</section>

<!-- ══════════ APPS / QR ══════════ -->
<section class="section">
  <div class="container">
    <div class="center reveal">
      <p class="eyebrow">Descarrega a app</p>
      <h2 class="section-title">Encontra ou oferece boleia em segundos</h2>
    </div>
    <div class="apps-grid">
      <div class="app-card reveal">
        <div class="qr"><img src="https://api.qrserver.com/v1/create-qr-code/?size=200x200&color=1e3a8a&bgcolor=ffffff&data=https://apps.apple.com/carpool" alt="QR App Store"></div>
        <div class="app-info">
          <h3>Para passageiros</h3>
          <p>Encontra boleias na tua zona, reserva e paga em segurança.</p>
          <div class="store-badges">
            <a class="store" href="#"><svg viewBox="0 0 24 24"><path d="M16.365 1.43c0 1.14-.46 2.21-1.21 3.02-.79.86-2.07 1.52-3.13 1.44-.13-1.1.42-2.27 1.16-3.05.82-.86 2.24-1.5 3.18-1.41zM20.5 17.2c-.36.83-.79 1.6-1.3 2.3-.79 1.1-1.6 2.2-2.9 2.23-1.27.03-1.68-.75-3.12-.75-1.45 0-1.9.73-3.13.77-1.25.04-2.17-1.2-2.96-2.3-1.6-2.2-2.82-6.2-1.18-8.92.82-1.35 2.28-2.2 3.85-2.23 1.24-.02 2.42.84 3.18.84.76 0 2.19-1.04 3.69-.89.63.03 2.4.23 3.54 1.92-.09.06-2.11 1.24-2.09 3.7.02 2.95 2.58 3.93 2.6 3.94-.02.06-.4 1.38-1.32 2.71z"/></svg> App Store</a>
            <a class="store" href="#"><svg viewBox="0 0 24 24"><path d="M3.6 2.3c-.3.3-.5.7-.5 1.3v16.8c0 .6.2 1 .5 1.3l.1.1L13 12.1v-.2L3.7 2.2l-.1.1zM16.6 15.7l-3.4-3.4v-.2l3.4-3.4.1.1 4 2.3c1.1.6 1.1 1.7 0 2.3l-4 2.3-.1.1zM13.2 12.5l3.4 3.4-12.6 7.2c-.4.2-.8.2-1.1 0l10.3-10.6zM2.9.9c-.3-.2-.7-.2-1.1 0l12.6 7.2-3.4 3.4L2.9.9z"/></svg> Google Play</a>
          </div>
        </div>
      </div>
      <div class="app-card reveal">
        <div class="qr"><img src="https://api.qrserver.com/v1/create-qr-code/?size=200x200&color=1e3a8a&bgcolor=ffffff&data=https://carpool.app/driver" alt="QR Condutor"></div>
        <div class="app-info">
          <h3>Para condutores</h3>
          <p>Oferece boleias, define o teu preço e rentabiliza os teus trajetos.</p>
          <div class="store-badges">
            <a class="store" href="#"><svg viewBox="0 0 24 24"><path d="M16.365 1.43c0 1.14-.46 2.21-1.21 3.02-.79.86-2.07 1.52-3.13 1.44-.13-1.1.42-2.27 1.16-3.05.82-.86 2.24-1.5 3.18-1.41zM20.5 17.2c-.36.83-.79 1.6-1.3 2.3-.79 1.1-1.6 2.2-2.9 2.23-1.27.03-1.68-.75-3.12-.75-1.45 0-1.9.73-3.13.77-1.25.04-2.17-1.2-2.96-2.3-1.6-2.2-2.82-6.2-1.18-8.92.82-1.35 2.28-2.2 3.85-2.23 1.24-.02 2.42.84 3.18.84.76 0 2.19-1.04 3.69-.89.63.03 2.4.23 3.54 1.92-.09.06-2.11 1.24-2.09 3.7.02 2.95 2.58 3.93 2.6 3.94-.02.06-.4 1.38-1.32 2.71z"/></svg> App Store</a>
            <a class="store" href="#"><svg viewBox="0 0 24 24"><path d="M3.6 2.3c-.3.3-.5.7-.5 1.3v16.8c0 .6.2 1 .5 1.3l.1.1L13 12.1v-.2L3.7 2.2l-.1.1zM16.6 15.7l-3.4-3.4v-.2l3.4-3.4.1.1 4 2.3c1.1.6 1.1 1.7 0 2.3l-4 2.3-.1.1zM13.2 12.5l3.4 3.4-12.6 7.2c-.4.2-.8.2-1.1 0l10.3-10.6zM2.9.9c-.3-.2-.7-.2-1.1 0l12.6 7.2-3.4 3.4L2.9.9z"/></svg> Google Play</a>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ══════════ BLOG ══════════ -->
<section class="section" id="news" style="background:var(--surface);border-block:1px solid var(--line)">
  <div class="container">
    <div class="center reveal">
      <p class="eyebrow">Fica a par</p>
      <h2 class="section-title">Artigos e novidades</h2>
      <p class="section-sub">Dicas, guias e histórias para aproveitares ao máximo as tuas boleias.</p>
    </div>
    <div class="blog-grid">
      <article class="post reveal">
        <div class="post-img"><span class="tag">5 MIN</span><img src="https://images.unsplash.com/photo-1449965408869-eaa3f722e40d?auto=format&fit=crop&w=800&q=80" alt="Interior carro"></div>
        <div class="post-body"><h3>10 Dicas para uma boleia segura</h3><div class="post-meta"><span class="av">J</span> João Silva · Dez 2026</div></div>
      </article>
      <article class="post reveal">
        <div class="post-img"><span class="tag">3 MIN</span><img src="https://images.unsplash.com/photo-1503736334956-4c8f8e92946d?auto=format&fit=crop&w=800&q=80" alt="Estrada"></div>
        <div class="post-body"><h3>Como poupar 200€/mês com carpooling</h3><div class="post-meta"><span class="av">A</span> Ana Costa · Dez 2026</div></div>
      </article>
      <article class="post reveal">
        <div class="post-img"><span class="tag">4 MIN</span><img src="https://images.unsplash.com/photo-1511632765486-a01980e01a18?auto=format&fit=crop&w=800&q=80" alt="Grupo amigos"></div>
        <div class="post-body"><h3>O impacto ambiental de partilhar carro</h3><div class="post-meta"><span class="av">M</span> Miguel Reis · Nov 2026</div></div>
      </article>
    </div>
  </div>
</section>

<!-- ══════════ BOOKING / FORM ══════════ -->
<section class="section book" id="book">
  <div class="container book-grid">
    <div class="reveal">
      <p class="eyebrow">Junta-te à Carpool</p>
      <h2 class="section-title">Pronto para partilhar?</h2>
      <p class="section-sub">Cria a tua conta em 1 minuto. Começa a oferecer ou procurar boleias hoje mesmo.</p>
      <ul class="comp-list" style="margin-top:1.5rem">
        <li><i class="fa-solid fa-circle-check"></i> Registo gratuito, sem taxas escondidas</li>
        <li><i class="fa-solid fa-circle-check"></i> Comunidade verificada e segura</li>
        <li><i class="fa-solid fa-circle-check"></i> Suporte 24/7 em português</li>
      </ul>
    </div>
    <form class="form-card reveal" method="post" action="register.php">
      <h3>Criar conta</h3>
      <p class="hint">Começa a partilhar em minutos.</p>
      <div class="field"><label>Nome completo</label><input class="input" type="text" name="name" placeholder="João Silva" required></div>
      <div class="row2">
        <div class="field"><label>Email</label><input class="input" type="email" name="email" placeholder="tu@email.com" required></div>
        <div class="field"><label>Telemóvel</label><input class="input" type="tel" name="phone" placeholder="+351 900 000 000" required></div>
      </div>
      <div class="row2">
        <div class="field"><label>Password</label><input class="input" type="password" name="password" placeholder="••••••••" required></div>
        <div class="field"><label>Confirmar</label><input class="input" type="password" name="confirm_password" placeholder="••••••••" required></div>
      </div>
      <button class="btn btn-accent" style="width:100%;justify-content:center;margin-top:.5rem" type="submit"><i class="fa-solid fa-car-side"></i> Criar conta</button>
      <p class="form-foot">Já tens conta? <a href="#">Entrar</a></p>
    </form>
  </div>
</section>

<!-- ══════════ FOOTER ══════════ -->
<footer>
  <div class="container">
    <div class="foot-grid">
      <div>
        <div class="foot-brand"><span class="mark"><i class="fa-solid fa-car-side"></i></span>Carpool</div>
        <p class="foot-desc">Way better than driving alone. Partilha boleias, divide custos e conhece gente nova.</p>
      </div>
      <div class="foot-col"><h5>Empresa</h5><ul><li><a href="#about">Sobre nós</a></li><li><a href="#">Carreiras</a></li><li><a href="#">Imprensa</a></li></ul></div>
      <div class="foot-col"><h5>Produto</h5><ul><li><a href="#how">Como funciona</a></li><li><a href="#book">Preços</a></li><li><a href="#">Segurança</a></li></ul></div>
      <div class="foot-col"><h5>Apoio</h5><ul><li><a href="#">Centro de ajuda</a></li><li><a href="#">Contacto</a></li><li><a href="#">Termos</a></li></ul></div>
    </div>
    <div class="foot-bottom">
      <small>© 2026 Carpool. Todos os direitos reservados.</small>
      <div class="socials">
        <a href="#" aria-label="Instagram"><i class="fa-brands fa-instagram"></i></a>
        <a href="#" aria-label="X"><i class="fa-brands fa-x-twitter"></i></a>
        <a href="#" aria-label="LinkedIn"><i class="fa-brands fa-linkedin-in"></i></a>
        <a href="#" aria-label="Facebook"><i class="fa-brands fa-facebook-f"></i></a>
      </div>
    </div>
  </div>
</footer>

<script>
const tBtn=document.getElementById('themeBtn');
tBtn.addEventListener('click',()=>{
  document.body.classList.toggle('dark');
  tBtn.querySelector('i').className=document.body.classList.contains('dark')?'fa-solid fa-sun':'fa-solid fa-moon';
});
const io=new IntersectionObserver(es=>es.forEach(e=>e.isIntersecting&&e.target.classList.add('in')),{threshold:.12});
document.querySelectorAll('.reveal').forEach(el=>io.observe(el));
</script>
</body>
</html>