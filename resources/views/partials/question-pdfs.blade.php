{{-- Every PDF file in public/assets/pdf is a question PDF. Copy a file there and all students see it.
     The number at the start of the file name sets the order; the subject is read from the name. --}}
@php
    $pdfs = collect(glob(public_path('assets/pdf/*.pdf')) ?: [])->map(function ($path) {
        $file = basename($path);
        $name = trim(str_replace(['-', '_'], ' ', preg_replace('/^\d+[\s._-]*/', '', pathinfo($file, PATHINFO_FILENAME)))) ?: $file;
        $has  = fn (...$words) => (bool) preg_match('/'.implode('|', $words).'/i', $name);

        return [
            'id'    => $file,
            'title' => $name,
            'sub'   => $has('physics') ? 'Physics' : ($has('chemistry') ? 'Chemistry' : ($has('biology', 'botany', 'zoology') ? 'Biology' : 'All subjects')),
            'size'  => filesize($path),
            'url'   => asset('assets/pdf/'.rawurlencode($file)),
        ];
    })->values();
@endphp
<script>NEET.pdfFolder = @json($pdfs);</script>

<div class="modal fade" id="mPdf" tabindex="-1"><div class="modal-dialog modal-xl modal-dialog-centered"><div class="modal-content">
  <div class="modal-header"><h5 class="modal-title text-truncate" id="pdfT"></h5><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button></div>
  <iframe id="pdfV" title="PDF" style="width:100%;height:72vh;border:0;background:#E4EBF5"></iframe>
  <div class="modal-footer"><a class="btn btn-ghost" id="pdfN" target="_blank" rel="noopener"><i class="icon-external-link me-1"></i> Open in a new tab</a><button class="btn btn-gold" id="pdfD"><i class="icon-download me-1"></i> Download</button></div>
</div></div></div>
<script>
/* View on the page on a computer; phones and tablets open the PDF in their own viewer */
NEET.pdfOpen = async id => {
  const p = NEET.pdfs().find(x => x.id === id), small = innerWidth < 992, tab = small ? window.open('', '_blank') : null, url = await NEET.pdfUrl(p).catch(() => null);
  if (!url) { tab && tab.close(); return NEET.toast('This file is not stored in this browser. Upload it again.', 'err'); }
  if (small) { if (tab) tab.location.href = url; else location.href = url; return; }
  document.getElementById('pdfT').textContent = p.title; document.getElementById('pdfV').src = url; document.getElementById('pdfN').href = url; document.getElementById('pdfD').onclick = () => NEET.pdfDownload(id);
  bootstrap.Modal.getOrCreateInstance(document.getElementById('mPdf')).show();
};
NEET.pdfDownload = async id => {
  const p = NEET.pdfs().find(x => x.id === id), url = await NEET.pdfUrl(p).catch(() => null);
  if (!url) return NEET.toast('This file is not stored in this browser. Upload it again.', 'err');
  const a = document.createElement('a'); a.href = url; a.download = p.title.replace(/[\\/:*?"<>|]/g, ' ') + '.pdf'; a.click(); NEET.toast(NEET.esc(p.title) + ' is downloading');
};
document.getElementById('mPdf').addEventListener('hidden.bs.modal', () => document.getElementById('pdfV').src = 'about:blank');
</script>
