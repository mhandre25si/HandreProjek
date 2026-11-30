<div id="modal" class="modal" hidden>
    <div class="modal-box" role="dialog" aria-modal="true" aria-labelledby="modal-judul">
        <div class="modal-ikon">!</div>
        <h3 id="modal-judul">Konfirmasi</h3>
        <p id="modal-teks"></p>
        <div class="modal-aksi">
            <button type="button" class="btn out" id="modal-batal">Kembali</button>
            <button type="button" class="btn solid" id="modal-ok">Ya, lanjutkan</button>
        </div>
    </div>
</div>

<script>
(function () {
    var m = document.getElementById('modal'),
        judul = document.getElementById('modal-judul'),
        teks = document.getElementById('modal-teks'),
        ok = document.getElementById('modal-ok'),
        batal = document.getElementById('modal-batal'),
        target = null, fokus = null;

    function buka(form) {
        target = form;
        fokus = document.activeElement;
        judul.textContent = form.dataset.judul || 'Konfirmasi';
        teks.textContent = form.dataset.konfirmasi;
        ok.textContent = form.dataset.ok || 'Ya, lanjutkan';
        m.hidden = false;
        document.body.classList.add('modal-buka');
        ok.focus();
    }

    function tutup() {
        m.hidden = true;
        document.body.classList.remove('modal-buka');
        target = null;
        if (fokus) fokus.focus();
    }

    document.addEventListener('submit', function (e) {
        var f = e.target;
        if (f.dataset && f.dataset.konfirmasi && !f.dataset.sudah) {
            e.preventDefault();
            buka(f);
        }
    });

    ok.addEventListener('click', function () {
        var f = target;
        if (!f) return;
        f.dataset.sudah = '1';
        m.hidden = true;
        document.body.classList.remove('modal-buka');
        f.submit();
    });

    batal.addEventListener('click', tutup);
    m.addEventListener('click', function (e) { if (e.target === m) tutup(); });
    document.addEventListener('keydown', function (e) { if (!m.hidden && e.key === 'Escape') tutup(); });
})();
</script>