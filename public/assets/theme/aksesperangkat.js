/* Akses Perangkat: isi langsung di sel, pindah dengan panah / Enter / Tab, tempel dari Excel, Ctrl+S simpan */
(function () {
    const SHEET = { router: 'Akses Router', cloud: 'Akses Cloud', switch: 'Akses Switch' };
    const NAMA = { ip: 'IP', username: 'Username', password: 'Password', port: 'Port', port_telnet: 'Telnet', keterangan: 'Keterangan' };
    const LEBAR = { ip: 190, username: 190, password: 210, port: 100, port_telnet: 100, keterangan: 280 };
    const LEBAR_BUATAN = 180;
    // kolom buatan pengguna: kuncinya k<id>, selalu di kanan Keterangan
    Object.values(AKSES.tambahan).forEach(t => Object.assign(NAMA, t));
    const buatan = k => /^k\d+$/.test(k);
    const lebarKolom = k => LEBAR[k] ?? LEBAR_BUATAN;
    const MIN_BARIS = 25;
    const KOSONG_AKHIR = 5; // selalu ada baris kosong di bawah data

    const $ = id => document.getElementById(id);
    const tabel = $('apTabel'), info = $('apInfo'), cari = $('apCari');
    const lihat = { router: false, cloud: false, switch: false };
    const buku = {};
    // sheet yang dibuka: dari alamat (#cloud), lalu yang terakhir dipakai, lalu sheet pertama yang ada isinya
    const INGAT = 'akses-perangkat.sheet';
    let terakhir = null;
    try { terakhir = localStorage.getItem(INGAT); } catch (e) { }
    let aktif = [location.hash.slice(1), terakhir].find(s => Object.hasOwn(SHEET, s))
        || Object.keys(SHEET).find(s => AKSES.data[s].length) || 'router';
    let sibuk = false;

    // ====== DATA ======
    // asli = isi di database, v = isi di layar. password undefined = belum diambil dari server
    const kolom = () => AKSES.kolom[aktif];
    const kosong = b => !b.id && !Object.values(b.v).some(Boolean);
    const terkunci = b => !!b.id && !b.edit; // data tersimpan baru bisa diubah setelah tombol Edit ditekan
    const barisBaru = () => ({ id: 0, ada: false, edit: false, asli: {}, v: {}, salah: {} });
    Object.keys(SHEET).forEach(s => {
        buku[s] = AKSES.data[s].map(d => {
            const b = barisBaru();
            b.id = d.id;
            b.ada = d.ada;
            AKSES.kolom[s].forEach(k => { if (k !== 'password') b.asli[k] = b.v[k] = d[k]; });
            return b;
        });
        lengkapi(s);
    });

    function berubah(b, k) {
        const v = b.v[k] ?? '';
        if (k === 'password' && b.ada && b.asli.password === undefined) return v !== '';
        return v !== (b.asli[k] ?? '');
    }
    const barisUbah = s => buku[s].filter(b => AKSES.kolom[s].some(k => berubah(b, k)));

    function lengkapi(s) {
        const list = buku[s];
        let n = 0;
        while (n < list.length && kosong(list[list.length - 1 - n])) n++;
        while (n < KOSONG_AKHIR || list.length < MIN_BARIS) { list.push(barisBaru()); n++; }
    }

    // ====== TAMPILAN ======
    const el = (tag, cls, teks) => {
        const e = document.createElement(tag);
        if (cls) e.className = cls;
        if (teks !== undefined) e.textContent = teks;
        return e;
    };

    function kepala() {
        const col = el('colgroup');
        [46, ...kolom().map(lebarKolom), 62, 62].forEach((w, i) => {
            const c = el('col');
            c.style.width = w + 'px';
            if (kolom()[i - 1] === 'keterangan') c.style.width = 'auto'; // Keterangan mengisi sisa lebar
            col.append(c);
        });
        const h = el('thead');
        const huruf = el('tr', 'ap-huruf'), j1 = el('tr', 'ap-judul'), j2 = el('tr', 'ap-judul');
        huruf.append(el('th', 'ap-no'));
        const pojok = el('th', 'ap-no');
        pojok.rowSpan = 2;
        j1.append(pojok);
        kolom().forEach((k, i) => {
            huruf.append(el('th', '', String.fromCharCode(65 + i)));
            // judul gabungan: User & Pass, dan Port (SSH / Telnet) di Akses Switch
            const grup = k === 'username' ? 'User & Pass' : (k === 'port' && aktif === 'switch' ? 'Port' : '');
            const anak = grup || k === 'password' || k === 'port_telnet';
            if (grup) {
                const g = el('th', '', grup);
                g.colSpan = 2;
                j1.append(g);
            } else if (!anak) {
                const t = el('th', '', NAMA[k]);
                t.rowSpan = 2;
                if (buatan(k)) {
                    t.className = 'ap-buatan';
                    t.append(aksiKolom(k));
                }
                j1.append(t);
            }
            if (anak) j2.append(el('th', '', grup === 'Port' ? 'SSH' : NAMA[k]));
        });
        ['Edit', 'Hapus'].forEach(t => {
            huruf.append(el('th'));
            const a = el('th', '', t);
            a.rowSpan = 2;
            j1.append(a);
        });
        h.append(huruf, j1, j2);
        return [col, h];
    }

    function aksiKolom(k) {
        const w = el('span', 'ap-kolom-aksi');
        [['ti-pencil', 'Ubah nama kolom', bukaKolom], ['ti-trash', 'Hapus kolom', hapusKolom]].forEach(([ikon, teks, aksi]) => {
            const t = el('button');
            t.type = 'button';
            t.title = teks;
            t.setAttribute('aria-label', teks + ': ' + NAMA[k]);
            t.append(el('i', 'ti ' + ikon));
            t.addEventListener('click', () => aksi(k));
            w.append(t);
        });
        return w;
    }

    function hias(td, b, k) {
        td.classList.toggle('is-ubah', berubah(b, k));
        td.classList.toggle('is-salah', !!b.salah[k]);
        td.title = b.salah[k] || '';
    }

    function barisEl(b, no) {
        const tr = el('tr', b.edit ? 'is-edit' : '');
        tr.data = b;
        tr.append(el('th', 'ap-no', no));
        kolom().forEach(k => {
            const td = el('td'), i = el('input');
            i.type = 'text';
            i.dataset.k = k;
            i.value = b.v[k] ?? '';
            i.autocomplete = 'off';
            i.spellcheck = false;
            i.readOnly = terkunci(b);
            i.setAttribute('aria-label', (k === 'port' && aktif === 'switch' ? 'Port SSH' : k === 'port_telnet' ? 'Port Telnet' : NAMA[k]) + ' baris ' + no);
            if (k === 'port' || k === 'port_telnet') i.inputMode = 'numeric';
            if (k === 'password' && b.ada && b.asli.password === undefined) i.placeholder = b.gagalBuka ? 'Tidak bisa dibuka' : '••••••••';
            td.append(i);
            hias(td, b, k);
            tr.append(td);
        });
        const edit = el('td', 'ap-aksi'), hapus = el('td', 'ap-aksi');
        if (b.id) edit.append(b.edit ? tombol('ap-batal', 'ti-x', 'Batal edit', no) : tombol('ap-edit', 'ti-pencil', 'Edit', no));
        if (!kosong(b)) hapus.append(tombolHapus(no));
        tr.append(edit, hapus);
        return tr;
    }

    function tombol(cls, ikon, nama, no) {
        const t = el('button', cls);
        t.type = 'button';
        t.title = nama;
        t.setAttribute('aria-label', nama + ' baris ' + no);
        t.append(el('i', 'ti ' + ikon));
        return t;
    }
    const tombolHapus = no => tombol('ap-hapus', 'ti-trash', 'Hapus', no);

    function gambar() {
        const kata = cari.value.trim().toLowerCase();
        const badan = el('tbody');
        buku[aktif].forEach((b, i) => {
            if (kata && !kolom().some(k => k !== 'password' && (b.v[k] ?? '').toLowerCase().includes(kata))) return;
            badan.append(barisEl(b, i + 1));
        });
        if (kata && !badan.children.length) {
            const tr = el('tr'), td = el('td', '', 'Tidak ada data yang cocok.');
            td.colSpan = kolom().length + 3;
            td.style.padding = '0 12px';
            tr.append(td);
            badan.append(tr);
        }
        const lebar = 46 + 124 + kolom().reduce((j, k) => j + lebarKolom(k), 0);
        tabel.style.minWidth = lebar + 'px';
        tabel.classList.toggle('is-lihat', lihat[aktif]);
        tabel.replaceChildren(...kepala(), badan);
        $('apLihat').setAttribute('aria-pressed', lihat[aktif]);
        $('apLihat').querySelector('span').textContent = lihat[aktif] ? 'Sembunyikan Password' : 'Tampilkan Password';
        $('apLihat').querySelector('i').className = 'ti ' + (lihat[aktif] ? 'ti-eye-off' : 'ti-eye');
        status();
    }

    function status(salah) {
        const n = barisUbah(aktif).length;
        $('apSimpan').disabled = sibuk || !(n || buku[aktif].some(b => b.edit));
        info.classList.toggle('is-salah', !!salah);
        info.textContent = salah || (n ? n + ' baris belum disimpan' : buku[aktif].filter(b => b.id).length + ' data');
        [...$('apTab').children].forEach(t => {
            t.setAttribute('aria-selected', t.dataset.s === aktif);
            const isi = buku[t.dataset.s].filter(b => b.id).length;
            t.textContent = SHEET[t.dataset.s] + (isi ? ' (' + isi + ')' : '') + (barisUbah(t.dataset.s).length ? ' *' : '');
        });
    }

    Object.keys(SHEET).forEach(s => {
        const t = el('button', '', SHEET[s]);
        t.type = 'button';
        t.setAttribute('role', 'tab');
        t.dataset.s = s;
        t.addEventListener('click', () => {
            aktif = s;
            cari.value = '';
            history.replaceState(null, '', '#' + s);
            try { localStorage.setItem(INGAT, s); } catch (e) { }
            gambar();
        });
        $('apTab').append(t);
    });
    cari.addEventListener('input', gambar);

    // ====== ISI SEL ======
    function isiSel(b, k, teks) {
        b.v[k] = teks;
        delete b.salah[k];
    }

    tabel.addEventListener('input', e => {
        const tr = e.target.closest('tr'), b = tr.data;
        isiSel(b, e.target.dataset.k, e.target.value);
        hias(e.target.parentElement, b, e.target.dataset.k);
        if (!kosong(b) && !tr.querySelector('.ap-hapus')) tr.lastChild.append(tombolHapus(tr.firstChild.textContent));
        const lama = buku[aktif].length;
        lengkapi(aktif);
        if (!cari.value.trim()) for (let i = lama; i < buku[aktif].length; i++) tabel.tBodies[0].append(barisEl(buku[aktif][i], i + 1));
        status();
    });

    tabel.addEventListener('focusin', e => {
        if (e.target.tagName !== 'INPUT') return;
        tabel.querySelectorAll('.is-pilih').forEach(x => x.classList.remove('is-pilih'));
        const tr = e.target.closest('tr'), x = e.target.parentElement.cellIndex;
        const huruf = tabel.tHead.rows[0].cells[x];
        huruf.classList.add('is-pilih');
        tr.firstChild.classList.add('is-pilih');
        $('apSel').textContent = huruf.textContent + tr.firstChild.textContent;
        const salah = tr.data.salah[e.target.dataset.k];
        status(salah);
        if (!salah && terkunci(tr.data)) info.textContent = 'Klik Edit untuk mengubah baris ini';
    });

    function fokus(tr, x) {
        const i = tr && tr.cells[x] && tr.cells[x].querySelector('input');
        if (!i) return;
        i.focus();
        i.select();
    }

    tabel.addEventListener('keydown', e => {
        const i = e.target;
        if (i.tagName !== 'INPUT' || e.isComposing) return;
        const tr = i.closest('tr'), x = i.parentElement.cellIndex;
        const semua = i.selectionStart === 0 && i.selectionEnd === i.value.length;
        const awal = semua || (i.selectionStart === 0 && i.selectionEnd === 0);
        const akhir = semua || (i.selectionStart === i.value.length);
        const ke = (r, c) => { e.preventDefault(); fokus(r, c); };
        if (e.key === 'ArrowDown' || (e.key === 'Enter' && !e.shiftKey)) ke(tr.nextElementSibling, x);
        else if (e.key === 'ArrowUp' || e.key === 'Enter') ke(tr.previousElementSibling, x);
        else if (e.key === 'ArrowLeft' && !e.shiftKey && awal) ke(tr, x - 1);
        else if (e.key === 'ArrowRight' && !e.shiftKey && akhir) ke(tr, x + 1);
        else if (e.key === 'Escape' && !i.readOnly) {
            i.value = tr.data.asli[i.dataset.k] ?? '';
            i.dispatchEvent(new Event('input', { bubbles: true }));
        }
    });

    // tempel banyak sel dari Excel / Google Sheets, mulai dari sel yang dipilih
    tabel.addEventListener('paste', e => {
        if (e.target.tagName !== 'INPUT') return;
        const teks = e.clipboardData.getData('text/plain').replace(/\r\n?/g, '\n').replace(/\n$/, '');
        if (!/[\t\n]/.test(teks)) return;
        e.preventDefault();
        const mulai = buku[aktif].indexOf(e.target.closest('tr').data);
        const x = kolom().indexOf(e.target.dataset.k);
        const isian = teks.split('\n');
        const kunci = buku[aktif].findIndex((b, i) => i >= mulai && i < mulai + isian.length && terkunci(b));
        if (kunci !== -1) return void gagal('Data Masih Terkunci', 'Baris ' + (kunci + 1) + ' sudah tersimpan. Klik Edit di baris itu dulu, atau tempel di baris kosong.');
        isian.forEach((baris, i) => {
            while (buku[aktif].length <= mulai + i) buku[aktif].push(barisBaru());
            baris.split('\t').forEach((isi, j) => {
                const k = kolom()[x + j];
                if (k) isiSel(buku[aktif][mulai + i], k, k === 'password' ? isi : isi.trim());
            });
        });
        lengkapi(aktif);
        cari.value = '';
        gambar();
        fokus(tabel.tBodies[0].rows[mulai], x + 1);
    });

    // ====== SERVER ======
    async function kirim(aksi, isi) {
        try {
            const r = await fetch(AKSES.url + '/' + aksi, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                body: JSON.stringify(isi),
            });
            if (r.redirected) return { ok: false, pesan: 'Sesi login habis. Buka tab baru untuk login, lalu simpan lagi di sini.' };
            const j = await r.json();
            return j.ok === undefined ? { ok: false, pesan: j.message || 'Permintaan ditolak.' } : j;
        } catch (e) {
            return { ok: false, pesan: 'Server tidak bisa dihubungi. Coba lagi.' };
        }
    }
    // ====== POP UP (sama dengan halaman lain, mis. Data Router) ======
    let timerBerhasil;
    function berhasil(teks) {
        const lama = $('successAlert');
        if (lama) lama.remove();
        clearTimeout(timerBerhasil);
        const k = el('div', 'fixed top-5 left-1/2 -translate-x-1/2 z-50 w-full max-w-md px-4');
        k.id = 'successAlert';
        k.setAttribute('role', 'status');
        k.innerHTML = '<div class="bg-green-500 text-white rounded-xl shadow-xl overflow-hidden"><div class="flex items-center gap-3 px-5 py-4">'
            + '<i class="ti ti-circle-check text-3xl"></i><div><h4 class="font-bold">Berhasil</h4><p class="text-sm"></p></div></div>'
            + '<div class="h-1 bg-green-400"><div class="h-full bg-white w-full" data-bar></div></div></div>';
        k.querySelector('p').textContent = teks;
        document.body.append(k);
        const bar = k.querySelector('[data-bar]');
        bar.style.transition = 'width 3s linear';
        setTimeout(() => { bar.style.width = '0%'; }, 100);
        timerBerhasil = setTimeout(() => {
            k.style.transition = 'all .5s ease';
            k.style.opacity = '0';
            k.style.transform = 'translate(-50%, -20px)';
            timerBerhasil = setTimeout(() => k.remove(), 500);
        }, 3000);
    }

    function gagal(judul, pesan) {
        const isi = el('div');
        [].concat(pesan).forEach((p, i, a) => isi.append(el('div', a.length > 1 ? 'text-left' : '', (a.length > 1 ? '• ' : '') + p)));
        return Swal.fire({ icon: 'warning', title: judul, html: isi, confirmButtonColor: '#185a82' });
    }

    async function simpan() {
        const s = aktif, ubah = barisUbah(s);
        if (sibuk) return;
        if (!ubah.length) { // baris dibuka dengan Edit tetapi tidak ada yang diubah
            if (buku[s].some(b => b.edit)) {
                buku[s].forEach(b => { b.edit = false; });
                gambar();
            }
            return;
        }
        sibuk = true;
        status();
        // salinan isi saat dikirim: ketikan selama menunggu tetap dianggap belum disimpan
        const paket = ubah.map(b => {
            const p = { id: b.id };
            AKSES.kolom[s].forEach(k => { if (berubah(b, k)) p[k] = k === 'password' ? b.v[k] : (b.v[k] ?? '').trim(); });
            return p;
        });
        const r = await kirim('simpan', { jenis: s, baris: paket });
        sibuk = false;
        if (!r.ok) {
            ubah.forEach(b => { b.salah = {}; });
            (r.salah || []).forEach(x => { ubah[x.i].salah[x.kolom] = x.pesan; });
            if (s === aktif) {
                if (r.salah) cari.value = '';
                gambar();
                if (r.salah) fokus(tabel.tBodies[0].rows[buku[s].indexOf(ubah[r.salah[0].i])], AKSES.kolom[s].indexOf(r.salah[0].kolom) + 1);
            }
            const daftar = (r.salah || []).map(x => 'Baris ' + (buku[s].indexOf(ubah[x.i]) + 1) + ': ' + x.pesan);
            if (daftar.length > 8) daftar.splice(8, daftar.length, 'dan ' + (daftar.length - 8) + ' kesalahan lain (sel merah).');
            return void gagal('Data Belum Bisa Disimpan', daftar.length ? daftar : r.pesan);
        }
        ubah.forEach((b, i) => {
            b.id = r.id[i];
            b.salah = {};
            Object.entries(paket[i]).forEach(([k, v]) => {
                if (k === 'id') return;
                const tetap = (b.v[k] ?? '') === v || (k !== 'password' && (b.v[k] ?? '').trim() === v);
                if (k === 'password') {
                    b.ada = v !== '';
                    b.gagalBuka = false;
                    b.asli.password = lihat[s] || !b.ada ? v : undefined;
                    if (tetap) b.v.password = b.asli.password;
                } else {
                    b.asli[k] = v;
                    if (tetap) b.v[k] = v;
                }
            });
        });
        // dikunci lagi, kecuali yang diketik lagi selama menunggu server
        const belum = barisUbah(s);
        buku[s].forEach(b => { b.edit = !!b.id && belum.includes(b); });
        lengkapi(s);
        gambar();
        berhasil(r.pesan);
    }
    $('apSimpan').addEventListener('click', simpan);
    document.addEventListener('keydown', e => {
        if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 's') {
            e.preventDefault();
            simpan();
        }
    });

    $('apLihat').addEventListener('click', async () => {
        const s = aktif;
        if (!lihat[s] && buku[s].some(b => b.ada && b.asli.password === undefined)) {
            const r = await kirim('password', { jenis: s });
            if (!r.ok) return void gagal('Tidak Bisa Diproses', r.pesan);
            buku[s].forEach(b => {
                if (!b.id || !(b.id in r.password)) return;
                const p = r.password[b.id];
                b.gagalBuka = p === null;
                if (p === null) return;
                const diketik = berubah(b, 'password');
                b.asli.password = p;
                if (!diketik) b.v.password = p;
            });
        } else if (lihat[s]) {
            // disembunyikan lagi: password yang tidak diubah dibuang dari halaman
            buku[s].forEach(b => {
                if (b.ada && b.asli.password !== undefined && !berubah(b, 'password')) b.v.password = b.asli.password = undefined;
            });
        }
        lihat[s] = !lihat[s];
        gambar();
    });

    tabel.addEventListener('click', async e => {
        const t = e.target.closest('.ap-aksi button');
        if (!t) return;
        const s = aktif, tr = t.closest('tr'), b = tr.data;
        if (!t.classList.contains('ap-hapus')) {
            b.edit = t.classList.contains('ap-edit');
            if (!b.edit) { // batal: isi dikembalikan seperti di database
                b.v = { ...b.asli };
                b.salah = {};
            }
            const baru = barisEl(b, tr.firstChild.textContent);
            tr.replaceWith(baru);
            status();
            if (b.edit) fokus(baru, 1);
            else baru.querySelector('.ap-edit').focus();
            return;
        }
        if (b.id) {
            const y = await Swal.fire({
                title: 'Hapus Data ' + SHEET[s] + '?',
                text: '"' + (b.asli.ip || b.asli.username) + '" akan dihapus dan tidak dapat dikembalikan.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc2626',
                cancelButtonColor: '#6b7280',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal',
            });
            if (!y.isConfirmed) return;
            const r = await kirim('hapus', { id: b.id });
            if (!r.ok) return void gagal('Tidak Bisa Diproses', r.pesan);
            berhasil(r.pesan);
        }
        buku[s].splice(buku[s].indexOf(b), 1);
        lengkapi(s);
        gambar();
    });

    // ====== TAMBAH BARIS & KOLOM ======
    $('apBarisBaru').addEventListener('click', () => {
        buku[aktif].push(barisBaru());
        cari.value = '';
        gambar();
        fokus(tabel.tBodies[0].lastChild, 1);
    });

    // k kosong = kolom baru, selain itu ganti nama kolom k
    async function bukaKolom(k) {
        const s = aktif;
        const y = await Swal.fire({
            title: k ? 'Ubah nama kolom' : 'Tambah Kolom',
            input: 'text',
            inputLabel: 'Nama kolom',
            inputValue: k ? NAMA[k] : '',
            inputAttributes: { maxlength: 50, autocomplete: 'off' },
            showCancelButton: true,
            reverseButtons: true,
            confirmButtonColor: '#185a82',
            cancelButtonColor: '#6b7280',
            confirmButtonText: 'Simpan',
            cancelButtonText: 'Batal',
            showLoaderOnConfirm: true,
            allowOutsideClick: () => !Swal.isLoading(),
            didOpen: () => Swal.getInput().select(),
            preConfirm: async nama => {
                const r = await kirim('kolom', { jenis: s, id: k ? Number(k.slice(1)) : 0, nama });
                if (r.ok) return r;
                Swal.showValidationMessage(el('span', '', r.pesan).innerHTML); // nama kolom di pesan bisa berisi tanda <
                return false;
            },
        });
        if (!y.isConfirmed) return;
        const r = y.value;
        NAMA[r.kunci] = r.nama;
        if (!AKSES.kolom[s].includes(r.kunci)) AKSES.kolom[s].push(r.kunci);
        gambar();
        const h = tabel.tHead.rows[0].cells[kolom().indexOf(r.kunci) + 1];
        if (h) h.scrollIntoView({ block: 'nearest', inline: 'center' });
        berhasil(r.pesan);
    }
    $('apKolomBaru').addEventListener('click', () => bukaKolom());

    async function hapusKolom(k) {
        const s = aktif;
        const y = await Swal.fire({
            titleText: 'Hapus Kolom ' + NAMA[k] + '?',
            text: 'Kolom "' + NAMA[k] + '" beserta isinya di semua baris akan dihapus dan tidak dapat dikembalikan.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc2626',
            cancelButtonColor: '#6b7280',
            confirmButtonText: 'Ya, Hapus!',
            cancelButtonText: 'Batal',
        });
        if (!y.isConfirmed) return;
        const r = await kirim('kolom/hapus', { id: Number(k.slice(1)) });
        if (!r.ok) return void gagal('Tidak Bisa Diproses', r.pesan);
        AKSES.kolom[s] = AKSES.kolom[s].filter(x => x !== k);
        buku[s].forEach(b => [b.v, b.asli, b.salah].forEach(o => { delete o[k]; }));
        gambar();
        berhasil(r.pesan);
    }

    window.addEventListener('beforeunload', e => {
        if (Object.keys(SHEET).some(s => barisUbah(s).length)) e.preventDefault();
    });
    gambar();
})();
