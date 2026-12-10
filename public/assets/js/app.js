/* =========================================================
   NEET Model Examination Portal — shared UI scripts
   - Toasts, confirm dialogs, table filters, reveal animations, helpers
   - Sidebar / topbar markup: resources/views/partials/{sidebar,topbar}.blade.php
   ========================================================= */
(function () {
  const NEET = (window.NEET = window.NEET || {});

  /* ---------------- helpers ---------------- */
  const COLORS = ['#123274', '#0fa89a', '#7c3aed', '#e2445c', '#c98500', '#2456b3', '#16a34a', '#0b2558'];
  NEET.initials = n => n.split(' ').map(w => w[0]).slice(0, 2).join('').toUpperCase();
  NEET.avatar = (n, cls = '') => {
    const c = COLORS[n.split('').reduce((a, ch) => a + ch.charCodeAt(0), 0) % COLORS.length];
    return `<span class="avatar ${cls}" style="background:${c}">${NEET.initials(n)}</span>`;
  };
  NEET.inr = n => '₹' + Number(n).toLocaleString('en-IN');
  const PILL = {
    Paid: 'green', Captured: 'green', Active: 'green', Completed: 'navy', Published: 'violet', 'Result Published': 'violet', Submitted: 'green',
    Pending: 'gold', Created: 'gold', Scheduled: 'teal', Draft: 'gray', Inactive: 'gray', Attempting: 'teal',
    Failed: 'rose', Refunded: 'violet', Stopped: 'rose', Disconnected: 'rose', 'Not Started': 'gray',
    Easy: 'green', Medium: 'gold', Hard: 'rose', Physics: 'navy', Chemistry: 'teal', Botany: 'green', Zoology: 'violet'
  };
  NEET.pill = s => s === 'Live'
    ? '<span class="pill pill-live">LIVE</span>'
    : `<span class="pill pill-${PILL[s] || 'gray'} pill-dot">${s}</span>`;

  /* ---------------- toast ---------------- */
  NEET.toast = (msg, type = 'ok', title) => {
    let wrap = document.querySelector('.toast-x');
    if (!wrap) { wrap = document.createElement('div'); wrap.className = 'toast-x'; document.body.appendChild(wrap); }
    const icons = { ok: 'bi-check-circle-fill text-teal', err: 'bi-x-circle-fill text-danger', warn: 'bi-exclamation-triangle-fill text-warning', info: 'bi-info-circle-fill text-primary' };
    const t = document.createElement('div');
    t.className = 't ' + type;
    t.innerHTML = `<i class="bi ${icons[type] || icons.ok} fs-5"></i><div>${title ? `<div class="fw-700 mb-1">${title}</div>` : ''}<div class="text-ink-2">${msg}</div></div>`;
    wrap.appendChild(t);
    setTimeout(() => { t.style.transition = 'all .3s'; t.style.opacity = 0; t.style.transform = 'translateX(30px)'; setTimeout(() => t.remove(), 300); }, 3800);
  };

  /* ---------------- mobile sidebar (layout markup lives in the Blade layouts) ---------------- */
  function sidebar() {
    const sb = document.getElementById('sidebar'), bd = document.getElementById('sbBackdrop'), tg = document.getElementById('sbToggle');
    if (!sb || !bd) return;
    tg && tg.addEventListener('click', () => { sb.classList.add('open'); bd.classList.add('show'); });
    bd.addEventListener('click', () => { sb.classList.remove('open'); bd.classList.remove('show'); });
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

  /* ---------------- confirm helper (Bootstrap modal) ---------------- */
  NEET.confirm = ({ title = 'Are you sure?', text = '', ok = 'Confirm', cls = 'btn-navy', icon = 'bi-question-circle', iconCls = 'ico-navy' }, cb) => {
    let m = document.getElementById('neetConfirm');
    if (!m) {
      document.body.insertAdjacentHTML('beforeend', `<div class="modal fade" id="neetConfirm" tabindex="-1"><div class="modal-dialog modal-dialog-centered"><div class="modal-content"><div class="modal-body text-center p-4"><div class="overlay-ico mx-auto mb-3" id="ncIco"></div><h5 class="mb-2" id="ncTitle"></h5><p class="text-ink-2 mb-4" id="ncText"></p><div class="d-flex gap-2 justify-content-center"><button class="btn btn-ghost" data-bs-dismiss="modal">Cancel</button><button class="btn" id="ncOk"></button></div></div></div></div></div>`);
      m = document.getElementById('neetConfirm');
    }
    m.querySelector('#ncIco').className = 'overlay-ico mx-auto mb-3 ' + iconCls;
    m.querySelector('#ncIco').innerHTML = `<i class="bi ${icon}"></i>`;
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
    sidebar();
    clock();
    demoActions();
    document.dispatchEvent(new Event('neet:ready'));
  });
})();
