<?php get_header(); ?>


<main class="container">
    <div class="breadcrumb"><a href="index.html">Home</a> <span>›</span> <span>Contatti</span></div>
    <h2 class="section-title">Contatti</h2>
    <p class="muted" style="margin-top:0">Sito statico: il form usa <em>mailto</em> (dipende dal client email).</p>

    <div class="split">
      <div class="card"><div class="pad">
        <h3>Scrivici</h3>
        <div class="meta-line" style="margin-top:12px">
          <span class="pill">☎️ +39 06 1111 2222</span>
          <a class="pill" href="mailto:info@bauerfitness.it?subject=Richiesta%20info%20dal%20sito">✉️ info@bauerfitness.it</a>
          <span class="pill">📍 Via Energia 12, Roma</span>
        </div>
        <hr class="sep" />
        <form action="mailto:info@bauerfitness.it" method="post" enctype="text/plain">
          <div>
            <label for="nome">Nome</label>
            <input id="nome" name="Nome" placeholder="Es. Giulia" />
          </div>
          <div>
            <label for="interesse">Interesse</label>
            <input id="interesse" name="Interesse" placeholder="Es. Prova gratuita / HIIT / Yoga" />
          </div>
          <div>
            <label for="messaggio">Messaggio</label>
            <textarea id="messaggio" name="Messaggio" placeholder="Scrivi qui..."></textarea>
          </div>
          <button class="btn primary" type="submit">Apri email →</button>
        </form>
      </div></div>

      <div class="card"><div class="pad">
        <h3>Dove siamo</h3>
        <div style="border-radius:16px; overflow:hidden; border:1px solid rgba(238,242,255,.12)">
          <iframe
            title="Mappa Bauer Fitness"
            width="100%"
            height="320"
            loading="lazy"
            referrerpolicy="no-referrer-when-downgrade"
            src="https://www.openstreetmap.org/export/embed.html?bbox=12.483%2C41.893%2C12.503%2C41.903&layer=mapnik">
          </iframe>
        </div>
        <p class="muted" style="margin-top:10px">(Coordinate demo: sostituisci con posizione reale.)</p>
      </div></div>
    </div>
  </main>

    <?php get_footer(); ?>