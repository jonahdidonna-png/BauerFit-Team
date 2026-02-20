<?php
/**
 * Template Name: Contatti
 */
get_header(); ?>

<main class="container">
  <div class="breadcrumb"><a href="<?php echo home_url(); ?>">Home</a> <span>›</span> <span>Contatti</span></div>
  <h2 class="section-title">Contatti</h2>
  <p class="muted" style="margin-top:0">Sito statico: il form usa <em>mailto</em> (dipende dal client email).</p>

  <div class="split">
    <div class="card"><div class="pad">
      <h3>Scrivici</h3>
      <div class="meta-line" style="margin-top:12px">
        <span class="pill">☎️ +39 06 1111 2222</span>
        <a class="pill" href="mailto:info@bauerfitness.it?subject=Richiesta%20info%20dal%20sito">✉️ info@bauerfitness.it</a>
        <span class="pill">📍 Via Luigi Soderini 24, Milano</span>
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

      <!-- Pulsante geolocalizzazione -->
      <button class="btn" id="btn-geolocate" onclick="trovaPostiVicini()" style="margin-bottom:14px">
        📍 Mostra distanza da te
      </button>
      <p class="muted" id="geo-status" style="margin:0 0 10px; font-size:.85rem"></p>

      <!-- Mappa iframe — Via Luigi Soderini 24, Milano -->
      <div style="border-radius:16px; overflow:hidden; border:1px solid rgba(238,242,255,.12)">
        <iframe
          id="mappa-osm"
          title="Mappa Bauer Fitness"
          width="100%"
          height="320"
          loading="lazy"
          referrerpolicy="no-referrer-when-downgrade"
          src="https://www.openstreetmap.org/export/embed.html?bbox=9.1407%2C45.4554%2C9.1607%2C45.4754&layer=mapnik&marker=45.4654%2C9.1507">
        </iframe>
      </div>

      <!-- Risultato distanza -->
      <div id="geo-result" style="margin-top:12px; display:none">
        <div class="meta-line">
          <span class="pill" id="pill-distanza">📏 —</span>
          <span class="pill" id="pill-citta">📍 —</span>
        </div>
      </div>

      <p class="muted" style="margin-top:10px; font-size:.8rem">
        La mappa mostra la sede della palestra. Il pulsante calcola la distanza dalla tua posizione attuale.
      </p>
    </div></div>
  </div>
</main>

<script>
// Coordinate Via Luigi Soderini 24, Milano
const PALESTRA_LAT = 45.4654;
const PALESTRA_LON = 9.1507;

function trovaPostiVicini() {
  const status = document.getElementById('geo-status');
  const btn    = document.getElementById('btn-geolocate');
  const result = document.getElementById('geo-result');

  if (!navigator.geolocation) {
    status.textContent = '⚠️ Il tuo browser non supporta la geolocalizzazione.';
    return;
  }

  btn.disabled    = true;
  btn.textContent = '⏳ Rilevamento in corso…';
  status.textContent = '';

  navigator.geolocation.getCurrentPosition(
    function(pos) {
      const userLat = pos.coords.latitude;
      const userLon = pos.coords.longitude;

      // Calcolo distanza in km (formula Haversine)
      const R    = 6371;
      const dLat = (PALESTRA_LAT - userLat) * Math.PI / 180;
      const dLon = (PALESTRA_LON - userLon) * Math.PI / 180;
      const a    = Math.sin(dLat/2) * Math.sin(dLat/2)
                 + Math.cos(userLat * Math.PI/180) * Math.cos(PALESTRA_LAT * Math.PI/180)
                 * Math.sin(dLon/2) * Math.sin(dLon/2);
      const dist = R * 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1-a));

      const distTesto = dist < 1
        ? (dist * 1000).toFixed(0) + ' m da te'
        : dist.toFixed(1) + ' km da te';

      // Aggiorna iframe centrato sulla palestra
      const delta = 0.02;
      const bbox  = `${PALESTRA_LON - delta}%2C${PALESTRA_LAT - delta}%2C${PALESTRA_LON + delta}%2C${PALESTRA_LAT + delta}`;
      document.getElementById('mappa-osm').src =
        `https://www.openstreetmap.org/export/embed.html?bbox=${bbox}&layer=mapnik&marker=${PALESTRA_LAT}%2C${PALESTRA_LON}`;

      // Reverse geocoding tramite proxy PHP (evita CORS)
      fetch(`<?php echo get_template_directory_uri(); ?>/geo-proxy.php?lat=${userLat}&lon=${userLon}`)
        .then(r => r.json())
        .then(data => {
          const a = data.address || {};
          const comune = a.city
                      || a.town
                      || a.municipality
                      || a.village
                      || a.hamlet
                      || a.suburb
                      || a.county
                      || 'posizione rilevata';
          document.getElementById('pill-citta').textContent = '📍 Da: ' + comune;
        })
        .catch(() => {
          document.getElementById('pill-citta').textContent = '📍 Posizione rilevata';
        });

      document.getElementById('pill-distanza').textContent = '📏 ' + distTesto;
      result.style.display = 'block';
      btn.textContent      = '✅ Posizione rilevata';
      status.textContent   = '';
    },
    function(err) {
      const msg = {
        1: 'Permesso negato. Consenti la posizione nel browser.',
        2: 'Posizione non disponibile.',
        3: 'Timeout: riprova.',
      };
      status.textContent = '⚠️ ' + (msg[err.code] || 'Errore sconosciuto.');
      btn.disabled    = false;
      btn.textContent = '📍 Mostra distanza da te';
    },
    { timeout: 10000, enableHighAccuracy: false }
  );
}
</script>

<?php get_footer(); ?>