/* Sample data used to populate the static UI.
   The sample question bank is in bank.js (loaded only by the pages that need it). */
window.NEET = window.NEET || {};


NEET.students = [
  {reg:'NMX26-00142', dob:'2008-03-22', mother:'Lakshmi Krishnan', father:'Krishnan R', sid:'STU26-00142', name:'Aarav Krishnan', email:'aarav.k@gmail.com', mobile:'98431 22014', gender:'Male', cat:'OBC-NCL', state:'Tamil Nadu', city:'Erode', batch:'B02', pay:'Paid', status:'Active', date:'08 Dec 2026'},
  {reg:'NMX26-00141', dob:'2008-07-09', mother:'Kavitha Ramesh', father:'Ramesh S', sid:'STU26-00141', name:'Diya Ramesh', email:'diya.r@gmail.com', mobile:'90031 55621', gender:'Female', cat:'General', state:'Tamil Nadu', city:'Coimbatore', batch:'B02', pay:'Paid', status:'Active', date:'08 Dec 2026'},
  {reg:'NMX26-00140', dob:'2008-01-17', mother:'Ayesha Begum', father:'Mohammed Rafi', sid:'STU26-00140', name:'Mohammed Irfan', email:'irfan.m@yahoo.com', mobile:'97890 11234', gender:'Male', cat:'OBC-NCL', state:'Kerala', city:'Palakkad', batch:'B02', pay:'Pending', status:'Inactive', date:'07 Dec 2026'},
  {reg:'NMX26-00139', dob:'2008-11-02', mother:'Uma Venkatesh', father:'Venkatesh P', sid:'STU26-00139', name:'Sneha Venkatesh', email:'sneha.v@gmail.com', mobile:'99942 87651', gender:'Female', cat:'SC', state:'Tamil Nadu', city:'Salem', batch:'B02', pay:'Paid', status:'Active', date:'07 Dec 2026'},
  {reg:'NMX26-00138', dob:'2007-12-14', mother:'Meenakshi Subramani', father:'Subramani K', sid:'STU26-00138', name:'Karthik Subramani', email:'karthik.s@gmail.com', mobile:'94430 66120', gender:'Male', cat:'General', state:'Karnataka', city:'Bengaluru', batch:'B02', pay:'Paid', status:'Active', date:'06 Dec 2026'},
  {reg:'NMX26-00137', dob:'2008-05-30', mother:'Revathi Iyer', father:'Iyer N', sid:'STU26-00137', name:'Ananya Iyer', email:'ananya.i@outlook.com', mobile:'98400 33218', gender:'Female', cat:'EWS', state:'Tamil Nadu', city:'Chennai', batch:'B03', pay:'Failed', status:'Inactive', date:'06 Dec 2026'},
  {reg:'NMX26-00136', dob:'2008-02-11', mother:'Sudha Prakash', father:'Prakash M', sid:'STU26-00136', name:'Rahul Prakash', email:'rahul.p@gmail.com', mobile:'90872 44190', gender:'Male', cat:'ST', state:'Tamil Nadu', city:'Nilgiris', batch:'B02', pay:'Paid', status:'Active', date:'05 Dec 2026'},
  {reg:'NMX26-00135', dob:'2008-08-25', mother:'Noorjahan Nasreen', father:'Abdul Nasreen', sid:'STU26-00135', name:'Fathima Nasreen', email:'fathima.n@gmail.com', mobile:'95666 78123', gender:'Female', cat:'OBC-NCL', state:'Tamil Nadu', city:'Tiruppur', batch:'B02', pay:'Paid', status:'Active', date:'05 Dec 2026'},
  {reg:'NMX26-00134', dob:'2008-04-19', mother:'Selvi Selvam', father:'Selvam T', sid:'STU26-00134', name:'Vikram Selvam', email:'vikram.s@gmail.com', mobile:'93611 20987', gender:'Male', cat:'General', state:'Tamil Nadu', city:'Madurai', batch:'B01', pay:'Refunded', status:'Inactive', date:'04 Dec 2026'},
  {reg:'NMX26-00133', dob:'2008-06-06', mother:'Deepa Nair', father:'Nair V', sid:'STU26-00133', name:'Meera Nair', email:'meera.nair@gmail.com', mobile:'98950 11876', gender:'Female', cat:'General', state:'Kerala', city:'Kochi', batch:'B02', pay:'Paid', status:'Active', date:'04 Dec 2026'},
  {reg:'NMX26-00132', dob:'2007-10-28', mother:'Malar Kumar', father:'Kumar D', sid:'STU26-00132', name:'Harish Kumar', email:'harish.k@gmail.com', mobile:'90039 88721', gender:'Male', cat:'SC', state:'Tamil Nadu', city:'Trichy', batch:'B02', pay:'Paid', status:'Active', date:'03 Dec 2026'},
  {reg:'NMX26-00131', dob:'2008-09-12', mother:'Vasantha Dharshini', father:'Dharmaraj L', sid:'STU26-00131', name:'Priya Dharshini', email:'priya.d@gmail.com', mobile:'97504 33109', gender:'Female', cat:'OBC-NCL', state:'Tamil Nadu', city:'Namakkal', batch:'B01', pay:'Pending', status:'Inactive', date:'03 Dec 2026'}
];

NEET.payments = [
  {txn:'pay_PQx81LmA2bC9', order:'order_PQx7Za91', inv:'INV-2026-0142', reg:'NMX26-00142', name:'Aarav Krishnan', amt:1499, method:'UPI', status:'Captured', date:'08 Dec 2026, 10:42 AM'},
  {txn:'pay_PQw55KqZ8rT1', order:'order_PQw4Hd22', inv:'INV-2026-0141', reg:'NMX26-00141', name:'Diya Ramesh', amt:1499, method:'Card', status:'Captured', date:'08 Dec 2026, 09:15 AM'},
  {txn:'—', order:'order_PQv3Lk10', inv:'—', reg:'NMX26-00140', name:'Mohammed Irfan', amt:1499, method:'—', status:'Created', date:'07 Dec 2026, 07:51 PM'},
  {txn:'pay_PQu12NbX4yH6', order:'order_PQu0Mm71', inv:'INV-2026-0139', reg:'NMX26-00139', name:'Sneha Venkatesh', amt:999, method:'UPI', status:'Captured', date:'07 Dec 2026, 04:20 PM'},
  {txn:'pay_PQt98JhC7wE3', order:'order_PQt8Rr45', inv:'INV-2026-0138', reg:'NMX26-00138', name:'Karthik Subramani', amt:2499, method:'Netbanking', status:'Captured', date:'06 Dec 2026, 06:05 PM'},
  {txn:'pay_PQs44GfV1uK8', order:'order_PQs3Tt09', inv:'—', reg:'NMX26-00137', name:'Ananya Iyer', amt:1499, method:'Card', status:'Failed', date:'06 Dec 2026, 11:30 AM'},
  {txn:'pay_PQr21DsB6pL2', order:'order_PQr1Qq63', inv:'INV-2026-0136', reg:'NMX26-00136', name:'Rahul Prakash', amt:999, method:'UPI', status:'Captured', date:'05 Dec 2026, 02:12 PM'},
  {txn:'pay_PQq07AzN3mJ5', order:'order_PQq0Ww88', inv:'INV-2026-0135', reg:'NMX26-00135', name:'Fathima Nasreen', amt:1499, method:'UPI', status:'Captured', date:'05 Dec 2026, 10:01 AM'},
  {txn:'pay_PQp66XcM9nG4', order:'order_PQp5Ee14', inv:'INV-2026-0134', reg:'NMX26-00134', name:'Vikram Selvam', amt:1499, method:'Card', status:'Refunded', date:'04 Dec 2026, 05:44 PM'},
  {txn:'pay_PQo33VbL2kF7', order:'order_PQo2Yy52', inv:'INV-2026-0133', reg:'NMX26-00133', name:'Meera Nair', amt:2499, method:'UPI', status:'Captured', date:'04 Dec 2026, 09:28 AM'}
];

NEET.today = new Date().toLocaleDateString('en-GB', { day: '2-digit', month: 'short', year: 'numeric' });

NEET.batches = [
  {code:'B01', name:'Batch 01', students:186, start:'2026-12-01', end:'2027-03-31', status:'Active'},
  {code:'B02', name:'Batch 02', students:142, start:'2026-12-01', end:'2027-03-31', status:'Active'},
  {code:'B03', name:'Batch 03', students:121, start:'2026-12-15', end:'2027-04-30', status:'Active'},
  {code:'B04', name:'Batch 04', students:0, start:'2027-01-15', end:'2027-05-31', status:'Draft'}
];

/* ---------------- demo state ----------------
   There is no database yet. Actions such as START EXAM or PUBLISH RESULT are remembered in this
   browser only, so the admin and student pages can be tried together in two tabs. */
(function () {
  /* Every part of the state has its own key, so an admin tab and a student tab never overwrite each other */
  const PRE = 'testify.demo.';
  const read = k => { try { return JSON.parse(localStorage.getItem(PRE + k)) ?? undefined; } catch (e) { return undefined; } };
  const write = k => { try { localStorage.setItem(PRE + k, JSON.stringify(mem[k])); } catch (e) { /* private window or full: state lasts for this page only */ } };
  const mem = {};
  try { Object.keys(localStorage).filter(k => k.startsWith(PRE)).forEach(k => mem[k.slice(PRE.length)] = read(k.slice(PRE.length))); } catch (e) { /* storage is blocked */ }
  const BASE = [
    {code:'NMX-01', title:'NEET Model Examination 01', wrote:418, wroteB02:121, batches:['B01','B02','B03'], date:'12 Dec 2026', iso:'2026-12-12', from:'14:00', to:'17:20', dur:200, q:180, pos:4, neg:1, status:'Result Published'},
    {code:'NMX-02', title:'NEET Model Examination 02', batches:['B02'], date:'Today', iso:new Date().toLocaleDateString('en-CA'), from:'14:00', to:'17:20', dur:200, q:180, pos:4, neg:1, status:'Live'},
    {code:'NMX-03', title:'NEET Model Examination 03', batches:['B02','B03'], date:'10 Jan 2027', iso:'2027-01-10', from:'14:00', to:'17:20', dur:200, q:180, pos:4, neg:1, status:'Upcoming'},
    {code:'NMX-04', title:'NEET Model Examination 04', batches:['B02'], date:'17 Jan 2027', iso:'2027-01-17', from:'14:00', to:'17:20', dur:200, q:180, pos:4, neg:1, status:'Upcoming'},
    {code:'NMX-05', title:'NEET Grand Test — Full Syllabus', batches:['B04'], date:'31 Jan 2027', iso:'2027-01-31', from:'10:00', to:'13:20', dur:200, q:0, pos:4, neg:1, status:'Draft'}
  ];
  NEET.state = mem;

  function build() {
    const own = mem.exams || {}, gone = mem.removed || [];
    const list = BASE.map(e => ({ ...e, ...own[e.code] })).concat(Object.keys(own).filter(c => !BASE.some(e => e.code === c)).map(c => own[c]));
    NEET.exams = list.filter(e => !gone.includes(e.code)).map(e => ({ ...e, marks: 180 * e.pos }));
  }
  NEET.exam = code => NEET.exams.find(e => e.code === code);
  NEET.saveExam = (code, patch) => { const all = read('exams') || mem.exams || {}; mem.exams = { ...all, [code]: { ...all[code], ...patch } }; write('exams'); build(); return NEET.exam(code); };
  NEET.removeExam = code => { mem.removed = [...(read('removed') || mem.removed || []), code]; write('removed'); build(); };
  NEET.remember = (key, value) => { mem[key] = value; write(key); };
  NEET.resetDemo = () => { try { Object.keys(localStorage).filter(k => k.startsWith('testify.')).forEach(k => localStorage.removeItem(k)); indexedDB.deleteDatabase('testify'); } catch (e) { /* nothing stored */ } };

  /* Another tab changed something: take the new state and tell the page */
  window.addEventListener('storage', e => { if (e.key !== null && !e.key.startsWith(PRE)) return; if (!e.newValue) return location.reload(); /* the demo was reset */
    const k = e.key.slice(PRE.length); mem[k] = read(k); build(); tick(); document.dispatchEvent(new Event('neet:state')); });

  /* The clock of a live examination. The sample one renews itself; one that the admin started ends by itself. */
  function tick() {
    NEET.exams.filter(e => e.status === 'Live').forEach(e => {
      if (!e.endsAt) NEET.saveExam(e.code, { endsAt: Date.now() + (2 * 3600 + 41 * 60 + 18) * 1000, sample: true });
      else if (e.endsAt <= Date.now()) NEET.saveExam(e.code, e.sample ? { endsAt: null } : { status: 'Completed', left: 0 });
    });
  }
  build(); tick(); tick();
  NEET.tick = tick;
  NEET.secondsLeft = e => e.status === 'Live' ? Math.max(0, Math.round((e.endsAt - Date.now()) / 1000)) : e.status === 'Stopped' ? e.left : ['Upcoming', 'Draft'].includes(e.status) ? e.dur * 60 : 0;
  NEET.clock = s => [Math.floor(s / 3600), Math.floor(s % 3600 / 60), s % 60].map(n => String(n).padStart(2, '0')).join(':');

  /* What one student sees. Waiting = the planned time has come, the administrator has not started yet. */
  NEET.submitted = code => (mem.submitted || {})[code];
  NEET.studentStatus = e => {
    if (e.status === 'Result Published' || e.status === 'Completed') return e.status;
    if (NEET.submitted(e.code)) return 'Submitted';
    if (e.status === 'Upcoming' && new Date(`${e.iso}T${e.from}`) <= new Date()) return 'Waiting';
    return e.status;
  };
  /* Examinations of the signed-in sample student (Batch 02, plus individual assignments) */
  NEET.myExams = () => NEET.exams.filter(e => e.status !== 'Draft' && (e.batches.includes('B02') || (e.people || []).includes('STU26-00142')));
})();
NEET.time12 = t => { const [h, m] = t.split(':').map(Number); return `${h % 12 || 12}:${String(m).padStart(2, '0')} ${h < 12 ? 'AM' : 'PM'}`; };

/* s = [correct, incorrect] for Physics, Chemistry, Botany, Zoology (45 questions each).
   Every total on the result pages is worked out from these numbers. */
const RESULT_BASE = [
  {reg:'NMX26-00133', name:'Meera Nair', cat:'General', s:[[38,4],[40,4],[43,2],[41,4]]},
  {reg:'NMX26-00136', name:'Rahul Prakash', cat:'ST', s:[[35,8],[38,3],[41,4],[41,2]]},
  {reg:'NMX26-00142', name:'Aarav Krishnan', cat:'OBC-NCL', s:[[33,11],[37,8],[41,3],[40,3]]},
  {reg:'NMX26-00135', name:'Fathima Nasreen', cat:'OBC-NCL', s:[[31,6],[34,5],[39,3],[39,4]]},
  {reg:'NMX26-00139', name:'Sneha Venkatesh', cat:'SC', s:[[26,7],[34,8],[38,4],[38,4]]},
  {reg:'NMX26-00138', name:'Karthik Subramani', cat:'General', s:[[28,8],[30,8],[36,3],[36,4]]},
  {reg:'NMX26-00132', name:'Harish Kumar', cat:'SC', s:[[24,11],[27,7],[35,6],[35,6]]},
  {reg:'NMX26-00141', name:'Diya Ramesh', cat:'General', s:[[21,12],[26,8],[33,6],[33,6]], auto:true}
];
/* Each examination gets slightly different sample marks. Ranks follow the totals. */
NEET.resultsFor = code => {
  const k = parseInt(code.slice(-2), 10) - 1;
  const rows = RESULT_BASE.map((r, i) => {
    const st = r.s.map(([c, w], j) => { const d = k ? (i * 3 + j * 2 + k * 5) % 7 - 3 : 0, c2 = Math.min(45, Math.max(0, c + d)); return [c2, Math.min(45 - c2, w)]; });
    const m = st.map(([c, w]) => c * 4 - w), sum = j => st.reduce((a, x) => a + x[j], 0);
    return { ...r, s: st, sid: r.reg.replace('NMX', 'STU'), phy: m[0], chem: m[1], bot: m[2], zoo: m[3], bio: m[2] + m[3], total: m[0] + m[1] + m[2] + m[3], correct: sum(0), wrong: sum(1) };
  }).sort((a, b) => b.total - a.total || b.bio - a.bio || b.chem - a.chem || a.wrong - b.wrong);
  rows.forEach((r, i) => { r.rank = i + 1; r.catRank = rows.filter(x => x.cat === r.cat).indexOf(r) + 1; });
  return rows;
};
NEET.roll = (r, exam) => `26${exam.slice(-2)}B02${r.reg.slice(-3)}`;
NEET.cardNo = (r, exam) => `SC-${exam.replace('-', '')}-B02-0${r.reg.slice(-5)}`;
/* Totals for the dashboards. The tables show a few sample rows of these. */
NEET.totals = { students: 611, paid: 473, pending: 138, failed: 19, refunded: 12, unassigned: 24, revenue: 709027 };

/* ---------------- notifications (kept in this browser) ---------------- */
NEET.notify = (to, icon, tone, title, text) => { const all = NEET.state.notes || []; all.unshift({ to, icon, tone, title, text, at: Date.now() }); NEET.remember('notes', all.slice(0, 40)); };
NEET.notes = to => (NEET.state.notes || []).filter(n => n.to === to).map(n => ({ ...n, unread: n.at > ((NEET.state.readAt || {})[to] || 0) }));
NEET.ago = at => { const m = Math.floor((Date.now() - at) / 60000); return m < 1 ? 'Just now' : m < 60 ? m + ' min ago' : m < 1440 ? Math.floor(m / 60) + ' hr ago' : new Date(at).toLocaleDateString('en-GB', { day: '2-digit', month: 'short' }); };

/* ---------------- scorecard data ---------------- */
NEET.words = n => { const A = ['Zero', 'One', 'Two', 'Three', 'Four', 'Five', 'Six', 'Seven', 'Eight', 'Nine', 'Ten', 'Eleven', 'Twelve', 'Thirteen', 'Fourteen', 'Fifteen', 'Sixteen', 'Seventeen', 'Eighteen', 'Nineteen'], T = ['', '', 'Twenty', 'Thirty', 'Forty', 'Fifty', 'Sixty', 'Seventy', 'Eighty', 'Ninety'];
  if (n < 0) return 'Minus ' + NEET.words(-n); if (n >= 1000) return NEET.words(Math.floor(n / 1000)) + ' Thousand' + (n % 1000 ? ' ' + NEET.words(n % 1000) : ''); if (n < 20) return A[n]; if (n < 100) return T[Math.floor(n / 10)] + (n % 10 ? ' ' + A[n % 10] : ''); return A[Math.floor(n / 100)] + ' Hundred' + (n % 100 ? ' ' + NEET.words(n % 100) : ''); };
NEET.dmy = iso => iso.split('-').reverse().join('/');
NEET.card = (code, reg) => {
  const exam = NEET.exam(code), all = NEET.resultsFor(code), r = all.find(x => x.reg === reg), s = NEET.students.find(x => x.reg === reg);
  if (!exam || !r || !s) return null;
  const size = NEET.sizes(exam), pct = key => { const better = all.filter(x => x[key] > r[key]).length; return ((size.batch - better) / size.batch * 100).toFixed(7); };
  const held = new Date(exam.iso + 'T00:00'), out = exam.publishedAt ? new Date(exam.publishedAt) : new Date(held.getTime() + 2 * 864e5);
  return { exam, r, s, pct, size, no: NEET.cardNo(r, code), roll: NEET.roll(r, code), held, out, published: exam.status === 'Result Published', pass: r.total >= 360 };
};

/* ---------------- lists that the admin can change ----------------
   The sample rows above stay as they are; additions, edits and deletions are kept in this browser. */
NEET.collection = (name, base, id) => {
  const key = 'c_' + name, own = () => NEET.state[key] || {};
  return {
    all: () => { const o = own(), known = new Set(base.map(b => String(b[id])));
      return Object.keys(o).filter(k => o[k] && !known.has(k)).reverse().map(k => o[k]).concat(base.filter(b => o[b[id]] !== null).map(b => o[b[id]] ? { ...b, ...o[b[id]] } : b)); },
    merge: many => NEET.remember(key, { ...own(), ...many }),
    save: (k, patch) => NEET.remember(key, { ...own(), [k]: { ...own()[k], ...patch } }),
    remove: k => NEET.remember(key, { ...own(), [k]: null })
  };
};
(function () {
  const base = { students: NEET.students, payments: NEET.payments, batches: NEET.batches };
  NEET.lists = { students: NEET.collection('students', base.students, 'reg'), payments: NEET.collection('payments', base.payments, 'order'), batches: NEET.collection('batches', base.batches, 'code') };
  NEET.reload = () => Object.keys(NEET.lists).forEach(k => NEET[k] = NEET.lists[k].all());
  NEET.reload(); document.addEventListener('neet:state', NEET.reload);
  /* Dashboard totals, moved by whatever was added, deleted or refunded here */
  NEET.stats = () => { const more = (list, f) => NEET[list].filter(f).length - base[list].filter(f).length, t = NEET.totals, sum = l => l.filter(p => p.status === 'Captured').reduce((a, p) => a + p.amt, 0);
    return { ...t, students: t.students + more('students', () => true), paid: t.paid + more('students', s => s.pay === 'Paid'), pending: t.pending + more('students', s => s.pay !== 'Paid'), refunded: t.refunded + more('payments', p => p.status === 'Refunded'), revenue: t.revenue + sum(NEET.payments) - sum(base.payments) }; };
})();
NEET.batchName = c => (NEET.batches.find(b => b.code === c) || { name: c }).name;

/* ---------------- progress of an examination ---------------- */
NEET.assigned = e => NEET.batches.filter(b => e.batches.includes(b.code)).reduce((a, b) => a + b.students, 0) + (e.people || []).filter(p => !e.batches.includes((NEET.students.find(s => s.sid === p) || {}).batch)).length;
NEET.progress = e => {
  const total = NEET.assigned(e), out = (started, submitted, x) => { const subs = [.374, .258, .213, .155].map(r => Math.min(45, x * r)); return { total, started, submitted, writing: started - submitted, absent: total - started, subs, avg: Math.round(subs.reduce((a, b) => a + b)) }; };
  if (['Draft', 'Upcoming'].includes(e.status)) return out(0, 0, 0);
  if (['Completed', 'Result Published'].includes(e.status)) { const w = Math.min(total, e.wrote ?? Math.max(0, total - 5)); return out(w, w, 180); }
  const sec = e.dur * 60 - NEET.secondsLeft(e), started = Math.min(Math.max(0, total - 5) || total, sec * 4 + 1);
  return out(started, Math.min(started, Math.max(0, Math.floor((sec - 600) / 280)) + (NEET.submitted(e.code) ? 1 : 0)), sec / (e.dur * 60) * 196);
};
/* How many students the ranks cover */
NEET.sizes = e => { const p = NEET.progress(e), b2 = (NEET.batches.find(b => b.code === 'B02') || {}).students || 0; return { all: p.started, batch: e.wroteB02 || (p.total ? Math.round(p.started * Math.min(b2, p.total) / p.total) : 0) }; };
NEET.closed = () => NEET.exams.filter(e => ['Completed', 'Result Published'].includes(e.status)).reverse();
/* Pending, Calculated, Approved, Published */
NEET.stage = e => e.status === 'Result Published' ? 'Published' : (NEET.state.stages || {})[e.code] || 'Pending';
NEET.setStage = (code, v) => NEET.remember('stages', { ...NEET.state.stages, [code]: v });

/* ---------------- activity log and email log ---------------- */
NEET.log = (code, icon, cls, text) => NEET.remember('log', [{ at: Date.now(), code, icon, cls, text }, ...(NEET.state.log || [])].slice(0, 80));
NEET.activity = code => { const e = NEET.exam('NMX-02'), start = e && e.sample && e.status === 'Live' ? Date.now() - (e.dur * 60 - NEET.secondsLeft(e)) * 1000 : null, m = x => start + x * 6e4;
  const sample = start ? [['icon-send', 'text-success', 'Diya Ramesh (STU26-00141) submitted the examination', 36], ['icon-wifi', 'text-success', 'Rahul Prakash reconnected and continued at question 39', 27], ['icon-wifi-off', 'text-danger', 'Rahul Prakash disconnected. 38 answers are saved', 25], ['icon-triangle-alert', 'text-warning', 'Tab switch: Harish Kumar, warning 1 of 3', 19], ['icon-log-in', 'text-navy', 'Sneha Venkatesh entered the examination', 1], ['icon-circle-play', 'text-success', 'Dr. S. Ramya started NEET Model Examination 02', 0]].map(([icon, cls, text, t]) => ({ code: 'NMX-02', icon, cls, text, at: m(t) })) : [];
  return (NEET.state.log || []).concat(sample).filter(l => !code || l.code === code).sort((a, b) => b.at - a.at); };
NEET.mail = (to, template) => NEET.remember('mails', [{ to, template, at: Date.now() }, ...(NEET.state.mails || [])].slice(0, 60));

/* ---------------- uploaded files (kept in this browser) ---------------- */
NEET.files = (function () {
  const open = () => new Promise((ok, no) => { const r = indexedDB.open('testify', 1); r.onupgradeneeded = () => r.result.createObjectStore('files'); r.onsuccess = () => ok(r.result); r.onerror = () => no(r.error); });
  const run = (mode, f) => open().then(db => new Promise((ok, no) => { const t = db.transaction('files', mode), q = f(t.objectStore('files')); t.oncomplete = () => { db.close(); ok(q.result); }; t.onerror = t.onabort = () => { db.close(); no(t.error); }; }));
  return { put: (id, blob) => run('readwrite', s => s.put(blob, id)), get: id => run('readonly', s => s.get(id)), remove: id => run('readwrite', s => s.delete(id)) };
})();
/* Question PDFs: files in public/assets/pdf (NEET.pdfFolder, written by the Blade partial) + uploads from this browser */
NEET.pdfs = () => NEET.collection('pdfs', NEET.pdfFolder || [], 'id').all();
NEET.pdfStore = () => NEET.collection('pdfs', NEET.pdfFolder || [], 'id');
NEET.pdfUrl = async p => { if (p.url) return p.url; const f = await NEET.files.get(p.id); return f ? URL.createObjectURL(f) : null; };
NEET.bytes = n => n < 1048576 ? Math.max(1, Math.round(n / 1024)) + ' KB' : (n / 1048576).toFixed(1) + ' MB';
NEET.publish = code => { const e = NEET.saveExam(code, { status: 'Result Published', publishedAt: Date.now() });
  NEET.log(code, 'icon-megaphone', 'text-warning', `Dr. S. Ramya published the result of ${e.title}`); NEET.mail(`${NEET.sizes(e).all} students`, 'Result published');
  if (e.batches.includes('B02')) NEET.notify('student', 'icon-trophy', 'ico-gold', 'Result published', `Your marks for ${e.title} are ready.`); };
/* Settings kept by a form with data-keep, as a list of values */
NEET.kept = (name, i, other) => { const v = NEET.state['keep_' + name]; return v && v[i] !== undefined && v[i] !== '' ? v[i] : other; };

/* ---------------- question images ----------------
   A question keeps only the path, for example assets/question-images/circuit.png. The picture comes from that
   folder in public, or from this browser when the admin uploaded it on the Question Images page. */
NEET.imgDir = 'assets/question-images/';
NEET.imageStore = () => NEET.collection('images', NEET.imageFolder || [], 'path');
NEET.images = () => NEET.imageStore().all();
/* What was pasted in Excel (a path, a full link or a file name) -> the path, or null */
NEET.imgPath = v => { let n = String(v ?? '').trim().replace(/^["']+|["']+$/g, '').split(/[?#]/)[0].split(/[\\/]/).pop(); try { n = decodeURIComponent(n); } catch (e) { /* keep it as typed */ } n = n.trim(); return /^[\p{L}\p{M}\p{N}_ .()-]+\.(png|jpe?g|webp|gif)$/iu.test(n) ? NEET.imgDir + n : null; };
NEET.imgTag = path => `<q-img path="${String(path).replace(/[&<>"']/g, c => `&#${c.charCodeAt(0)};`)}"></q-img>`;
(function () {
  const urls = {}, saved = p => (NEET.state.c_images || {})[p];
  const inFolder = p => document.body.dataset.images + '/' + encodeURIComponent(p.slice(NEET.imgDir.length));
  /* Uploaded here -> object URL; deleted -> null; anything else is a file in the folder */
  NEET.imgUrl = async p => { const s = saved(p); if (s === null) return null; if (!s || !s.at) return inFolder(p); if (urls[p] && urls[p].at === s.at) return urls[p].url;
    const f = await NEET.files.get('img:' + p).catch(() => null); if (!f) return inFolder(p); urls[p] = { at: s.at, url: URL.createObjectURL(f) }; return urls[p].url; };
  customElements.define('q-img', class extends HTMLElement {
    async connectedCallback() {
      if (this.firstChild) return;
      const none = () => { this.innerHTML = '<span class="q-miss"><i class="icon-image-off"></i> Image not found</span>'; }, url = await NEET.imgUrl(this.getAttribute('path'));
      if (!url) return none();
      const i = new Image(); i.alt = 'Figure for the question'; i.onerror = none; i.src = url; this.replaceChildren(i);
    }
  });
})();
