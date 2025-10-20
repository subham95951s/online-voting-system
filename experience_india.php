<?php include('navbar.php'); ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Experience India — Interactive Museum</title>
  <link rel="stylesheet" href="style.css" />
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
  <style>
    body { font-family: Inter, system-ui, Arial, sans-serif; }
    header.exp { background: linear-gradient(135deg, #7c3aed, #2563eb); color: #fff; padding: 28px 16px; text-align: center; }
    header.exp h1 { margin: 0 0 6px; font-size: 28px; }
    header.exp p { margin: 0; opacity: 0.9; }

    .container { max-width: 1200px; margin: 24px auto; padding: 0 16px; }

    .filters { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 12px; align-items: end; }
    .filters label { font-weight: 600; font-size: 12px; color: #374151; display:block; margin-bottom: 6px; }
    .filters select, .filters input { padding: 10px 12px; border: 1px solid #d1d5db; border-radius: 8px; width: 100%; }
    .filters .actions { display:flex; gap:8px; }
    .btn-secondary { background:#111827; color:#fff; border:none; padding:10px 14px; border-radius:8px; cursor:pointer; }
    .btn-light { background:#e5e7eb; color:#111827; border:none; padding:10px 14px; border-radius:8px; cursor:pointer; }

    .stats { margin: 10px 0 18px; color:#374151; font-size: 14px; }

    .layout { display:grid; grid-template-columns: 1.2fr 2fr; gap: 16px; }
    #map { height: 420px; border-radius: 12px; border: 1px solid #e5e7eb; }

    .gallery { display:grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 16px; }
    .card-exh { background:#fff; border:1px solid #e5e7eb; border-radius:12px; overflow:hidden; display:flex; flex-direction:column; }
    .card-exh img { width:100%; height:160px; object-fit:cover; }
    .card-exh .body { padding:12px 14px; display:flex; flex-direction:column; gap:8px; }
    .card-exh h3 { font-size:16px; margin:0; color:#111827; }
    .meta { font-size:12px; color:#6b7280; }
    .tags { display:flex; flex-wrap:wrap; gap:6px; }
    .tag { font-size:11px; background:#eef2ff; color:#3730a3; padding:4px 8px; border-radius:999px; }
    .card-actions { display:flex; gap:8px; margin-top:auto; }
    .btn-mini { background:#2563eb; color:#fff; border:none; padding:8px 10px; border-radius:8px; cursor:pointer; font-size:12px; }
    .btn-outline { background:#fff; color:#2563eb; border:1px solid #93c5fd; padding:8px 10px; border-radius:8px; cursor:pointer; font-size:12px; }

    .chat { margin-top: 22px; display:grid; grid-template-columns: 1fr; gap: 10px; }
    .chat-box { background:#fff; border:1px solid #e5e7eb; border-radius:12px; padding:12px; }
    .chat-messages { max-height: 240px; overflow:auto; display:flex; flex-direction:column; gap:10px; padding-right:4px; }
    .msg { padding:10px 12px; border-radius:10px; max-width: 80%; }
    .msg.user { align-self:flex-end; background:#e0f2fe; color:#0c4a6e; }
    .msg.bot { align-self:flex-start; background:#f3f4f6; color:#111827; }
    .chat-input { display:flex; gap: 8px; margin-top: 8px; }
    .chat-input input { flex:1; padding:10px 12px; border:1px solid #d1d5db; border-radius:8px; }

    .prompt-chips { display:flex; flex-wrap:wrap; gap:8px; margin-top:6px; }
    .chip { background:#fef3c7; color:#92400e; border:1px dashed #f59e0b; padding:6px 10px; border-radius:999px; cursor:pointer; font-size:12px; }

    @media (max-width: 1000px) {
      .filters { grid-template-columns: 1fr 1fr; }
      .layout { grid-template-columns: 1fr; }
      .gallery { grid-template-columns: 1fr 1fr; }
      #map { height: 320px; }
    }
    @media (max-width: 640px) {
      .gallery { grid-template-columns: 1fr; }
    }
  </style>
</head>
<body>
  <header class="exp">
    <h1>🇮🇳 Experience India</h1>
    <p>Discover ecology, culture, and social innovation through an interactive digital museum.</p>
  </header>

  <div class="container">
    <div class="filters">
      <div>
        <label for="category">Category</label>
        <select id="category">
          <option value="">All</option>
          <option>Ecology</option>
          <option>Culture</option>
          <option>Social</option>
        </select>
      </div>
      <div>
        <label for="state">State/Region</label>
        <select id="state">
          <option value="">All</option>
        </select>
      </div>
      <div>
        <label for="period">Period</label>
        <select id="period">
          <option value="">All</option>
        </select>
      </div>
      <div>
        <label for="q">Search</label>
        <input id="q" type="text" placeholder="Keywords: tiger, temple, women, UNESCO..." />
      </div>
      <div class="actions" style="grid-column: 1 / -1;">
        <button id="applyFilters" class="btn-secondary">Apply Filters</button>
        <button id="resetFilters" class="btn-light">Reset</button>
        <span class="stats" id="stats"></span>
      </div>
    </div>

    <div class="layout">
      <div id="map"></div>
      <div>
        <div class="gallery" id="gallery"></div>
      </div>
    </div>

    <div class="chat">
      <div class="chat-box">
        <strong>Guide Agent</strong>
        <div class="prompt-chips" id="chips"></div>
        <div class="chat-messages" id="messages"></div>
        <div class="chat-input">
          <input id="chatInput" placeholder="Ask: Suggest 3 ecology exhibits in Gujarat" />
          <button id="sendBtn" class="btn-secondary">Send</button>
        </div>
      </div>
    </div>
  </div>

  <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
  <script>
    const dataUrl = 'experience_data.json';
    let allExhibits = [];
    let map, markerLayer;

    function normalize(str) {
      return (str || '').toString().toLowerCase();
    }

    function getUnique(values) {
      return Array.from(new Set(values.filter(Boolean))).sort((a,b)=>a.localeCompare(b));
    }

    function initMap(exhibits) {
      map = L.map('map').setView([22.3511148, 78.6677428], 4.6); // Center of India
      L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 18,
        attribution: '&copy; OpenStreetMap'
      }).addTo(map);
      markerLayer = L.layerGroup().addTo(map);
      updateMarkers(exhibits);
    }

    function updateMarkers(exhibits) {
      markerLayer.clearLayers();
      exhibits.forEach((e) => {
        if (typeof e.lat === 'number' && typeof e.lng === 'number') {
          const m = L.marker([e.lat, e.lng]).addTo(markerLayer);
          m.bindPopup(`<strong>${e.title}</strong><br/><small>${e.state} • ${e.category}</small>`);
          m.on('click', () => highlightCard(e.id));
        }
      });
    }

    function renderGallery(exhibits) {
      const g = document.getElementById('gallery');
      g.innerHTML = '';
      if (exhibits.length === 0) {
        g.innerHTML = '<p>No exhibits match your filters.</p>';
        return;
      }
      for (const e of exhibits) {
        const el = document.createElement('div');
        el.className = 'card-exh';
        el.innerHTML = `
          <img src="${e.image_url}" alt="${e.title}" onerror="this.src='https://upload.wikimedia.org/wikipedia/commons/6/65/No-Image-Placeholder.svg'" />
          <div class="body">
            <h3>${e.title}</h3>
            <div class="meta">${e.state} • ${e.category} • ${e.period}</div>
            <div class="tags">${(e.tags||[]).slice(0,5).map(t=>`<span class='tag'>${t}</span>`).join('')}</div>
            <div class="card-actions">
              <button class="btn-mini" data-action="focus" data-id="${e.id}">View on Map</button>
              <a class="btn-outline" href="${e.link_url}" target="_blank" rel="noopener">Learn more</a>
            </div>
          </div>`;
        g.appendChild(el);
      }
    }

    function highlightCard(id) {
      const cardButtons = document.querySelectorAll(`[data-action="focus"][data-id="${id}"]`);
      if (cardButtons.length) {
        const btn = cardButtons[0];
        btn.scrollIntoView({ behavior: 'smooth', block: 'center' });
        btn.animate([{ transform: 'scale(1)' }, { transform: 'scale(1.05)' }, { transform: 'scale(1)' }], { duration: 600 });
      }
    }

    function applyFilters() {
      const cat = document.getElementById('category').value;
      const st = document.getElementById('state').value;
      const pd = document.getElementById('period').value;
      const q = normalize(document.getElementById('q').value);

      const filtered = allExhibits.filter(e => {
        const okCat = !cat || e.category === cat;
        const okSt = !st || e.state === st;
        const okPd = !pd || e.period === pd;
        const okQ = !q || [e.title, e.short_description, e.state, e.category, (e.tags||[]).join(' ')].some(v => normalize(v).includes(q));
        return okCat && okSt && okPd && okQ;
      });
      document.getElementById('stats').textContent = `${filtered.length} exhibits shown`;
      updateMarkers(filtered);
      renderGallery(filtered);
    }

    function resetFilters() {
      document.getElementById('category').value = '';
      document.getElementById('state').value = '';
      document.getElementById('period').value = '';
      document.getElementById('q').value = '';
      applyFilters();
    }

    function wireUI() {
      document.getElementById('applyFilters').addEventListener('click', applyFilters);
      document.getElementById('resetFilters').addEventListener('click', resetFilters);
      document.getElementById('gallery').addEventListener('click', (e) => {
        const btn = e.target.closest('[data-action="focus"]');
        if (!btn) return;
        const id = Number(btn.getAttribute('data-id'));
        const ex = allExhibits.find(x => x.id === id);
        if (ex) {
          map.setView([ex.lat, ex.lng], 7);
        }
      });
    }

    function rankExhibitsByQuery(query, limit = 3) {
      const q = normalize(query);
      const tokens = q.split(/[^\p{L}0-9]+/u).filter(Boolean);
      const isAskingItinerary = /itinerary|tour|plan|route/.test(q);

      const scored = allExhibits.map((e) => {
        let score = 0;
        for (const t of tokens) {
          if (normalize(e.title).includes(t)) score += 3;
          if ((e.tags||[]).some(tag => normalize(tag).includes(t))) score += 2;
          if (normalize(e.short_description).includes(t)) score += 1.5;
          if (normalize(e.state).includes(t)) score += 1.25;
          if (normalize(e.category).includes(t)) score += 1.25;
          if (normalize(e.period).includes(t)) score += 0.75;
        }
        return { e, score };
      }).filter(x => x.score > 0)
        .sort((a,b) => b.score - a.score)
        .slice(0, limit);

      return { items: scored.map(s => s.e), isAskingItinerary };
    }

    function assistantRespond(text) {
      const { items, isAskingItinerary } = rankExhibitsByQuery(text, 4);
      if (!items.length) {
        return `I couldn't find a match. Try keywords like “tiger”, “UNESCO”, “dance”, or a state name.`;
      }
      let lines = items.map((e, i) => `${i+1}. ${e.title} — ${e.state} (${e.category}). ${e.short_description}`);
      if (isAskingItinerary && items.length >= 2) {
        lines.push('\nSuggested route:');
        // Simple north/south heuristic by latitude
        const route = items.slice().sort((a,b)=>a.lat - b.lat).map(e => e.title);
        lines.push('→ ' + route.join(' → '));
      }
      lines.push(`\nTip: Use filters above or “View on Map” to explore.`);
      return lines.join('\n');
    }

    function addMsg(role, text) {
      const box = document.getElementById('messages');
      const div = document.createElement('div');
      div.className = `msg ${role}`;
      div.textContent = text;
      box.appendChild(div);
      box.scrollTop = box.scrollHeight;
    }

    function wireChat() {
      const input = document.getElementById('chatInput');
      const send = document.getElementById('sendBtn');
      const chips = document.getElementById('chips');
      const prompts = [
        'Show me UNESCO sites in India',
        'Suggest 3 ecology exhibits in Gujarat',
        'Where can I explore classical dance?',
        'Plan a 3-stop Himalaya biodiversity tour',
        'Social innovation examples led by women'
      ];
      prompts.forEach(p => {
        const c = document.createElement('span');
        c.className = 'chip';
        c.textContent = p;
        c.addEventListener('click', () => { input.value = p; send.click(); });
        chips.appendChild(c);
      });

      function handleSend() {
        const text = input.value.trim();
        if (!text) return;
        addMsg('user', text);
        const reply = assistantRespond(text);
        addMsg('bot', reply);
        input.value = '';
      }

      send.addEventListener('click', handleSend);
      input.addEventListener('keydown', (e) => { if (e.key === 'Enter') handleSend(); });

      // Warm welcome
      addMsg('bot', 'Welcome! Ask me about ecology, culture, or social themes in India.');
    }

    async function bootstrap() {
      const res = await fetch(dataUrl);
      allExhibits = await res.json();

      // Fill selects
      const states = getUnique(allExhibits.map(e => e.state));
      const periods = getUnique(allExhibits.map(e => e.period));
      const stateSel = document.getElementById('state');
      const periodSel = document.getElementById('period');
      for (const s of states) { const o=document.createElement('option'); o.textContent=s; stateSel.appendChild(o); }
      for (const p of periods) { const o=document.createElement('option'); o.textContent=p; periodSel.appendChild(o); }

      initMap(allExhibits);
      renderGallery(allExhibits);
      document.getElementById('stats').textContent = `${allExhibits.length} exhibits shown`;
      wireUI();
      wireChat();

      // Deep link support ?id= or #id
      const url = new URL(window.location.href);
      const idParam = url.searchParams.get('id') || (location.hash.startsWith('#') ? location.hash.slice(1) : '');
      const ex = allExhibits.find(e => String(e.id) === String(idParam));
      if (ex) {
        map.setView([ex.lat, ex.lng], 7);
        highlightCard(ex.id);
      }
    }

    bootstrap();
  </script>
</body>
</html>
