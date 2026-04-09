<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Molang</title>
  <link rel="stylesheet" href="../css/style.css" />
  <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@700;800;900&display=swap" rel="stylesheet"/>
</head>
<body>
  <input type="checkbox" id="menu-toggle">

  <header>
    <div class="header-left">
      <label for="menu-toggle" class="hamburger" aria-label="Abrir menu">
        <span></span>
        <span></span>
        <span></span>
      </label>
    </div>

    <img src="../img/molang.png" alt="Molang" class="logo">

    <div class="header-right"></div>
  </header>

  <nav class="side-menu">
    <label for="menu-toggle" class="close-menu">×</label>
    <ul>
      <li><a href="#">Início</a></li>
      <li><a href="#">Entretenimento</a></li>
      <li><a href="#">Música</a></li>
      <li><a href="#">Esportes</a></li>
      <li><a href="login.php">Login</a></li>
      <li><a href="#">Contato</a></li>
    </ul>
  </nav>

  <label for="menu-toggle" class="menu-overlay"></label>

  <div class="content-area">
    <section class="highlight">
      <img src="../img/michaeld.webp" alt="Michael B. Jordan" class="highlight-img"/>
      <div class="highlight-content">
        <span class="highlight-tag">Entretenimento</span>
        <h2 class="highlight-title">Como Michael B. Jordan venceu o Oscar 2026 como Melhor Ator – e Timothée Chalamet não</h2>
        <p class="highlight-summary">A vitória do protagonista de 'Pecadores' logo em sua primeira indicação surpreendeu; veja o que pode ter acontecido nos bastidores da votação</p>
      </div>
    </section>

    <section class="news-grid">
      <article class="news-card">
        <a href="https://veja.abril.com.br/politica/mesmo-com-melhora-e-fora-da-uti-bolsonaro-segue-sem-previsao-de-alta-hospitalar/">  
          <img src="../img/bolsonaro.webp" alt="N1"/>
          <p>Bolsonaro tem melhora clínica, mas segue na UTI sem previsão de alta</p>
        </a>
      </article>

      <article class="news-card">
        <a href="https://gshow.globo.com/realities/bbb/bbb-26/formacao-do-paredao/noticia/quem-esta-no-10-paredao-do-bbb-26-gabriela-jonas-sulzbach-e-juliano-floss-formam-a-berlinda.ghtml">
          <img src="../img/paredao-bbb-26.avif" alt="N2"/>
          <p>Quem está no 10° Paredão do BBB 26? Gabriela, Jonas Sulzbach e Juliano Floss formam a berlinda</p>
        </a>
      </article>

      <article class="news-card">
        <a href="https://atl.clicrbs.com.br/musica/noticias/noticia/2026/03/bts-volta-aos-palcos-com-show-transmitido-pela-netflix-saiba-tudo-sobre-o-comeback-cmmtkuvey00al013te030zu1l.html">
          <img src="../img/btscomeback.webp" alt="N3"/>
          <p>BTS volta aos palcos com show transmitido pela Netflix; saiba tudo sobre o comeback</p>
        </a>
      </article>
    </section>

    <section class="news-list-section">
      <div class="news-list">
        <article class="list-item">
          <div class="list-thumb" style="background-image: url(../img/tyler.jpg);"></div>
          <div class="list-content">
            <h3>Tyler, The Creator viraliza ao encontrar mini-fã após show no Lollapalooza;</h3>
            <div class="list-meta">35 min atrás • 456K visualizações</div>
          </div>
        </article>

        <article class="list-item">
          <div class="list-thumb" style="background-image: url(../img/chappell.webp);"></div>
          <div class="list-content">
            <h3>Entenda a "treta" entre a cantora Chappell Roan e Jorginho, do Flamengo</h3>
            <div class="list-meta">por Dora Arai, colaboração para a CNN Brasil • 289K visualizações</div>
          </div>
        </article>

        <article class="list-item">
          <div class="list-thumb" style="background-image: url(../img/pedro.png);"></div>
          <div class="list-content">
            <h3>Pedro Sampaio e Melody se inspiram em Bad Bunny e Ariana Grande na Batalha do Lip Sync</h3>
            <div class="list-meta">Por Vanessa Bandeira • 23/03/2026</div>
          </div>
        </article>

        <article class="list-item">
          <div class="list-thumb" style="background-image: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)), url(../img/memphis.avif);"></div>
          <div class="list-content">
            <h3>Memphis Depay tem lesão confirmada e deve perder estreia do Corinthians na Libertadores</h3>
            <div class="list-meta">Por Vitor Chicarolli e Yago Rudá • 23/03/2026</div>
          </div>
        </article>
      </div>
    </section>
  </div>
</body>
</html>