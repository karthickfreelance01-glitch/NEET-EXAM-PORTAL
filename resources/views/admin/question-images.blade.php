@extends('layouts.admin')

@section('title', 'Question Images — TESTIFY Admin')
@section('page_title', 'Question Images')
@section('crumb', 'Question Bank')

@section('content')
<div class="page-head"><div><h4>Question images</h4><p>Upload an image, copy its path, and paste the path in your Excel sheet.</p></div><a href="{{ route('admin.questions.import') }}" class="btn btn-navy"><i class="icon-file-up me-1"></i> Import questions</a></div>
<div class="stepper"><div class="s active"><b>1</b> Upload image</div><div class="bar"></div><div class="s active"><b>2</b> Copy path</div><div class="bar"></div><div class="s active"><b>3</b> Paste in the question_image column</div><div class="bar"></div><div class="s active"><b>4</b> Import the Excel sheet</div></div>

<div class="card-x mb-4"><div class="card-x-body">
  <label class="upload-box d-block py-4" id="drop"><i class="icon-image-up fs-1 text-teal"></i><div class="fw-600 text-navy mt-2">Drop images here or click to choose</div><div class="small text-ink-3">PNG, JPG, WEBP or GIF. You can choose many together. Each image up to 5 MB</div><input type="file" class="d-none" id="file" accept="image/png,image/jpeg,image/webp,image/gif" multiple></label>
</div></div>

<div class="card-x">
  <div class="card-x-head"><div class="search-box"><i class="icon-search"></i><input class="form-control form-control-sm" id="q" placeholder="Search an image" aria-label="Search an image"></div><button class="btn btn-light-navy btn-sm" id="all"><i class="icon-clipboard-copy me-1"></i> Copy all paths</button></div>
  <div class="table-responsive"><table class="table table-x" id="tbl"><thead><tr><th>Image</th><th>Path for Excel</th><th>Used in</th><th class="text-end">Actions</th></tr></thead><tbody></tbody></table></div>
  <div class="card-x-body border-top d-flex justify-content-between align-items-center flex-wrap gap-2 py-3" id="pager"></div>
</div>

<div class="modal fade" id="mImg" tabindex="-1"><div class="modal-dialog modal-lg modal-dialog-centered"><div class="modal-content">
  <div class="modal-header"><h5 class="modal-title text-truncate" id="iT"></h5><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button></div>
  <div class="modal-body text-center" id="iB"></div>
  <div class="modal-footer"><button class="btn btn-gold" id="iC"><i class="icon-copy me-1"></i> Copy path</button></div>
</div></div></div>
@endsection

@push('scripts')
@include('partials.question-images')
<script src="{{ asset('assets/js/bank.js') }}?v={{ config('neet.version') }}"></script>
<script>
const $ = id => document.getElementById(id), find = p => NEET.images().find(x => x.path === p), used = p => NEET.questions.filter(q => q.image === p);

/* 1. Upload: the image gets a clean file name, which is its path */
const clean = n => { const dot = n.lastIndexOf('.'); return [n.slice(0, dot).normalize('NFC').replace(/[^\p{L}\p{M}\p{N}_-]+/gu, '-').replace(/^-+|-+$/g, '').slice(0, 80) || 'image', n.slice(dot + 1).toLowerCase()]; };
const opens = f => new Promise(ok => { const i = new Image(); i.onload = () => { URL.revokeObjectURL(i.src); ok(i.width > 0); }; i.onerror = () => { URL.revokeObjectURL(i.src); ok(false); }; i.src = URL.createObjectURL(f); });
async function add(files) {
  const add = {}, at = Date.now(), taken = new Set(NEET.images().map(x => x.path.toLowerCase()));
  for (const [i, f] of files.entries()) {
    if (!/\.(png|jpe?g|webp|gif)$/i.test(f.name) || !await opens(f)) { NEET.toast(`${NEET.esc(f.name)} is not a PNG, JPG, WEBP or GIF image.`, 'err'); continue; }
    if (f.size > 5242880) { NEET.toast(`${NEET.esc(f.name)} is larger than 5 MB.`, 'err'); continue; }
    const [base, ext] = clean(f.name); let n = 1, path = `${NEET.imgDir}${base}.${ext}`; while (taken.has(path.toLowerCase())) path = `${NEET.imgDir}${base}-${++n}.${ext}`;
    try { await NEET.files.put('img:' + path, f); } catch (e) { NEET.toast(`${NEET.esc(f.name)} could not be stored. The browser may be out of space.`, 'err'); continue; }
    taken.add(path.toLowerCase()); add[path] = { path, name: path.split('/').pop(), size: f.size, at: at - i };
  }
  $('file').value = ''; const n = Object.keys(add).length; if (!n) return;
  NEET.imageStore().merge(Object.fromEntries(Object.entries(add).reverse())); $('q').value = ''; draw();
  NEET.toast('Copy the path and paste it in your Excel sheet.', 'ok', `${n} image${n > 1 ? 's' : ''} uploaded`);
}
$('file').onchange = e => add([...e.target.files]);
['dragover', 'dragleave', 'drop'].forEach(t => $('drop').addEventListener(t, e => { e.preventDefault(); $('drop').classList.toggle('drag', t === 'dragover'); if (t === 'drop') add([...e.dataTransfer.files]); }));

/* 2. Copy the path */
async function copy(b) { if (!await NEET.copy(b.dataset.p)) return NEET.toast('The browser did not allow copying. Select the path and press Ctrl + C.', 'err'); const old = b.innerHTML; b.innerHTML = '<i class="icon-check me-1"></i> Copied'; setTimeout(() => b.innerHTML = old, 1500); }
const ACT = {
  copy,
  view: b => { const x = find(b.dataset.p); $('iT').textContent = x.name; $('iB').innerHTML = NEET.imgTag(x.path); $('iC').dataset.p = x.path; bootstrap.Modal.getOrCreateInstance($('mImg')).show(); },
  down: async b => { const u = await NEET.imgUrl(b.dataset.p); if (!u) return NEET.toast('This image is not stored in this browser. Upload it again.', 'err'); const a = document.createElement('a'); a.href = u; a.download = find(b.dataset.p).name; a.click(); },
  del: b => { const x = find(b.dataset.p), n = used(x.path).length; NEET.confirm({ title: 'Delete this image?', text: `<b>${NEET.esc(x.name)}</b>${n ? ` is used in ${n} question${n > 1 ? 's' : ''}. ${n > 1 ? 'They' : 'It'} will show without the image.` : ' is not used in any question.'}`, ok: 'Delete', cls: 'btn-danger', icon: 'icon-trash-2', iconCls: 'ico-rose' }, () => { NEET.imageStore().remove(x.path); NEET.files.remove('img:' + x.path).catch(() => {}); draw(); NEET.toast('Image deleted', 'err'); }); }
};
$('iC').onclick = e => copy(e.currentTarget);

const table = NEET.table({ body: '#tbl tbody', foot: '#pager', noun: 'images', empty: 'No image here.', row: x => { const p = NEET.esc(x.path), n = used(x.path).length; return `<tr>
  <td><div class="d-flex align-items-center gap-3"><button class="q-thumb" data-act="view" data-p="${p}" aria-label="View ${NEET.esc(x.name)}">${NEET.imgTag(x.path)}</button><div><div class="t-strong">${NEET.esc(x.name)}</div><small class="text-ink-3">${NEET.bytes(x.size)}${x.at ? ', ' + NEET.ago(x.at).toLowerCase() : ''}</small></div></div></td>
  <td><div class="d-flex align-items-center gap-2"><code class="img-path">${p}</code><button class="btn btn-gold btn-sm text-nowrap" data-act="copy" data-p="${p}"><i class="icon-copy me-1"></i> Copy path</button></div></td>
  <td class="text-nowrap">${n ? `${n} question${n > 1 ? 's' : ''}` : '<span class="text-ink-3">Not used</span>'}</td>
  <td><div class="d-flex gap-1 justify-content-end">${[['view', 'icon-eye', 'View'], ['down', 'icon-download', 'Download'], ['del', 'icon-trash-2 text-danger', 'Delete']].map(([a, i, t]) => `<button class="btn btn-ghost btn-icon btn-sm" data-act="${a}" data-p="${p}" title="${t}"><i class="${i}"></i></button>`).join('')}</div></td></tr>`; },
  after: () => $('tbl').querySelectorAll('[data-act]').forEach(b => b.onclick = () => ACT[b.dataset.act](b)) });
const list = () => { const t = $('q').value.trim().toLowerCase(); return NEET.images().filter(x => !t || x.name.toLowerCase().includes(t)); };
const draw = () => table.show(list(), true);
$('all').onclick = async () => { const l = list(); if (!l.length) return; await NEET.copy(l.map(x => x.path).join('\r\n')) ? NEET.toast('Paste in Excel: each path goes in its own row.', 'ok', `${l.length} path${l.length > 1 ? 's' : ''} copied`) : NEET.toast('The browser did not allow copying.', 'err'); };
$('q').oninput = () => table.show(list()); document.addEventListener('neet:ready', draw); document.addEventListener('neet:state', draw);
</script>
@endpush
