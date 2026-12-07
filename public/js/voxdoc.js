/* VoxDoc Africa : interactions. Aucun framework, aucune dépendance. */
(function () {
  'use strict';
  var $ = function (s, r) { return (r || document).querySelector(s); };
  var $$ = function (s, r) { return Array.prototype.slice.call((r || document).querySelectorAll(s)); };
  var reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  var fmt = function (n) { return String(n).replace(/\B(?=(\d{3})+(?!\d))/g, ' '); };

  function toast(msg) {
    var t = $('#toast');
    if (!t) { return; }
    t.textContent = msg; t.classList.add('is-on');
    clearTimeout(toast._t); toast._t = setTimeout(function () { t.classList.remove('is-on'); }, 2200);
  }

  /* ---------- Menu mobile et menu utilisateur ---------- */
  var header = $('.site-header');
  var mt = $('.menu-toggle');
  if (header && mt) {
    mt.addEventListener('click', function () {
      var open = header.classList.toggle('menu-open');
      mt.setAttribute('aria-expanded', open ? 'true' : 'false');
    });
    $$('.nav a', header).forEach(function (a) { a.addEventListener('click', function () { header.classList.remove('menu-open'); }); });
  }
  $$('.usermenu').forEach(function (m) {
    var b = $('.usermenu-btn', m);
    b.addEventListener('click', function (e) {
      e.stopPropagation();
      var o = m.classList.toggle('is-open'); b.setAttribute('aria-expanded', o ? 'true' : 'false');
    });
    document.addEventListener('click', function () { m.classList.remove('is-open'); b.setAttribute('aria-expanded', 'false'); });
    document.addEventListener('keydown', function (e) { if (e.key === 'Escape') { m.classList.remove('is-open'); } });
  });

  /* ---------- Démonstration vivante (accueil) ---------- */
  var demo = $('#demo');
  if (demo) {
    var SCENES = [
      { key: 'cours', label: 'Cours', title: 'Cours de comptabilité, chapitre 3', tag: 'Enregistrement de 42 min',
        text: ['Aujourd’hui on voit l’amortissement. Un amortissement, c’est la perte de valeur d’un bien au fil des années.',
               'Prenons une machine achetée 600 000 francs, qu’on utilise pendant cinq ans. Chaque année, on constate 120 000 francs de charge.'],
        notes: ['Amortissement : perte de valeur d’un bien dans le temps', 'Exemple : 600 000 F sur 5 ans, soit 120 000 F par an', 'À revoir avant le devoir : le calcul linéaire'] },
      { key: 'reunion', label: 'Réunion', title: 'Réunion d’équipe du lundi', tag: 'Enregistrement de 28 min',
        text: ['Pour la livraison de Cotonou, on décale à jeudi, le camion n’est pas disponible avant.',
               'Awa envoie le devis au client demain matin, et Koffi confirme le stock avant mercredi midi.'],
        notes: ['Livraison de Cotonou décalée à jeudi', 'Awa : envoyer le devis demain matin', 'Koffi : confirmer le stock avant mercredi midi'] },
      { key: 'whatsapp', label: 'Vocal WhatsApp', title: 'Vocal reçu de Maman', tag: 'Message de 3 min 10 s',
        text: ['Bonjour mon fils, pour le mariage de samedi, il faut apporter les pagnes avant vendredi chez la tante.',
               'Passe aussi prendre les chaises chez le voisin, il t’attend après dix-huit heures.'],
        notes: ['Apporter les pagnes avant vendredi', 'Récupérer les chaises chez le voisin après 18 h'] }
    ];
    var wave = $('.wave', demo), textEl = $('.doc-text', demo), notesEl = $('.doc-notes', demo),
        titleEl = $('.doc-title', demo), tagEl = $('.doc-tag', demo), playBtn = $('.play', demo), timeEl = $('.demo-time', demo),
        tabs = $$('.demo-tab', demo);
    var N = 56, bars = [];
    for (var i = 0; i < N; i++) {
      var b = document.createElement('i');
      var h = 0.25 + 0.75 * Math.abs(Math.sin(i * 0.5) * Math.cos(i * 0.17 + 1));
      b.style.setProperty('--h', h.toFixed(2)); b.style.setProperty('--i', i);
      wave.appendChild(b); bars.push(b);
    }
    var run = 0, current = 0;
    var sleep = function (ms) { return new Promise(function (r) { setTimeout(r, ms); }); };

    function renderStatic(s) {
      titleEl.textContent = s.title; tagEl.textContent = s.tag;
      textEl.innerHTML = ''; s.text.forEach(function (p) { var e = document.createElement('p'); e.textContent = p; textEl.appendChild(e); });
      notesEl.innerHTML = '<h4>Points à retenir</h4><ul>' + s.notes.map(function (n) { return '<li></li>'; }).join('') + '</ul>';
      $$('li', notesEl).forEach(function (li, k) { li.textContent = s.notes[k]; });
      notesEl.classList.add('is-in');
      wave.classList.remove('is-live'); wave.classList.add('is-done');
      timeEl.textContent = 'Prêt';
    }
    async function play(idx) {
      var my = ++run; current = idx; var s = SCENES[idx];
      tabs.forEach(function (t, k) { t.setAttribute('aria-selected', k === idx ? 'true' : 'false'); });
      titleEl.textContent = s.title; tagEl.textContent = s.tag;
      if (reduce) { renderStatic(s); return; }
      textEl.innerHTML = ''; notesEl.classList.remove('is-in'); notesEl.innerHTML = '';
      wave.classList.remove('is-done'); wave.classList.add('is-live');
      timeEl.textContent = 'Écoute…';
      for (var p = 0; p < s.text.length; p++) {
        var para = document.createElement('p'); para.classList.add('caret'); textEl.appendChild(para);
        var words = s.text[p].split(' ');
        for (var w = 0; w < words.length; w++) {
          if (my !== run) { return; }
          para.textContent += (w ? ' ' : '') + words[w];
          await sleep(70 + Math.random() * 60);
        }
        para.classList.remove('caret');
      }
      if (my !== run) { return; }
      wave.classList.remove('is-live'); wave.classList.add('is-done'); timeEl.textContent = 'Analyse…';
      await sleep(600); if (my !== run) { return; }
      notesEl.innerHTML = '<h4>Points à retenir</h4><ul>' + s.notes.map(function () { return '<li></li>'; }).join('') + '</ul>';
      $$('li', notesEl).forEach(function (li, k) { li.textContent = s.notes[k]; });
      requestAnimationFrame(function () { notesEl.classList.add('is-in'); });
      timeEl.textContent = 'Prêt';
    }
    tabs.forEach(function (t, k) { t.addEventListener('click', function () { play(k); }); });
    playBtn.addEventListener('click', function () { play(current); });
    play(0);
  }

  /* ---------- Étapes : la ligne se remplit au défilement ---------- */
  var steps = $('.steps');
  if (steps) {
    var line = $('.steps-line', steps), items = $$('.step', steps);
    var upd = function () {
      var r = steps.getBoundingClientRect(), vh = window.innerHeight;
      var p = Math.min(1, Math.max(0, (vh * 0.75 - r.top) / (r.height + 40)));
      if (line) { line.style.setProperty('--p', (p * 100).toFixed(1) + '%'); }
      items.forEach(function (it, k) { it.classList.toggle('is-on', p > k / items.length - 0.05 || reduce); });
    };
    window.addEventListener('scroll', upd, { passive: true }); window.addEventListener('resize', upd); upd();
  }

  /* ---------- Carrousel ---------- */
  $$('.carousel').forEach(function (c) {
    var track = $('.carousel-track', c), slides = $$('.slide', track), dotsBox = $('.dots', c),
        prev = $('.arrow-prev', c), next = $('.arrow-next', c), dots = [];
    slides.forEach(function (s, k) {
      var d = document.createElement('button'); d.type = 'button'; d.className = 'dot'; d.setAttribute('aria-label', 'Aller à la carte ' + (k + 1));
      d.addEventListener('click', function () { go(k); }); dotsBox.appendChild(d); dots.push(d);
    });
    function idx() {
      var best = 0, min = Infinity;
      slides.forEach(function (s, k) { var d = Math.abs(s.offsetLeft - track.offsetLeft - track.scrollLeft); if (d < min) { min = d; best = k; } });
      return best;
    }
    function go(k) { k = Math.max(0, Math.min(slides.length - 1, k)); track.scrollTo({ left: slides[k].offsetLeft - track.offsetLeft, behavior: reduce ? 'auto' : 'smooth' }); }
    function sync() {
      var k = idx(), end = track.scrollLeft + track.clientWidth >= track.scrollWidth - 4;
      if (end) { k = slides.length - 1 > k && track.scrollWidth - track.clientWidth > 0 ? Math.min(slides.length - 1, k) : k; }
      dots.forEach(function (d, j) { d.setAttribute('aria-current', j === k ? 'true' : 'false'); });
      prev.disabled = track.scrollLeft <= 4; next.disabled = end;
    }
    prev.addEventListener('click', function () { go(idx() - 1); });
    next.addEventListener('click', function () { go(idx() + 1); });
    track.addEventListener('scroll', function () { window.requestAnimationFrame(sync); }, { passive: true });
    window.addEventListener('resize', sync);
    track.setAttribute('tabindex', '0');
    track.addEventListener('keydown', function (e) { if (e.key === 'ArrowRight') { go(idx() + 1); } if (e.key === 'ArrowLeft') { go(idx() - 1); } });
    /* glisser à la souris */
    var down = false, sx = 0, sl = 0, moved = false;
    track.addEventListener('pointerdown', function (e) { if (e.pointerType !== 'mouse') { return; } down = true; moved = false; sx = e.clientX; sl = track.scrollLeft; });
    window.addEventListener('pointermove', function (e) {
      if (!down) { return; }
      var dx = e.clientX - sx; if (Math.abs(dx) > 4) { moved = true; track.style.scrollSnapType = 'none'; }
      track.scrollLeft = sl - dx;
    });
    window.addEventListener('pointerup', function () { if (!down) { return; } down = false; track.style.scrollSnapType = ''; if (moved) { go(idx()); } });
    sync();
  });

  /* ---------- Calculateur de formule ---------- */
  var calc = $('#calc');
  if (calc) {
    var range = $('.range', calc), big = $('#calc-min'), planEl = $('#calc-plan'), priceEl = $('#calc-price'),
        f1 = $('#calc-f1'), f2 = $('#calc-f2'), f3 = $('#calc-f3'), note = $('#calc-note');
    var plans = JSON.parse(calc.getAttribute('data-plans'));
    var cards = $$('[data-plan]');
    function money(p) { return p ? fmt(p) + ' FCFA' : 'Gratuit'; }
    function upd2() {
      var v = parseInt(range.value, 10);
      range.style.setProperty('--fill', ((v - range.min) / (range.max - range.min) * 100) + '%');
      big.textContent = v;
      var key = v <= plans.decouverte.stt_minutes ? 'decouverte' : (v <= plans.etudiant.stt_minutes ? 'etudiant' : 'complet');
      var p = plans[key];
      planEl.textContent = p.label;
      priceEl.textContent = key === 'decouverte' ? 'Gratuit, une seule fois' : money(p.price) + ' par mois';
      f1.textContent = p.stt_minutes + ' min';
      f2.textContent = Math.max(0, p.stt_minutes - v) + ' min';
      f3.textContent = '≈ ' + Math.max(1, Math.round(v / 2)) + ' vocaux WhatsApp de 2 min';
      note.textContent = v > plans.complet.stt_minutes ? 'Au-delà de ' + plans.complet.stt_minutes + ' min par mois, écrivez-nous : une formule sur mesure est possible.' : 'Les minutes non utilisées ne sont pas reportées le mois suivant.';
      cards.forEach(function (c) { c.classList.toggle('is-picked', c.getAttribute('data-plan') === key); });
    }
    range.addEventListener('input', upd2); upd2();
  }

  /* ---------- FAQ ---------- */
  $$('.faq-q').forEach(function (q) {
    q.addEventListener('click', function () {
      var open = q.getAttribute('aria-expanded') === 'true';
      $$('.faq-q').forEach(function (o) { o.setAttribute('aria-expanded', 'false'); });
      q.setAttribute('aria-expanded', open ? 'false' : 'true');
    });
  });

  /* ---------- Zone de dépôt + estimation ---------- */
  var drop = $('#drop');
  if (drop) {
    var input = $('input[type=file]', drop), card = $('#file-card'), est = $('#estimate'),
        msg = $('#drop-msg'), form = drop.closest('form'), submit = $('#submit-btn');
    var balance = parseInt(est.getAttribute('data-balance'), 10),
        maxMin = parseInt(est.getAttribute('data-max-min'), 10),
        maxMb = parseInt(est.getAttribute('data-max-mb'), 10);
    var minutes = 0;

    function setMsg(text, kind) {
      msg.className = 'msg ' + (kind || ''); msg.textContent = text || ''; msg.hidden = !text;
    }
    function paint() {
      var after = balance - minutes;
      $('#est-min').textContent = minutes ? minutes + ' min' : '–';
      $('#est-after').textContent = minutes ? Math.max(0, after) + ' min' : balance + ' min';
      var m = $('.meter', est); m.classList.toggle('is-over', minutes > balance);
      m.style.setProperty('--w', Math.min(100, balance ? (minutes / balance * 100) : 0) + '%');
    }
    function accept(file) {
      drop.classList.remove('is-error'); setMsg('');
      if (file.size > maxMb * 1024 * 1024) {
        drop.classList.add('is-error'); setMsg('Fichier trop volumineux : ' + maxMb + ' Mo maximum.', 'msg-error');
        input.value = ''; card.classList.remove('is-on'); minutes = 0; paint(); submit.disabled = true; return;
      }
      $('#file-name').textContent = file.name;
      $('#file-size').textContent = (file.size / 1048576).toFixed(1).replace('.', ',') + ' Mo';
      $('#file-dur').textContent = 'Calcul de la durée…';
      card.classList.add('is-on'); submit.disabled = false;
      var el = document.createElement(file.type.indexOf('video') === 0 ? 'video' : 'audio');
      el.preload = 'metadata'; var url = URL.createObjectURL(file);
      el.onloadedmetadata = function () {
        URL.revokeObjectURL(url);
        if (isFinite(el.duration)) {
          minutes = Math.max(1, Math.ceil(el.duration / 60));
          var mm = Math.floor(el.duration / 60), ss = Math.round(el.duration % 60);
          $('#file-dur').textContent = 'Durée : ' + mm + ' min ' + (ss < 10 ? '0' : '') + ss + ' s';
          if (minutes > maxMin) { setMsg('Ce fichier dépasse ' + maxMin + ' minutes. Coupez-le en deux parties.', 'msg-error'); submit.disabled = true; }
          else if (minutes > balance) { setMsg('Il vous manque ' + (minutes - balance) + ' min. Choisissez une formule plus large ou un fichier plus court.', 'msg-warn'); submit.disabled = true; }
        }
        paint();
      };
      el.onerror = function () { URL.revokeObjectURL(url); $('#file-dur').textContent = 'Durée calculée à l’envoi'; minutes = 0; paint(); };
      el.src = url;
    }
    input.addEventListener('change', function () { if (input.files[0]) { accept(input.files[0]); } });
    ['dragenter', 'dragover'].forEach(function (ev) { drop.addEventListener(ev, function (e) { e.preventDefault(); drop.classList.add('is-over'); }); });
    ['dragleave', 'drop'].forEach(function (ev) { drop.addEventListener(ev, function (e) { e.preventDefault(); drop.classList.remove('is-over'); }); });
    drop.addEventListener('drop', function (e) {
      if (e.dataTransfer && e.dataTransfer.files.length) { input.files = e.dataTransfer.files; accept(input.files[0]); }
    });
    form.addEventListener('submit', function (e) {
      if (submit.disabled) { e.preventDefault(); return; }
      submit.disabled = true; submit.textContent = 'Envoi en cours…';
    });
    submit.disabled = !input.files.length; paint();
  }

  /* ---------- Page de résultat : onglets, copie, suivi du traitement ---------- */
  var tablist = $('.tabs');
  if (tablist) {
    var ts = $$('.tab', tablist);
    var show = function (t) {
      ts.forEach(function (x) { var on = x === t; x.setAttribute('aria-selected', on ? 'true' : 'false'); var p = document.getElementById(x.getAttribute('aria-controls')); if (p) { p.hidden = !on; } });
    };
    ts.forEach(function (t) { t.addEventListener('click', function () { show(t); }); });
    tablist.addEventListener('keydown', function (e) {
      var i = ts.indexOf(document.activeElement); if (i < 0) { return; }
      if (e.key === 'ArrowRight') { ts[(i + 1) % ts.length].focus(); ts[(i + 1) % ts.length].click(); }
      if (e.key === 'ArrowLeft') { ts[(i + ts.length - 1) % ts.length].focus(); ts[(i + ts.length - 1) % ts.length].click(); }
    });
  }
  $$('[data-copy]').forEach(function (b) {
    b.addEventListener('click', function () {
      var el = document.getElementById(b.getAttribute('data-copy')); if (!el) { return; }
      var txt = el.innerText;
      (navigator.clipboard ? navigator.clipboard.writeText(txt) : Promise.reject()).then(function () { toast('Texte copié'); }, function () {
        var r = document.createRange(); r.selectNodeContents(el); var s = window.getSelection(); s.removeAllRanges(); s.addRange(r); toast('Texte sélectionné : faites Ctrl+C');
      });
    });
  });
  var watch = $('#watch');
  if (watch) {
    var url = watch.getAttribute('data-url'), stepsEl = $$('#stepper li'), t0 = Date.now();
    var tick = function () {
      var s = (Date.now() - t0) / 1000, n = s < 8 ? 0 : (s < 25 ? 1 : 2);
      stepsEl.forEach(function (li, k) { li.classList.toggle('is-done', k < n); li.classList.toggle('is-now', k === n); });
    };
    tick(); setInterval(tick, 1000);
    var poll = function () {
      fetch(url, { headers: { 'Accept': 'application/json' }, credentials: 'same-origin' })
        .then(function (r) { return r.json(); })
        .then(function (d) { if (d.finished) { location.reload(); } else { setTimeout(poll, 3000); } })
        .catch(function () { setTimeout(poll, 6000); });
    };
    setTimeout(poll, 3000);
  }
})();
