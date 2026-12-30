/* Link GDOC: pohon Judul > Sub Judul > Link, kartu link, dan pop up tambah / edit (data dari app/Views/LinkGdoc/index.php) */
(function () {
    'use strict';
    var D = window.GDOC_DATA;
    var $ = function (id) { return document.getElementById(id); };
    var esc = function (s) {
        return String(s == null ? '' : s).replace(/[&<>"']/g, function (c) {
            return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c];
        });
    };
    var cari = function (daftar, id) { return daftar.find(function (x) { return x.id === +id; }); };
    var judulDari = function (id) { return cari(D.judul, id); };
    var subDari = function (id) { return cari(D.sub, id); };
    var anakSub = function (judulId, induk) { return D.sub.filter(function (s) { return s.judul_id === judulId && s.parent_id === (induk || 0); }); };
    var linkDi = function (judulId, subId) { return D.link.filter(function (l) { return l.judul_id === judulId && l.subjudul_id === (subId || 0); }); };

    function turunan(id) {
        var semua = [id];
        for (var i = 0; i < semua.length; i++) {
            D.sub.forEach(function (s) { if (s.parent_id === semua[i] && semua.indexOf(s.id) < 0) semua.push(s.id); });
        }
        return semua;
    }

    function jalurSub(id) {
        var nama = [], lihat = {};
        for (var s = subDari(id); s && !lihat[s.id]; s = subDari(s.parent_id)) { lihat[s.id] = 1; nama.unshift(s.sub_judul); }
        return nama;
    }

    // ---- kelompok teratas: publik (Administrator), data sendiri, lalu akun lain (hanya dikirim server ke Administrator) ----
    var GRUP = [];
    D.judul.forEach(function (j) {
        var g = GRUP.find(function (x) { return x.kunci === j.grup; });
        if (!g) GRUP.push(g = { kunci: j.grup, publik: j.publik, nama: j.publik ? 'Dari Administrator' : (j.grup === D.saya ? 'Data Saya' : j.pemilik), judul: [] });
        g.judul.push(j);
    });
    var urut = function (g) { return g.kunci === D.saya ? 0 : g.publik ? 1 : 2; };
    GRUP.sort(function (a, b) { return urut(a) - urut(b) || a.nama.localeCompare(b.nama); });

    // ---- jenis dokumen dari alamat link ----
    function jenis(link) {
        var u;
        try { u = new URL(link); } catch (e) { return ['ti-link', '#64748b', link]; }
        var h = u.hostname, p = u.pathname;
        if (h === 'docs.google.com') {
            if (p.indexOf('/spreadsheets') === 0) return ['ti-file-spreadsheet', '#10b981', 'Google Sheets'];
            if (p.indexOf('/presentation') === 0) return ['ti-presentation', '#f59e0b', 'Google Slides'];
            if (p.indexOf('/forms') === 0) return ['ti-forms', '#8b5cf6', 'Google Forms'];
            if (p.indexOf('/document') === 0) return ['ti-file-text', '#2f6bff', 'Google Docs'];
        }
        if (h === 'forms.gle') return ['ti-forms', '#8b5cf6', 'Google Forms'];
        if (h === 'drive.google.com') return ['ti-brand-google-drive', '#06b6d4', 'Google Drive'];
        return ['ti-link', '#64748b', h];
    }

    // ================= POHON =================
    var PILIH = { jenis: 'semua', id: null };
    var BUKA = {};

    function item(kelas, pilih, id, ikon, nama, jml, caret) {
        var aktif = PILIH.jenis === pilih && String(PILIH.id) === String(id);
        return '<a role="button" tabindex="0" class="gd-item ' + kelas + (aktif ? ' is-aktif' : '') + '" data-pilih="' + pilih + '" data-id="' + esc(id) + '" title="' + esc(nama) + '">' +
            (caret ? '<i class="ti ti-chevron-right gd-caret"></i>' : '') + '<i class="ti ' + ikon + '"></i><span>' + esc(nama) + '</span>' + (jml == null ? '' : '<em>' + jml + '</em>') + '</a>';
    }

    function grup(kunci, kepala, isi) {
        return '<div class="gd-grup' + (BUKA[kunci] ? ' is-buka' : '') + '" data-kunci="' + esc(kunci) + '">' + kepala + '<div class="gd-anak">' + (isi || '<div class="gd-kosong">Belum ada isi</div>') + '</div></div>';
    }

    function pohon(q) {
        var cocok = function (s) { return !q || s.toLowerCase().indexOf(q) >= 0; };
        var daun = function (l) { return item('gd-link', 'link', l.id, 'ti-file-text', l.nama); };
        // tampil = induknya sudah cocok, jadi semua isinya ikut ditampilkan
        function isi(judulId, subId, tampil) {
            return anakSub(judulId, subId).map(function (s) {
                var c = tampil || cocok(s.sub_judul), dalam = isi(judulId, s.id, c);
                if (!c && !dalam) return '';
                var t = turunan(s.id), n = D.link.filter(function (l) { return t.indexOf(l.subjudul_id) >= 0; }).length;
                return grup('sub' + s.id, item('gd-folder', 'sub', s.id, 'ti-folder', s.sub_judul, n, true), dalam);
            }).join('') + linkDi(judulId, subId).filter(function (l) { return tampil || cocok(l.nama + ' ' + l.link); }).map(daun).join('');
        }
        var html = GRUP.map(function (g) {
            var dalam = g.judul.map(function (j) {
                var c = cocok(j.judul) || (q && cocok(g.nama)), x = isi(j.id, 0, c);
                if (!c && !x) return '';
                var n = D.link.filter(function (l) { return l.judul_id === j.id; }).length;
                return grup('judul' + j.id, item('gd-folder', 'judul', j.id, 'ti-folder', j.judul, n, true), x);
            }).join('');
            return dalam ? grup('grup' + g.kunci, item('gd-pt', 'grup', g.kunci, g.publik ? 'ti-world' : 'ti-user-circle', g.nama, g.judul.length, true), dalam) : '';
        }).join('');
        $('gdPohon').innerHTML = html || '<div class="gd-kosong">' + (q ? 'Tidak ada yang cocok.' : 'Belum ada judul.') + '</div>';
        if (q) $('gdPohon').querySelectorAll('.gd-grup').forEach(function (g) { g.classList.add('is-buka'); });
    }

    // ================= PANEL KANAN =================
    function kartu(l) {
        var k = jenis(l.link), j = judulDari(l.judul_id);
        return '<div class="gdk-card' + (l.gambar ? ' is-foto' : '') + '" style="--gd-c:' + k[1] + '">' +
            (l.gambar ? '<img class="gdk-foto" src="' + esc(l.gambar) + '" alt="" loading="lazy" draggable="false">' : '') + '<div class="gdk-card-head"><span class="gdk-ic"><i class="ti ' + k[0] + '"></i></span>' +
            '<div class="min-w-0 flex-1"><div class="gdk-title">' + esc(l.nama) + '</div><div class="gdk-host" title="' + esc(l.link) + '"><i class="ti ti-link"></i> ' + esc(k[2]) + '</div></div>' +
            (j.ubah ? '<div class="gdk-actions"><button type="button" class="gdk-act" data-edit="link" data-id="' + l.id + '" title="Edit" aria-label="Edit"><i class="ti ti-edit"></i></button>' +
                '<button type="button" class="gdk-act is-del" data-hapus="link" data-id="' + l.id + '" title="Hapus" aria-label="Hapus"><i class="ti ti-trash"></i></button></div>' : '') + '</div>' +
            '<div class="gdk-tempat"><i class="ti ti-folder"></i> ' + esc([j.judul].concat(jalurSub(l.subjudul_id)).join(' › ')) + '</div>' +
            '<p class="gdk-desc">' + esc(l.keterangan || 'Tidak ada keterangan.') + '</p>' +
            '<a href="' + esc(l.link) + '" target="_blank" rel="noopener noreferrer" class="gdk-open" data-no-loader><i class="ti ti-external-link"></i> Buka Link</a></div>';
    }

    function barisFolder(pilih, id, nama, n) {
        return '<button type="button" class="gd-card-row" data-pilih="' + pilih + '" data-id="' + id + '"><span class="flex items-center gap-2 min-w-0"><i class="ti ti-folder text-amber-500"></i> <b class="truncate">' + esc(nama) + '</b></span><span class="gd-tanda">' + n + ' link</span></button>';
    }

    function panel(q) {
        var folder = '', links = [], nama = 'Semua Link', jejak = '', alat = '', j = null, id = +PILIH.id;
        var jml = function (f) { return D.link.filter(f).length; };
        if (q) {
            nama = 'Hasil pencarian';
            links = D.link.filter(function (l) {
                var jd = judulDari(l.judul_id);
                return (l.nama + ' ' + l.link + ' ' + l.keterangan + ' ' + jd.judul + ' ' + jalurSub(l.subjudul_id).join(' ') + ' ' + jd.pemilik).toLowerCase().indexOf(q) >= 0;
            });
        } else if (PILIH.jenis === 'grup') {
            var g = GRUP.find(function (x) { return x.kunci === PILIH.id; });
            nama = g.nama;
            folder = g.judul.map(function (x) { return barisFolder('judul', x.id, x.judul, jml(function (l) { return l.judul_id === x.id; })); }).join('');
        } else if (PILIH.jenis === 'judul' || PILIH.jenis === 'sub') {
            var s = PILIH.jenis === 'sub' ? subDari(id) : null;
            j = judulDari(s ? s.judul_id : id);
            nama = s ? s.sub_judul : j.judul;
            jejak = s ? [j.judul].concat(jalurSub(s.parent_id)).join(' › ') : '';
            folder = anakSub(j.id, s ? s.id : 0).map(function (x) {
                var t = turunan(x.id);
                return barisFolder('sub', x.id, x.sub_judul, jml(function (l) { return t.indexOf(l.subjudul_id) >= 0; }));
            }).join('');
            links = linkDi(j.id, s ? s.id : 0);
            if (j.ubah) {
                var jns = s ? 'subjudul' : 'judul';
                alat = '<button type="button" class="gdk-act" data-edit="' + jns + '" data-id="' + id + '" title="Edit ' + (s ? 'Sub Judul' : 'Judul') + '" aria-label="Edit"><i class="ti ti-edit"></i></button>' +
                    '<button type="button" class="gdk-act is-del" data-hapus="' + jns + '" data-id="' + id + '" title="Hapus ' + (s ? 'Sub Judul' : 'Judul') + '" aria-label="Hapus"><i class="ti ti-trash"></i></button>';
            }
        } else if (PILIH.jenis === 'link') {
            links = [cari(D.link, id)];
            j = judulDari(links[0].judul_id);
            nama = links[0].nama;
            jejak = [j.judul].concat(jalurSub(links[0].subjudul_id)).join(' › ');
        } else {
            links = D.link;
        }
        var tanda = !j ? '' : j.publik ? '<span class="gd-tanda is-publik"><i class="ti ti-world"></i> Publik</span>'
            : '<span class="gd-tanda"><i class="ti ti-lock"></i> ' + (j.grup === D.saya ? 'Pribadi' : 'Milik ' + esc(j.pemilik)) + '</span>';
        var html = '<div class="gd-head"><div class="min-w-0"><h2>' + esc(nama) + '</h2>' + (jejak ? '<div class="gd-jejak">' + esc(jejak) + '</div>' : '') + '</div>' +
            '<div class="gd-alat">' + tanda + (PILIH.jenis === 'grup' && !q ? '' : '<span class="gdk-total">' + links.length + ' link</span>') + alat + '</div></div>';
        if (folder) html += '<div class="gd-card-list gd-sub">' + folder + '</div>';
        if (links.length) html += '<div class="gdk-grid">' + links.map(kartu).join('') + '</div>';
        else if (!folder) {
            var info = q ? ['Tidak ada link yang cocok', 'Coba kata kunci lain.']
                : !D.judul.length ? ['Belum ada data', 'Mulai dengan Tambah Judul, lalu isi link di dalamnya.']
                : j && !j.ubah ? ['Belum ada link di sini', 'Administrator belum mengisi bagian ini.']
                : ['Belum ada link di sini', 'Klik Tambah Link untuk mengisinya.'];
            html += '<div class="gdk-empty"><span class="gdk-empty-ic"><i class="ti ti-brand-google-drive"></i></span><div class="font-bold text-lg">' + info[0] + '</div><p class="text-sm mt-1">' + info[1] + '</p></div>';
        }
        $('gdIsi').innerHTML = html;
    }

    function gambar() {
        var q = $('gdCari').value.trim().toLowerCase();
        pohon(q);
        panel(q);
    }

    function bukaInduk(judulId, subId) {
        var j = judulDari(judulId);
        BUKA['grup' + j.grup] = BUKA['judul' + j.id] = true;
        for (var s = subDari(subId), n = 0; s && n < 200; s = subDari(s.parent_id), n++) BUKA['sub' + s.id] = true;
    }

    function pilih(jns, id) {
        PILIH = { jenis: jns, id: id };
        if (jns === 'grup') BUKA['grup' + id] = true;
        if (jns === 'judul') bukaInduk(+id, 0);
        if (jns === 'sub') bukaInduk(subDari(id).judul_id, +id);
        if (jns === 'link') { var l = cari(D.link, id); bukaInduk(l.judul_id, l.subjudul_id); }
        $('gdCari').value = '';
        gambar();
    }

    // ================= POP UP =================
    var bukaModal = function (id) { $(id).classList.remove('hidden'); };
    var tutup = function (el) { el.classList.add('hidden'); };

    function siapkan(modal, nama, edit, id) {
        var f = $(modal).querySelector('form');
        f.reset();
        f.elements.id.value = edit ? id : '';
        if (f.elements.hapus_gambar) f.elements.hapus_gambar.value = '';
        f.action = f.dataset.url + (edit ? '/update' : '/save');
        $(modal).querySelector('[data-kepala]').textContent = (edit ? 'Edit ' : 'Tambah ') + nama;
        return f;
    }

    // saat edit hanya judul dari pemilik yang sama (server juga menolak pindah ke pemilik lain)
    function opsiJudul(sel, terpilih, asal) {
        var a = asal ? judulDari(asal) : null;
        sel.innerHTML = '<option value="">-- Pilih Judul --</option>' + GRUP.map(function (g) {
            var d = g.judul.filter(function (j) { return j.ubah && (!a || j.grup === a.grup); });
            return d.length ? '<optgroup label="' + esc(g.nama) + '">' + d.map(function (j) { return '<option value="' + j.id + '">' + esc(j.judul) + '</option>'; }).join('') + '</optgroup>' : '';
        }).join('');
        sel.value = terpilih || '';
        if (sel.selectedIndex < 0) sel.value = '';
    }

    function opsiSub(sel, judulId, terpilih, kosong, larang) {
        var html = '<option value="">' + (judulId ? kosong : '-- Pilih Judul dulu --') + '</option>';
        (function jalan(induk, dalam) {
            anakSub(+judulId, induk).forEach(function (s) {
                if (larang && larang.indexOf(s.id) >= 0) return;
                html += '<option value="' + s.id + '">' + '\u00a0\u00a0\u00a0\u00a0'.repeat(dalam) + (dalam ? '└ ' : '') + esc(s.sub_judul) + '</option>';
                jalan(s.id, dalam + 1);
            });
        })(0, 0);
        sel.innerHTML = html;
        sel.value = terpilih || '';
        if (sel.selectedIndex < 0) sel.value = '';
    }

    function adaJudul() {
        if (D.judul.some(function (j) { return j.ubah; })) return true;
        Swal.fire({ icon: 'info', title: 'Buat Judul Dulu', text: 'Sub Judul dan Link disimpan di dalam Judul. Buat satu Judul dulu.', confirmButtonColor: '#185a82' }).then(function () { formJudul(); });
        return false;
    }

    // tempat yang sedang dibuka, untuk isian awal form tambah
    function tempatAktif() {
        var j = 0, s = 0;
        if (PILIH.jenis === 'judul') j = +PILIH.id;
        if (PILIH.jenis === 'sub') { s = +PILIH.id; j = subDari(s).judul_id; }
        if (PILIH.jenis === 'link') { var l = cari(D.link, PILIH.id); j = l.judul_id; s = l.subjudul_id; }
        return j && judulDari(j).ubah ? { judul_id: j, sub: s } : { judul_id: 0, sub: 0 };
    }

    function formJudul(d) {
        d = d || {};
        var f = siapkan('modal_judul', 'Judul', !!+d.id, d.id);
        f.elements.judul.value = d.judul || '';
        bukaModal('modal_judul');
        setTimeout(function () { f.elements.judul.focus(); }, 50);
    }

    function formSub(d) {
        if (!adaJudul()) return;
        var t = tempatAktif();
        d = d || { judul_id: t.judul_id, parent_id: t.sub };
        var f = siapkan('modal_subjudul', 'Sub Judul', !!+d.id, d.id), lama = +d.id ? subDari(d.id) : null;
        var larang = lama ? turunan(lama.id) : null;
        opsiJudul(f.elements.judul_id, d.judul_id, lama && lama.judul_id);
        opsiSub(f.elements.parent_id, f.elements.judul_id.value, d.parent_id, '-- Langsung di bawah Judul --', larang);
        f.elements.judul_id.onchange = function () { opsiSub(f.elements.parent_id, this.value, '', '-- Langsung di bawah Judul --', larang); };
        f.elements.sub_judul.value = d.sub_judul || '';
        bukaModal('modal_subjudul');
    }

    var NO = 0;

    function tambahBaris(b, edit) {
        b = b || {};
        var n = ++NO, el = document.createElement('div');
        el.className = 'gd-baris';
        el.innerHTML = '<div class="gd-baris-atas"><span data-no></span>' + (edit ? '' : '<button type="button" data-buang><i class="ti ti-trash"></i> Hapus baris</button>') + '</div>' +
            '<div class="rf-group"><label class="rf-label" for="gl_n' + n + '">Nama <span class="req">*</span></label><input class="rf-input" id="gl_n' + n + '" name="nama[]" maxlength="150" required placeholder="Contoh: Notulen Meeting"></div>' +
            '<div class="rf-group"><label class="rf-label" for="gl_l' + n + '">Link <span class="req">*</span></label><input class="rf-input" id="gl_l' + n + '" name="link[]" maxlength="2000" required placeholder="https://docs.google.com/document/d/..."></div>' +
            '<div class="rf-group"><label class="rf-label" for="gl_k' + n + '">Keterangan</label><textarea class="rf-input" id="gl_k' + n + '" name="keterangan[]" rows="2" maxlength="5000" placeholder="Masukkan keterangan"></textarea></div>' +
            '<div class="rf-group"><span class="rf-label">Foto latar kartu</span><div class="gd-foto">' +
            '<label class="gd-foto-pilih" for="gl_g' + n + '"><img alt="" hidden><span><i class="ti ti-photo-plus"></i> Pilih foto</span></label>' +
            '<input type="file" id="gl_g' + n + '" name="gambar[]" accept="image/jpeg,image/png,image/webp,image/gif" data-foto>' +
            '<button type="button" class="gd-foto-buang" data-buang-foto hidden><i class="ti ti-trash"></i> Hapus foto</button></div>' +
            '<div class="rf-hint">Opsional. JPG, PNG, WEBP, atau GIF, maksimal 10 MB.</div></div>';
        var isi = el.querySelectorAll('.rf-input');
        isi[0].value = b.nama || '';
        isi[1].value = b.link || '';
        isi[2].value = b.keterangan || '';
        el.dataset.asal = b.gambar || ''; // foto yang sudah tersimpan di server
        tampilFoto(el, b.gambar);
        $('gdBaris').appendChild(el);
        nomori();
        return isi[0];
    }

    // ---- foto latar kartu ----
    function tampilFoto(baris, url) {
        var img = baris.querySelector('.gd-foto img');
        img.hidden = !url;
        if (url) img.src = url; else img.removeAttribute('src');
        baris.querySelector('.gd-foto-pilih').classList.toggle('is-isi', !!url);
        baris.querySelector('.gd-foto-pilih span').innerHTML = '<i class="ti ti-photo-plus"></i> ' + (url ? 'Ganti foto' : 'Pilih foto');
        baris.querySelector('[data-buang-foto]').hidden = !url;
    }

    // Dikecilkan di browser dulu supaya unggahan ringan; bila browser tidak bisa, berkas aslinya yang dikirim
    function kecilkan(file) {
        return createImageBitmap(file).then(function (g) {
            var s = Math.min(1, 1200 / g.width), c = document.createElement('canvas');
            c.width = Math.max(1, Math.round(g.width * s));
            c.height = Math.max(1, Math.round(g.height * s));
            var x = c.getContext('2d');
            x.fillStyle = '#fff';
            x.fillRect(0, 0, c.width, c.height);
            x.drawImage(g, 0, 0, c.width, c.height);
            return new Promise(function (ok) { c.toBlob(ok, 'image/jpeg', .9); });
        }).then(function (b) { return b && b.size < file.size ? new File([b], 'foto.jpg', { type: 'image/jpeg' }) : file; });
    }

    function pilihFoto(input) {
        var file = input.files[0], baris = input.closest('.gd-baris'), kirim = input.form.querySelector('[type=submit]');
        if (!file) return tampilFoto(baris, baris.dataset.asal);
        var tolak = function (teks) {
            input.value = '';
            tampilFoto(baris, baris.dataset.asal);
            Swal.fire({ icon: 'warning', title: 'Foto Tidak Bisa Dipakai', text: teks, confirmButtonColor: '#185a82' });
        };
        var terisi = Array.prototype.filter.call(input.form.querySelectorAll('[data-foto]'), function (x) { return x.files.length; }).length;
        if (terisi > 20) return tolak('Maksimal 20 foto sekali simpan. Simpan dulu, lalu tambahkan sisanya.');
        kirim.disabled = true;
        kecilkan(file).then(function (f) {
            if (input.files[0] !== file) return;
            if (f.size > 10485760) return tolak('Foto terlalu besar, maksimal 10 MB.');
            if (f !== file) { var d = new DataTransfer(); d.items.add(f); input.files = d.files; }
            input.form.elements.hapus_gambar.value = '';
            var r = new FileReader();
            r.onload = function () { tampilFoto(baris, r.result); };
            r.readAsDataURL(f);
        }).catch(function () { tolak('Berkas ini bukan gambar atau rusak. Pakai JPG, PNG, WEBP, atau GIF.'); })
            .then(function () { kirim.disabled = false; });
    }

    // ---- efek love & bunga saat kartu dipencet ----
    var EFEK = [['❤️', '💖', '💕', '💗', '💘'], ['🌸', '🌺', '🌷', '🌹', '🌻', '💐'], ['💖', '🌸', '✨', '🌷', '💕', '🌼'], ['🌸', '🍃', '🌼', '🦋']];
    var TANPA_GERAK = window.matchMedia('(prefers-reduced-motion: reduce)');
    var acak = function (a, b) { return a + Math.random() * (b - a); };

    function taburkan(x, y) {
        if (TANPA_GERAK.matches || !document.body.animate) return;
        var lapis = document.createElement('div'), isi = EFEK[Math.floor(Math.random() * EFEK.length)], lama = 0;
        lapis.className = 'gd-efek';
        lapis.setAttribute('aria-hidden', 'true');
        document.body.appendChild(lapis);
        for (var i = 0; i < 24; i++) {
            var b = document.createElement('span'), arah = acak(0, Math.PI * 2), jauh = acak(50, 170), durasi = acak(1100, 1900);
            var dx = Math.cos(arah) * jauh, dy = Math.sin(arah) * jauh - 60, putar = acak(-200, 200), besar = acak(.7, 1.5);
            b.textContent = isi[i % isi.length];
            b.style.left = x + 'px';
            b.style.top = y + 'px';
            lapis.appendChild(b);
            // menyebar dari titik yang dipencet, lalu melayang turun
            b.animate([
                { transform: 'translate(-50%,-50%) scale(0)', opacity: 1 },
                { transform: 'translate(calc(-50% + ' + dx + 'px),calc(-50% + ' + dy + 'px)) rotate(' + putar / 2 + 'deg) scale(' + besar + ')', opacity: 1, offset: .35 },
                { transform: 'translate(calc(-50% + ' + dx * 1.3 + 'px),calc(-50% + ' + (dy + acak(90, 190)) + 'px)) rotate(' + putar + 'deg) scale(' + besar * .8 + ')', opacity: 0 }
            ], { duration: durasi, easing: 'cubic-bezier(.2,.7,.4,1)', fill: 'forwards' });
            lama = Math.max(lama, durasi);
        }
        setTimeout(function () { lapis.remove(); }, lama);
    }

    function pencetKartu(e, kartu) {
        var buka = e.target.closest('.gdk-open'), r = (buka || kartu).getBoundingClientRect();
        // lewat keyboard tidak ada titik klik: pakai tengahnya
        if (e.detail) taburkan(e.clientX, e.clientY); else taburkan(r.left + r.width / 2, r.top + r.height / 2);
        // tab baru menutupi halaman ini, jadi link dibuka sebentar kemudian supaya efeknya sempat terlihat
        if (!buka || TANPA_GERAK.matches || e.ctrlKey || e.metaKey || e.shiftKey || e.altKey) return;
        e.preventDefault();
        if (buka.dataset.tunggu) return;
        buka.dataset.tunggu = '1';
        setTimeout(function () {
            delete buka.dataset.tunggu;
            window.open(buka.href, '_blank', 'noopener,noreferrer');
        }, 600);
    }

    function nomori() {
        var semua = $('gdBaris').children;
        Array.prototype.forEach.call(semua, function (el, i) {
            el.querySelector('[data-no]').textContent = semua.length > 1 ? 'Link ' + (i + 1) : 'Link';
            var b = el.querySelector('[data-buang]');
            if (b) b.style.display = semua.length > 1 ? '' : 'none';
        });
        $('gdTambahBaris').disabled = semua.length >= 50;
    }

    function formLink(d) {
        if (!adaJudul()) return;
        var t = tempatAktif();
        d = d || { judul_id: t.judul_id, subjudul_id: t.sub };
        var edit = !!+d.id, lama = edit ? cari(D.link, d.id) : null;
        var f = siapkan('modal_link', 'Link', edit, d.id);
        opsiJudul(f.elements.judul_id, d.judul_id, lama && lama.judul_id);
        opsiSub(f.elements.subjudul_id, f.elements.judul_id.value, d.subjudul_id, '-- Tanpa Sub Judul --');
        f.elements.judul_id.onchange = function () { opsiSub(f.elements.subjudul_id, this.value, '', '-- Tanpa Sub Judul --'); };
        $('gdBaris').innerHTML = '';
        (d.baris && d.baris.length ? d.baris : [d]).forEach(function (b) { tambahBaris(b, edit); });
        $('gdTambahBaris').style.display = edit ? 'none' : '';
        bukaModal('modal_link');
    }

    function hapus(jns, id) {
        var x = jns === 'judul' ? judulDari(id) : jns === 'subjudul' ? subDari(id) : cari(D.link, id);
        var label = { judul: 'Judul', subjudul: 'Sub Judul', link: 'Link' }[jns];
        Swal.fire({
            title: 'Hapus ' + label + '?', text: '"' + (x.judul || x.sub_judul || x.nama) + '" akan dihapus dan tidak dapat dikembalikan.', icon: 'warning',
            showCancelButton: true, confirmButtonColor: '#dc2626', cancelButtonColor: '#6b7280', confirmButtonText: 'Ya, Hapus!', cancelButtonText: 'Batal'
        }).then(function (r) {
            if (!r.isConfirmed) return;
            var f = $('gdHapus');
            f.action = D.url + '/' + jns + '/delete/' + id;
            f.submit();
        });
    }

    // ================= KEJADIAN =================
    document.addEventListener('click', function (e) {
        var el;
        if ((el = e.target.closest('[data-tutup]'))) return tutup(el.closest('.fixed'));
        if ((el = e.target.closest('[data-buang-foto]'))) {
            var br = el.closest('.gd-baris');
            br.querySelector('[data-foto]').value = '';
            br.dataset.asal = '';
            br.closest('form').elements.hapus_gambar.value = '1';
            return tampilFoto(br, '');
        }
        if ((el = e.target.closest('[data-buang]'))) { el.closest('.gd-baris').remove(); return nomori(); }
        if ((el = e.target.closest('[data-edit]'))) {
            var id = +el.dataset.id;
            if (el.dataset.edit === 'judul') return formJudul(judulDari(id));
            if (el.dataset.edit === 'subjudul') return formSub(subDari(id));
            return formLink(cari(D.link, id));
        }
        if ((el = e.target.closest('[data-hapus]'))) return hapus(el.dataset.hapus, +el.dataset.id);
        if ((el = e.target.closest('[data-pilih]'))) {
            var g = el.closest('.gd-grup'), kunci = g && el.parentNode === g ? g.dataset.kunci : null;
            var sama = PILIH.jenis === el.dataset.pilih && String(PILIH.id) === el.dataset.id;
            // klik panah, atau klik lagi yang sedang dipilih: hanya buka / tutup cabangnya
            if (kunci && (e.target.closest('.gd-caret') || sama)) {
                BUKA[kunci] = !g.classList.contains('is-buka');
                g.classList.toggle('is-buka', BUKA[kunci]);
                return;
            }
            return pilih(el.dataset.pilih, el.dataset.id);
        }
        if ((el = e.target.closest('.gdk-card'))) pencetKartu(e, el);
    });
    document.addEventListener('change', function (e) { if (e.target.matches('[data-foto]')) pilihFoto(e.target); });
    // foto gagal dimuat: kartu kembali ke tampilan biasa
    document.addEventListener('error', function (e) {
        if (!e.target.matches || !e.target.matches('.gdk-foto')) return;
        e.target.closest('.gdk-card').classList.remove('is-foto');
        e.target.remove();
    }, true);
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && !Swal.isVisible()) ['modal_judul', 'modal_subjudul', 'modal_link'].forEach(function (m) { tutup($(m)); });
        if ((e.key === 'Enter' || e.key === ' ') && e.target.matches('.gd-item')) { e.preventDefault(); e.target.click(); }
    });
    $('gdCari').addEventListener('input', gambar);
    $('gdTambahBaris').addEventListener('click', function () { tambahBaris().focus(); });

    window.GDOC = { judul: function () { formJudul(); }, sub: function () { formSub(); }, link: function () { formLink(); } };

    // ================= AWAL =================
    GRUP.forEach(function (g) { BUKA['grup' + g.kunci] = GRUP.length <= 3 || g.kunci === D.saya; });
    var u = new URLSearchParams(location.search);
    if (subDari(u.get('sub'))) pilih('sub', u.get('sub'));
    else if (judulDari(u.get('judul'))) pilih('judul', u.get('judul'));
    else gambar();

    // gagal disimpan: buka lagi pop up dengan isian tadi, lalu tampilkan alasannya
    if (D.popup && D.isian) {
        var i = D.isian;
        if (D.popup === 'judul') formJudul(i);
        if (D.popup === 'subjudul') formSub(i);
        if (D.popup === 'link') {
            // foto yang baru dipilih tidak bisa dikembalikan browser; saat edit, foto yang tersimpan tetap ditampilkan
            var asal = +i.id ? cari(D.link, i.id) : null;
            i.baris = (i.nama || []).map(function (n, x) { return { nama: n, link: (i.link || [])[x], keterangan: (i.keterangan || [])[x], gambar: asal && asal.gambar }; });
            formLink(i);
        }
    }
    if (D.error) Swal.fire({ icon: 'warning', title: D.popup ? 'Data Belum Bisa Disimpan' : 'Tidak Bisa Diproses', text: D.error, confirmButtonColor: '#185a82' });
})();
