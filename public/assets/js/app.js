/* =========================================================
   TESTIFY — shared UI scripts
   - Toasts, confirm dialogs, table filters, reveal animations, helpers
   - Sidebar / topbar markup: resources/views/partials/{sidebar,topbar}.blade.php
   ========================================================= */
(function () {
  const NEET = (window.NEET = window.NEET || {});

  /* ---------------- helpers ---------------- */
  const COLORS = ['#102D52', '#E5A323', '#7c3aed', '#e2445c', '#c98500', '#2A5A9C', '#16a34a', '#071D3B'];
  NEET.initials = n => n.split(' ').map(w => w[0]).slice(0, 2).join('').toUpperCase();
  NEET.avatar = (n, cls = '') => {
    const c = COLORS[n.split('').reduce((a, ch) => a + ch.charCodeAt(0), 0) % COLORS.length];
    return `<span class="avatar ${cls}" style="background:${c}">${NEET.initials(n)}</span>`;
  };
  NEET.inr = n => '₹' + Number(n).toLocaleString('en-IN');
  const PILL = {
    Paid: 'green', Captured: 'green', Active: 'green', Completed: 'navy', Published: 'violet', 'Result Published': 'violet', Submitted: 'green',
    Pending: 'gold', Created: 'gold', Scheduled: 'teal', Upcoming: 'teal', Calculated: 'teal', Approved: 'green', 'Not calculated': 'gray', Blocked: 'rose', Queued: 'gold', Delivered: 'green', 'Awaiting review': 'gold', 'Auto-submitted': 'gold', Absent: 'gray', LIVE: 'rose', Draft: 'gray', Inactive: 'gray', Attempting: 'teal',
    Waiting: 'gold', Failed: 'rose', Refunded: 'violet', Stopped: 'rose', Disconnected: 'rose', 'Not Started': 'gray',
    Easy: 'green', Medium: 'gold', Hard: 'rose', Physics: 'navy', Chemistry: 'teal', Botany: 'green', Zoology: 'violet', Biology: 'green', 'All subjects': 'gray', Active: 'green'
  };
  NEET.pill = s => s === 'Live' || s === 'LIVE'
    ? '<span class="pill pill-live">LIVE</span>'
    : `<span class="pill pill-${PILL[s] || 'gray'} pill-dot">${s}</span>`;

  /* ---------------- toast ---------------- */
  NEET.toast = (msg, type = 'ok', title) => {
    let wrap = document.querySelector('.toast-x');
    if (!wrap) { wrap = document.createElement('div'); wrap.className = 'toast-x'; document.body.appendChild(wrap); }
    const icons = { ok: 'icon-circle-check text-teal', err: 'icon-circle-x text-danger', warn: 'icon-triangle-alert text-warning', info: 'icon-info text-primary' };
    const t = document.createElement('div');
    t.className = 't ' + type;
    t.innerHTML = `<i class="${icons[type] || icons.ok} fs-5"></i><div>${title ? `<div class="fw-700 mb-1">${title}</div>` : ''}<div class="text-ink-2">${msg}</div></div>`;
    wrap.appendChild(t);
    setTimeout(() => { t.style.transition = 'all .3s'; t.style.opacity = 0; t.style.transform = 'translateX(30px)'; setTimeout(() => t.remove(), 300); }, 3800);
  };

  /* ---------------- mobile sidebar (layout markup lives in the Blade layouts) ---------------- */
  function sidebar() {
    const sb = document.getElementById('sidebar'), bd = document.getElementById('sbBackdrop'), tg = document.getElementById('sbToggle');
    if (!sb || !bd) return;
    const on = sb.querySelector('.sb-link.active'), nav = sb.querySelector('.sb-nav'); if (on && nav) nav.scrollTop = Math.max(0, on.offsetTop - nav.offsetTop - nav.clientHeight / 2);
    tg && tg.addEventListener('click', () => { sb.classList.add('open'); bd.classList.add('show'); });
    bd.addEventListener('click', () => { sb.classList.remove('open'); bd.classList.remove('show'); });
  }

  /* ---------------- live badges, notifications and search in the top bar ---------------- */
  NEET.panel = document.body.dataset.panel || '';
  function shell() {
    const me = NEET.panel; if (!me) return;
    const live = (me === 'student' ? NEET.myExams().filter(e => NEET.studentStatus(e) === 'Live') : NEET.exams.filter(e => e.status === 'Live')).length;
    document.querySelectorAll('.sb-link .badge-live').forEach(b => b.hidden = !live);
    const notes = NEET.notes(me), list = document.getElementById('ddNotes'), seen = !!(NEET.state.readAt || {})[me];
    if (list) {
      list.querySelectorAll('[data-stored]').forEach(x => x.remove());
      if (seen) list.querySelectorAll('.notif-item.unread').forEach(x => x.classList.remove('unread'));
      list.insertAdjacentHTML('afterbegin', notes.slice(0, 4).map(n => NEET.noteRow(n, list.dataset.url)).join(''));
      const unread = list.querySelectorAll('.unread').length;
      document.querySelectorAll('.tb-btn .dot').forEach(d => d.hidden = !unread);
      document.querySelectorAll('[data-unread]').forEach(b => { b.textContent = unread; b.hidden = !unread; });
    }
  }
  NEET.noteRow = (n, url) => `<a href="${url || '#'}" data-stored class="notif-item text-decoration-none ${n.unread ? 'unread' : ''}"><span class="ni ${n.tone}"><i class="${n.icon}"></i></span><div><div class="fw-600 text-dark">${NEET.esc(n.title)}</div><div class="text-ink-3">${NEET.esc(n.text)}</div><small class="text-ink-3">${NEET.ago(n.at)}</small></div></a>`;
  function markRead() {
    document.querySelectorAll('[data-mark-read]').forEach(b => b.addEventListener('click', e => { e.preventDefault(); e.stopPropagation(); NEET.remember('readAt', { ...NEET.state.readAt, [NEET.panel]: Date.now() }); document.querySelectorAll('.notif-item.unread').forEach(x => x.classList.remove('unread')); shell(); NEET.toast('All notifications are marked as read'); }));
  }
  function finder() {
    const box = document.getElementById('find'); if (!box) return;
    const dd = document.getElementById('findDd'), U = box.dataset, pages = [...document.querySelectorAll('.sb-nav .sb-link')].map(a => ({ t: a.querySelector('span').textContent.trim(), u: a.href, i: a.querySelector('i').className, k: 'Page' }));
    const show = () => { const q = box.value.trim().toLowerCase(); if (q.length < 2) return dd.hidden = true;
      const hit = [...pages.filter(p => p.t.toLowerCase().includes(q)), ...NEET.students.filter(s => (s.name + s.sid + s.reg + s.email).toLowerCase().includes(q)).map(s => ({ t: s.name, u: U.students + '?q=' + s.sid, i: 'icon-user', k: s.sid })), ...NEET.payments.filter(p => (p.txn + p.inv).toLowerCase().includes(q)).map(p => ({ t: p.txn, u: U.payments + '?q=' + encodeURIComponent(p.txn), i: 'icon-credit-card', k: p.name })), ...NEET.exams.filter(e => (e.title + e.code).toLowerCase().includes(q)).map(e => ({ t: e.title, u: U.exams + '?q=' + e.code, i: 'icon-clipboard-plus', k: e.code }))].slice(0, 8);
      dd.innerHTML = hit.map((h, i) => `<a href="${h.u}" class="${i ? '' : 'on'}"><i class="${h.i}"></i>${NEET.esc(h.t)}<small>${NEET.esc(h.k)}</small></a>`).join('') + `<a href="${U.questions}?q=${encodeURIComponent(box.value.trim())}"><i class="icon-circle-question-mark"></i>Search questions for “${NEET.esc(box.value.trim())}”</a>`; dd.hidden = false; };
    box.addEventListener('input', show); box.addEventListener('focus', show);
    box.addEventListener('keydown', e => { if (e.key === 'Enter') { const a = dd.querySelector('a'); if (a && !dd.hidden) location.href = a.href; } if (e.key === 'Escape') dd.hidden = true; });
    document.addEventListener('click', e => { if (!e.target.closest('.tb-search')) dd.hidden = true; });
  }
  /* Another tab changed the demo state */
  let told = 0;
  document.addEventListener('neet:state', () => { shell(); const n = NEET.notes(NEET.panel)[0]; if (n && n.unread && n.at !== told && Date.now() - n.at < 8000) { told = n.at; NEET.toast(NEET.esc(n.text), 'info', NEET.esc(n.title)); } });
  /* Save a table as a CSV file that Excel opens */
  NEET.csv = (name, rows) => { const cell = v => { v = String(v ?? ''); if (/^[=+@]/.test(v)) v = "'" + v; return '"' + v.replace(/"/g, '""') + '"'; }, a = document.createElement('a');
    a.href = URL.createObjectURL(new Blob(['\ufeff' + rows.map(r => r.map(cell).join(',')).join('\r\n')], { type: 'text/csv' })); a.download = name; a.click(); setTimeout(() => URL.revokeObjectURL(a.href), 1000); NEET.toast(`${name} downloaded`); };

  /* The same table as a printed page; "Save as PDF" is an option in the print window */
  NEET.print = (title, rows) => { const f = document.createElement('iframe'); f.style.cssText = 'position:fixed;width:0;height:0;border:0'; document.body.appendChild(f);
    const logo = document.querySelector('.logo img'), row = (r, t) => `<tr>${r.map(c => `<${t}>${NEET.esc(c)}</${t}>`).join('')}</tr>`;
    f.contentDocument.write(`<title>${NEET.esc(title)}</title><style>body{font:11px Inter,Arial,sans-serif;color:#17243A;margin:24px}header{display:flex;align-items:center;gap:16px;border-bottom:3px solid #E5A323;padding-bottom:10px;margin-bottom:14px}img{height:54px}h1{font-size:17px;margin:0}small{color:#64748B}table{width:100%;border-collapse:collapse}th,td{border:1px solid #D8DFEA;padding:5px 7px;text-align:left}th{background:#071D3B;color:#fff;-webkit-print-color-adjust:exact;print-color-adjust:exact}tr{break-inside:avoid}</style><header>${logo ? `<img src="${logo.src}">` : ''}<div><h1>${NEET.esc(title)}</h1><small>${new Date().toLocaleString('en-IN', { dateStyle: 'medium', timeStyle: 'short' })}</small></div></header><table><thead>${row(rows[0], 'th')}</thead><tbody>${rows.slice(1).map(r => row(r, 'td')).join('')}</tbody></table>`);
    f.contentDocument.close(); setTimeout(() => { f.contentWindow.focus(); f.contentWindow.print(); setTimeout(() => f.remove(), 60000); }, 400); };
  /* Copy text; the second way is for sites opened without https */
  NEET.copy = async text => { try { await navigator.clipboard.writeText(text); return true; } catch (e) { const t = document.createElement('textarea'); t.value = text; t.style.cssText = 'position:fixed;opacity:0'; (document.querySelector('.modal.show') || document.body).appendChild(t); t.select(); let ok = false; try { ok = document.execCommand('copy'); } catch (x) { /* not allowed */ } t.remove(); return ok; } };
  /* Make a chosen picture small enough to keep */
  NEET.shrink = (file, max, cb) => { const i = new Image(); i.onload = () => { const k = Math.min(1, max / Math.max(i.width, i.height)), c = document.createElement('canvas'); c.width = i.width * k; c.height = i.height * k; const g = c.getContext('2d'); g.fillStyle = '#fff'; g.fillRect(0, 0, c.width, c.height); g.drawImage(i, 0, 0, c.width, c.height); URL.revokeObjectURL(i.src); cb(c.toDataURL('image/jpeg', .85)); }; i.onerror = () => NEET.toast('This picture could not be opened.', 'err'); i.src = URL.createObjectURL(file); };
  /* Forms with data-keep remember their fields in this browser (never passwords or files) */
  function keepForms() {
    document.querySelectorAll('form[data-keep]').forEach(f => { const fields = [...f.querySelectorAll('input,select,textarea')].filter(x => !['password', 'file'].includes(x.type) && !x.readOnly), key = 'keep_' + f.dataset.keep, old = NEET.state[key];
      old && fields.forEach((x, i) => { if (old[i] === undefined) return; x.type === 'checkbox' ? x.checked = old[i] : x.value = old[i]; });
      f.addEventListener('submit', () => f.checkValidity() && NEET.remember(key, fields.map(x => x.type === 'checkbox' ? x.checked : x.value))); });
  }

  /* ---------------- server clock (display only) ---------------- */
  function clock() {
    const el = document.getElementById('serverClock');
    if (!el) return;
    const tick = () => el.textContent = new Date().toLocaleTimeString('en-IN', { hour: '2-digit', minute: '2-digit', second: '2-digit' }) + ' IST';
    tick(); setInterval(tick, 1000);
  }

  /* ---------------- generic table filter ---------------- */
  NEET.bindFilter = (inputSel, tableSel) => {
    const inp = document.querySelector(inputSel);
    if (!inp) return;
    inp.addEventListener('input', () => {
      const q = inp.value.toLowerCase();
      document.querySelectorAll(tableSel + ' tbody tr').forEach(tr => tr.style.display = tr.textContent.toLowerCase().includes(q) ? '' : 'none');
    });
  };

  /* ---------------- table with pages ----------------
     NEET.table({ body:'#tbl tbody', foot:'#pager', size:10, noun:'questions', row: item => '<tr>…</tr>' }).show(items) */
  NEET.table = ({ body, foot, size = 10, noun = 'rows', row, empty = 'Nothing matches these filters.', after }) => {
    let items = [], page = 1;
    const tb = document.querySelector(body), ft = document.querySelector(foot);
    const inTable = tb.closest('table'), cols = inTable ? inTable.querySelectorAll('thead th').length : 0;
    const t = {
      show(list, keepPage) { items = list; page = keepPage ? page : 1; t.draw(); },
      go(p) { page = p; t.draw(); },
      draw() {
        const pages = Math.max(1, Math.ceil(items.length / size));
        page = Math.min(Math.max(1, page), pages);
        const from = (page - 1) * size, part = items.slice(from, from + size);
        tb.innerHTML = part.map(row).join('') || (inTable ? `<tr><td colspan="${cols}" class="text-center text-ink-3 py-5"><i class="icon-search d-block fs-3 mb-2"></i>${empty}</td></tr>` : `<div class="col-12"><div class="card-x empty"><i class="icon-search"></i><p class="mt-2 mb-0">${empty}</p></div></div>`);
        const near = [...new Set([1, page - 1, page, page + 1, pages])].filter(p => p >= 1 && p <= pages);
        ft.innerHTML = `<small class="text-ink-3">${items.length ? `Showing ${from + 1}–${from + part.length} of ${items.length} ${noun}` : `0 ${noun}`}</small>
          <ul class="pagination pagination-sm mb-0"><li class="page-item ${page === 1 ? 'disabled' : ''}"><button type="button" class="page-link" data-p="${page - 1}" aria-label="Previous page">‹</button></li>${near.map((p, i) => `${i && p - near[i - 1] > 1 ? '<li class="page-item disabled"><span class="page-link">…</span></li>' : ''}<li class="page-item ${p === page ? 'active' : ''}"><button type="button" class="page-link" data-p="${p}">${p}</button></li>`).join('')}<li class="page-item ${page === pages ? 'disabled' : ''}"><button type="button" class="page-link" data-p="${page + 1}" aria-label="Next page">›</button></li></ul>`;
        ft.querySelectorAll('[data-p]').forEach(b => b.onclick = () => t.go(+b.dataset.p));
        after && after(part);
      }
    };
    return t;
  };
  NEET.esc = s => String(s).replace(/[&<>"']/g, c => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));
  NEET.fill = (sel, list, first) => { sel.innerHTML = (first === undefined ? '' : `<option value="">${first}</option>`) + list.map(o => Array.isArray(o) ? `<option value="${o[0]}">${o[1]}</option>` : `<option>${o}</option>`).join(''); };

  /* ---------------- confirm helper (Bootstrap modal) ---------------- */
  NEET.confirm = ({ title = 'Are you sure?', text = '', ok = 'Confirm', cls = 'btn-navy', icon = 'icon-circle-question-mark', iconCls = 'ico-navy' }, cb) => {
    let m = document.getElementById('neetConfirm');
    if (!m) {
      document.body.insertAdjacentHTML('beforeend', `<div class="modal fade" id="neetConfirm" tabindex="-1"><div class="modal-dialog modal-dialog-centered"><div class="modal-content"><div class="modal-body text-center p-4"><div class="overlay-ico mx-auto mb-3" id="ncIco"></div><h5 class="mb-2" id="ncTitle"></h5><p class="text-ink-2 mb-4" id="ncText"></p><div class="d-flex gap-2 justify-content-center"><button class="btn btn-ghost" data-bs-dismiss="modal">Cancel</button><button class="btn" id="ncOk"></button></div></div></div></div></div>`);
      m = document.getElementById('neetConfirm');
    }
    m.querySelector('#ncIco').className = 'overlay-ico mx-auto mb-3 ' + iconCls;
    m.querySelector('#ncIco').innerHTML = `<i class="${icon}"></i>`;
    m.querySelector('#ncTitle').textContent = title;
    m.querySelector('#ncText').innerHTML = text;
    const okBtn = m.querySelector('#ncOk');
    okBtn.className = 'btn ' + cls; okBtn.textContent = ok;
    const modal = bootstrap.Modal.getOrCreateInstance(m);
    okBtn.onclick = () => { modal.hide(); cb && cb(); };
    modal.show();
  };

  /* ---------------- demo handlers ---------------- */
  function demoActions() {
    document.querySelectorAll('[data-toast]').forEach(el => el.addEventListener('click', e => {
      if (el.tagName === 'A' && el.getAttribute('href') === '#') e.preventDefault();
      NEET.toast(el.dataset.toast, el.dataset.toastType || 'ok');
    }));
    document.querySelectorAll('form[data-demo]').forEach(f => f.addEventListener('submit', e => {
      e.preventDefault();
      if (!f.checkValidity()) { f.classList.add('was-validated'); NEET.toast('Please fill in all required fields.', 'err'); return; }
      const modal = f.closest('.modal');
      if (modal) bootstrap.Modal.getInstance(modal)?.hide();
      NEET.toast(f.dataset.demo || 'Saved successfully');
      if (f.dataset.redirect) setTimeout(() => location.href = f.dataset.redirect, 900);
    }));
    // site nav shadow
    const nav = document.querySelector('.site-nav');
    nav && window.addEventListener('scroll', () => nav.classList.toggle('scrolled', scrollY > 10));
    // reveal on scroll
    const io = 'IntersectionObserver' in window ? new IntersectionObserver(es => es.forEach(e => { if (e.isIntersecting) { e.target.classList.add('in'); io.unobserve(e.target); } }), { threshold: .12 }) : null;
    document.querySelectorAll('.reveal').forEach(el => io ? io.observe(el) : el.classList.add('in'));
    // tooltips
    document.querySelectorAll('[data-bs-toggle="tooltip"]').forEach(el => new bootstrap.Tooltip(el));
  }

  document.addEventListener('DOMContentLoaded', () => {
    NEET.panel = document.body.dataset.panel || '';
    sidebar();
    clock();
    shell(); markRead(); finder(); keepForms();
    if (NEET.panel === 'student' && NEET.state.photo) document.querySelectorAll('.topbar .avatar, .sb-user .avatar, [data-photo]').forEach(a => { a.textContent = ''; a.style.background = `center/cover url(${NEET.state.photo})`; });
    demoActions();
    document.dispatchEvent(new Event('neet:ready'));
  });
})();
