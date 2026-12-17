/**
 * Interazioni della libreria Feesbee v4 (vanilla JS, nessuna dipendenza).
 * Ogni parte si attiva solo se nella pagina c'è l'attributo data-* corrispondente:
 * vedi README del tema, sezione "Attributi JS".
 */
(() => {
  // Mega menu: click su tutti i dispositivi, hover su desktop, Esc e click fuori per chiudere
  const header = document.querySelector('[data-header]');
  const triggers = [...document.querySelectorAll('[data-mega]')];
  const closeAll = () => triggers.forEach(t => {
    t.setAttribute('aria-expanded', 'false');
    t.querySelector('svg')?.classList.remove('rotate-180');
    document.getElementById(t.dataset.mega)?.classList.add('hidden');
  });
  const open = (t) => {
    closeAll();
    t.setAttribute('aria-expanded', 'true');
    t.querySelector('svg')?.classList.add('rotate-180');
    document.getElementById(t.dataset.mega)?.classList.remove('hidden');
  };
  let hoverTimer;
  triggers.forEach(t => {
    t.addEventListener('click', () => t.getAttribute('aria-expanded') === 'true' ? closeAll() : open(t));
    t.addEventListener('mouseenter', () => { if (matchMedia('(hover: hover)').matches) { clearTimeout(hoverTimer); open(t); } });
  });
  header?.addEventListener('mouseleave', () => { hoverTimer = setTimeout(closeAll, 150); });
  header?.addEventListener('mouseenter', () => clearTimeout(hoverTimer));
  document.querySelectorAll('[data-close-mega]').forEach(a => a.addEventListener('click', closeAll));
  document.addEventListener('click', (e) => { if (header && !header.contains(e.target)) closeAll(); });
  document.addEventListener('keydown', (e) => { if (e.key === 'Escape') closeAll(); });

  // Bordo header quando si scorre
  const onScroll = () => header?.classList.toggle('border-line', scrollY > 8);
  addEventListener('scroll', onScroll, { passive: true }); onScroll();

  // Menu mobile
  const mToggle = document.querySelector('[data-mobile-toggle]');
  const mMenu = document.getElementById('mobile-menu');
  mToggle?.addEventListener('click', () => {
    const isOpen = mToggle.getAttribute('aria-expanded') === 'true';
    mToggle.setAttribute('aria-expanded', String(!isOpen));
    mToggle.setAttribute('aria-label', isOpen ? 'Apri il menu' : 'Chiudi il menu');
    mMenu?.classList.toggle('hidden', isOpen);
  });
  document.querySelectorAll('[data-mobile-close]').forEach(a => a.addEventListener('click', () => mToggle.click()));

  // Video: se il file non carica resta il pannello HTML sotto; il modal apre la versione con audio
  const heroVideo = document.querySelector('[data-hero-video]');
  if (heroVideo) {
    heroVideo.querySelector('source')?.addEventListener('error', () => heroVideo.remove());
    if (matchMedia('(prefers-reduced-motion: reduce)').matches) { heroVideo.removeAttribute('autoplay'); heroVideo.pause(); }
  }
  const dlg = document.querySelector('[data-video-dialog]');
  if (dlg) {
    const modalVideo = dlg.querySelector('[data-modal-video]');
    document.querySelectorAll('[data-video-open]').forEach(b => b.addEventListener('click', () => { dlg.showModal(); modalVideo?.play().catch(() => {}); }));
    dlg.querySelector('[data-video-close]')?.addEventListener('click', () => dlg.close());
    dlg.addEventListener('click', (e) => { if (e.target === dlg) dlg.close(); });
    dlg.addEventListener('close', () => modalVideo?.pause());
  }

  // Moduli: in produzione collega l'action al tuo backend; qui mostriamo solo la conferma
  document.querySelectorAll('form[data-form]').forEach(f => f.addEventListener('submit', (e) => {
    if (f.getAttribute('action')?.startsWith('[')) {
      e.preventDefault();
      const ok = f.querySelector('[data-form-ok]');
      if (ok) { ok.hidden = false; ok.focus(); }
    }
  }));

  // Schede (pattern ARIA tabs): ogni [role=tablist] è indipendente; frecce sinistra/destra
  document.querySelectorAll('[role="tablist"]').forEach(list => {
    const tabs = [...list.querySelectorAll('[data-tab]')];
    const select = (tab) => tabs.forEach(t => {
      const on = t === tab;
      t.setAttribute('aria-selected', String(on));
      t.tabIndex = on ? 0 : -1;
      document.getElementById(t.getAttribute('aria-controls')).hidden = !on;
    });
    tabs.forEach((t, i) => {
      t.addEventListener('click', () => select(t));
      t.addEventListener('keydown', (e) => {
        const d = (e.key === 'ArrowRight' || e.key === 'ArrowDown') ? 1 : (e.key === 'ArrowLeft' || e.key === 'ArrowUp') ? -1 : 0;
        if (d) e.preventDefault();
        if (d) { const n = tabs[(i + d + tabs.length) % tabs.length]; select(n); n.focus(); }
      });
    });
  });

  // Barra CTA fissa: chiudibile, resta chiusa per la sessione
  const sticky = document.querySelector('[data-sticky-cta]');
  if (sticky) {
    try { if (sessionStorage.getItem('fb-sticky-closed')) sticky.remove(); } catch (e) {}
    sticky.querySelector('[data-sticky-close]')?.addEventListener('click', () => {
      sticky.remove();
      try { sessionStorage.setItem('fb-sticky-closed', '1'); } catch (e) {}
    });
  }

  // FAQ: filtro istantaneo su [data-faq-list] da qualsiasi campo [data-faq-search]
  const faqList = document.querySelector('[data-faq-list]');
  if (faqList) {
    const empty = faqList.querySelector('[data-faq-empty]');
    const norm = (s) => s.toLowerCase().normalize('NFD').replace(/[̀-ͯ]/g, '');
    document.querySelectorAll('[data-faq-search]').forEach(input => input.addEventListener('input', () => {
      const q = norm(input.value.trim());
      let shown = 0;
      faqList.querySelectorAll('[data-faq-group]').forEach(g => {
        let n = 0;
        g.querySelectorAll('details').forEach(d => {
          const hit = !q || norm(d.textContent).includes(q);
          d.hidden = !hit; if (hit) n++;
          if (q && hit) d.open = true;
        });
        g.hidden = n === 0; shown += n;
      });
      if (empty) empty.hidden = shown > 0;
    }));
  }

  // Filtro articoli per categoria: [data-filter] sui pulsanti, [data-category] sulle schede
  const filters = [...document.querySelectorAll('[data-filter]')];
  filters.forEach(b => b.addEventListener('click', () => {
    filters.forEach(x => x.setAttribute('aria-pressed', String(x === b)));
    document.querySelectorAll('[data-category]').forEach(c => { c.hidden = b.dataset.filter !== 'all' && c.dataset.category !== b.dataset.filter; });
  }));

  // Video a capitoli
  const chVideo = document.querySelector('[data-chapter-video]');
  document.querySelectorAll('[data-chapter]').forEach(b => b.addEventListener('click', () => {
    const t = Number(b.dataset.chapter);
    if (chVideo && Number.isFinite(t)) { chVideo.currentTime = t; chVideo.play().catch(() => {}); }
  }));

  // Calcolatore forfettario (stima). Formula: imponibile = ricavi × coefficiente − contributi versati;
  // imposta = imponibile × aliquota; contributi = ricavi × coefficiente × aliquota contributi.
  document.querySelectorAll('[data-calc]').forEach(box => {
    const val = (sel) => { const el = box.querySelector(sel); return el ? Math.max(0, parseFloat(el.value) || 0) : 0; };
    const eur = (n) => n.toLocaleString('it-IT', { style: 'currency', currency: 'EUR', maximumFractionDigits: 0 });
    const out = (k, v) => { const el = box.querySelector(`[data-calc-out="${k}"]`); if (el) el.textContent = v; };
    const run = () => {
      const ricavi = val('[data-calc-ricavi]');
      const lordo = ricavi * val('[data-calc-coeff]') / 100;
      const imponibile = Math.max(0, lordo - val('[data-calc-versati]'));
      const aliq = parseFloat(box.querySelector('[data-calc-aliq]:checked')?.value || '15') / 100;
      const imposta = imponibile * aliq;
      const contributi = lordo * val('[data-calc-inps]') / 100;
      const netto = Math.max(0, ricavi - imposta - contributi);
      out('imponibile', eur(imponibile)); out('imposta', eur(imposta)); out('contributi', eur(contributi));
      out('netto', eur(netto)); out('mese', `circa ${eur(netto / 12)} al mese`);
    };
    box.addEventListener('input', run); box.addEventListener('change', run); run();
  });


  // Comparsa allo scorrimento: sezioni di primo livello (non annidate in un'altra section).
  // Escludi una sezione con data-no-reveal. Nessun effetto con prefers-reduced-motion.
  if ('IntersectionObserver' in window && !matchMedia('(prefers-reduced-motion: reduce)').matches) {
    const io = new IntersectionObserver((entries) => entries.forEach(en => {
      if (en.isIntersecting) { en.target.classList.add('is-in'); io.unobserve(en.target); }
    }), { rootMargin: '0px 0px -8% 0px', threshold: 0.08 });
    document.querySelectorAll('section, [data-reveal]').forEach(sec => {
      if (sec.hasAttribute('data-no-reveal') || sec.parentElement.closest('section')) return;
      sec.classList.add('reveal');
      // figli delle griglie in cascata (max 8)
      sec.querySelectorAll('.grid > *, [data-stagger] > *').forEach((c, i) => {
        if (i < 8 && !c.closest('[role="tabpanel"]')) { c.classList.add('reveal-child'); c.style.setProperty('--i', i % 4); }
      });
      io.observe(sec);
    });
  }

  // Caroselli: [data-carousel] con [data-carousel-track], frecce prev/next e tastiera
  document.querySelectorAll('[data-carousel]').forEach(c => {
    const track = c.querySelector('[data-carousel-track]');
    if (!track) return;
    const step = (dir) => {
      const item = track.firstElementChild;
      const w = item ? item.getBoundingClientRect().width + 16 : track.clientWidth;
      track.scrollBy({ left: dir * w, behavior: matchMedia('(prefers-reduced-motion: reduce)').matches ? 'auto' : 'smooth' });
    };
    c.querySelector('[data-carousel-prev]')?.addEventListener('click', () => step(-1));
    c.querySelector('[data-carousel-next]')?.addEventListener('click', () => step(1));
    track.addEventListener('keydown', (e) => { if (e.key === 'ArrowRight') { e.preventDefault(); step(1); } if (e.key === 'ArrowLeft') { e.preventDefault(); step(-1); } });
  });

  // Elementi chiudibili: [data-dismissible="chiave"] con pulsanti [data-dismiss]; restano chiusi per la sessione
  document.querySelectorAll('[data-dismissible]').forEach(el => {
    const key = 'fb-dismiss-' + el.dataset.dismissible;
    try { if (sessionStorage.getItem(key)) { el.remove(); return; } } catch (e) {}
    el.querySelectorAll('[data-dismiss]').forEach(b => b.addEventListener('click', () => {
      el.remove();
      try { sessionStorage.setItem(key, '1'); } catch (e) {}
    }));
  });

  // Stima del piano in base alle fatture/anno
  document.querySelectorAll('[data-plan-estimator]').forEach(box => {
    let plans = [];
    try { plans = JSON.parse(box.querySelector('[data-plan-table]').textContent); } catch (e) { return; }
    const range = box.querySelector('[data-plan-range]');
    const set = (sel, v) => { const el = box.querySelector(sel); if (el) el.textContent = v; };
    const run = () => {
      const n = Number(range.value);
      const plan = plans.find(p => n <= p.max);
      set('[data-plan-count]', n.toLocaleString('it-IT'));
      const over = box.querySelector('[data-plan-over]');
      if (over) over.hidden = !!plan;
      const p = plan || plans[plans.length - 1];
      set('[data-plan-name]', plan ? p.name : p.name + ' +');
      set('[data-plan-price]', p.price);
      set('[data-plan-note]', plan ? `Fino a ${p.max} fatture` : 'Oltre il limite del piano più grande');
    };
    range.addEventListener('input', run); run();
  });

  // Prezzi mensile / annuale
  const billing = [...document.querySelectorAll('[data-billing]')];
  billing.forEach(b => b.addEventListener('click', () => {
    const yearly = b.dataset.billing === 'yearly';
    billing.forEach(x => x.setAttribute('aria-pressed', String(x === b)));
    document.querySelectorAll('[data-price-monthly]').forEach(p => p.textContent = yearly ? p.dataset.priceYearly : p.dataset.priceMonthly);
    document.querySelectorAll('[data-period]').forEach(p => p.textContent = yearly ? '/ anno' : '/ mese');
  }));

  // Cloudflare Turnstile: lo script si carica solo se nella pagina c'è un modulo con data-turnstile
  const turnstileBoxes = [...document.querySelectorAll('[data-turnstile]')];
  if (turnstileBoxes.length) {
    window.feesbeeTurnstile = () => turnstileBoxes.forEach(el => {
      if (el.dataset.rendered) return;
      el.dataset.rendered = '1';
      window.turnstile.render(el, {
        sitekey: el.dataset.sitekey,
        language: 'it',
        size: 'flexible',
        theme: document.documentElement.classList.contains('dark') ? 'dark' : 'light',
      });
    });
    const s = document.createElement('script');
    s.src = 'https://challenges.cloudflare.com/turnstile/v0/api.js?render=explicit&onload=feesbeeTurnstile';
    s.async = true;
    s.defer = true;
    document.head.appendChild(s);
  }
})();
