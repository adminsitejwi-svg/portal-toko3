<?php
// Pilihan Judul + Sub Judul seperti form di Data IP Public (sub judul berjenjang), ditambah pencarian.
// Dipakai di form device (Form.php) & halaman PT (_pt.php).
// <select> aslinya tetap menyimpan nilainya. Panggil pilihanCari(select) setiap kali isi select berubah.
?>
<style>
    .pc-wadah {
        position: relative;
    }

    .rfo-form .pc-wadah .pc-input {
        padding-right: 36px;
        text-overflow: ellipsis;
    }

    .pc-wadah .pc-panah {
        position: absolute;
        right: 13px;
        top: 50%;
        transform: translateY(-50%);
        color: var(--rf-muted);
        pointer-events: none;
    }

    .pc-daftar {
        position: absolute;
        left: 0;
        right: 0;
        top: calc(100% + 4px);
        z-index: 60;
        max-height: 230px;
        overflow: auto;
        padding: 4px;
        border: 1px solid var(--rf-border);
        border-radius: 10px;
        background: var(--rf-card);
        box-shadow: 0 12px 30px rgba(15, 23, 42, .2);
        font-size: 13.5px;
    }

    .pc-daftar div {
        padding: 8px 11px;
        border-radius: 7px;
        cursor: pointer;
        color: var(--rf-text);
        overflow-wrap: anywhere;
    }

    .pc-daftar div.is-sorot {
        background: rgba(47, 107, 255, .14);
    }

    .pc-daftar div.is-pilih {
        color: #2f6bff;
        font-weight: 700;
    }

    .pc-daftar p {
        padding: 8px 11px;
        color: var(--rf-muted);
    }
</style>
<script>
    // "TEST › test" ditulis "TEST -> test" pada hasil pencarian & pilihan yang bertingkat
    const teksJalur = jalur => jalur.split(' › ').join(' -> ');

    function pilihanCari(select) {
        if (select._segarkan) return select._segarkan();
        const wadah = document.createElement('div');
        wadah.className = 'pc-wadah';
        wadah.innerHTML = '<input type="text" class="rf-input pc-input" role="combobox" aria-expanded="false" aria-autocomplete="list" autocomplete="off">' +
            '<i class="ti ti-search pc-panah"></i><div class="pc-daftar hidden" role="listbox"></div>';
        select.before(wadah);
        select.classList.add('hidden');
        const input = wadah.querySelector('input');
        const daftar = wadah.querySelector('.pc-daftar');
        daftar.id = select.id + '_daftar';
        input.setAttribute('aria-controls', daftar.id);
        // label "Judul / Sub Judul" menunjuk ke kolom yang terlihat
        input.id = select.id + '_cari';
        document.querySelectorAll('label[for="' + select.id + '"]').forEach(l => l.htmlFor = input.id);
        let sorot = -1;

        const terbuka = () => !daftar.classList.contains('hidden');

        function tampilNilai() {
            const o = select.selectedOptions[0];
            input.placeholder = select.options[0] ? select.options[0].text : '';
            // pilihan kosong pada kolom wajib = belum memilih
            input.value = o && (o.value || !input.required) ? o.text : '';
            input.title = input.value;
        }

        function tutup() {
            daftar.classList.add('hidden');
            input.setAttribute('aria-expanded', 'false');
            input.removeAttribute('aria-activedescendant');
        }

        function setSorot(i) {
            const item = daftar.querySelectorAll('div');
            if (!item.length) return void(sorot = -1);
            sorot = (i + item.length) % item.length;
            item.forEach((el, n) => el.classList.toggle('is-sorot', n === sorot));
            item[sorot].scrollIntoView({ block: 'nearest' });
            input.setAttribute('aria-activedescendant', item[sorot].id);
        }

        // tiap kata yang diketik harus ada, urutannya bebas
        function buka(kata) {
            const cari = kata.toLowerCase().split(/\s+|->/).filter(Boolean);
            daftar.innerHTML = '';
            [...select.options].forEach((o, n) => {
                if (!o.value && (input.required || cari.length)) return;
                if (!cari.every(k => o.text.toLowerCase().includes(k))) return;
                const el = document.createElement('div');
                el.id = daftar.id + '_' + n;
                el.setAttribute('role', 'option');
                el.setAttribute('aria-selected', o.selected);
                // belum mencari: berjenjang seperti pohon; saat mencari: jalur lengkapnya
                const dalam = +o.dataset.dalam || 0;
                if (!cari.length && dalam) el.style.paddingLeft = (11 + dalam * 18) + 'px';
                const teks = !cari.length && o.dataset.nama ? (dalam ? '└ ' : '') + o.dataset.nama : o.text;
                // tanda -> tidak boleh terpotong di ujung baris
                teks.split('->').forEach((t, i) => {
                    if (i) el.append(Object.assign(document.createElement('span'), { className: 'whitespace-nowrap', textContent: '->' }));
                    el.append(t);
                });
                el.dataset.nilai = o.value;
                el.classList.toggle('is-pilih', o.selected);
                daftar.append(el);
            });
            if (!daftar.children.length) daftar.innerHTML = '<p>Tidak ditemukan.</p>';
            daftar.classList.remove('hidden');
            input.setAttribute('aria-expanded', 'true');
            const ada = [...daftar.querySelectorAll('div')].findIndex(el => el.classList.contains('is-pilih'));
            setSorot(cari.length || ada < 0 ? 0 : ada);
        }

        function ambil(el) {
            select.value = el.dataset.nilai;
            select.dispatchEvent(new Event('change', { bubbles: true }));
            tampilNilai();
            tutup();
        }

        input.addEventListener('click', () => {
            if (terbuka()) return;
            input.select();
            buka('');
        });
        input.addEventListener('input', () => buka(input.value));
        input.addEventListener('keydown', e => {
            if (e.key === 'ArrowDown' || e.key === 'ArrowUp') {
                e.preventDefault();
                if (!terbuka()) buka('');
                else setSorot(sorot + (e.key === 'ArrowDown' ? 1 : -1));
            } else if (e.key === 'Enter') {
                e.preventDefault(); // jangan mengirim form
                const el = daftar.querySelectorAll('div')[sorot];
                if (terbuka() && el) ambil(el);
            } else if (e.key === 'Escape' && terbuka()) {
                e.stopPropagation(); // hanya menutup daftar, bukan pop-up nya
                tampilNilai();
                tutup();
            }
        });
        // ketikan yang tidak jadi dipilih dikembalikan ke pilihan terakhir
        input.addEventListener('blur', () => {
            tampilNilai();
            tutup();
        });
        daftar.addEventListener('mousedown', e => {
            e.preventDefault(); // fokus tetap di kolom
            const el = e.target.closest('div[data-nilai]');
            if (el) ambil(el);
        });

        select._segarkan = () => {
            // wajib diisi diperiksa di kolom yang terlihat
            input.required = select.dataset.wajib === '1';
            input.disabled = select.disabled;
            tampilNilai();
            tutup();
        };
        select._segarkan();
    }

    // Dua pilihan yang saling terkait: Judul (tingkat teratas) lalu sub judul di dalamnya.
    // nilai = input tersembunyi berisi id sub judul terpilih, atau id judulnya bila tanpa sub judul.
    // Hasilnya fungsi untuk mengisi: (daftar, terpilih, { wajib, kosongJudul, kosongSub, lewati })
    function pasanganJudul(judul, sub, nilai) {
        let list = [];
        let opsi = {};
        const akar = x => x.leluhur[0] || x.id;

        function isiSub(terpilih) {
            const induk = list.find(x => x.id === +judul.value);
            // saat mengubah: tidak bisa dipindah ke dirinya sendiri / sub judul di bawahnya
            const isi = induk ? list.filter(x => x.id !== induk.id && akar(x) === induk.id && (!opsi.lewati || (x.id !== opsi.lewati && !x.leluhur.includes(opsi.lewati)))) : [];
            sub.innerHTML = '';
            sub.add(new Option(!induk ? '-- Pilih Judul dulu --' : (opsi.kosongSub || (isi.length ? '-- Tanpa Sub Judul --' : '-- Judul ini belum punya Sub Judul --')), ''));
            isi.forEach(x => {
                const o = new Option(teksJalur(x.jalur.slice(induk.jalur.length + 3)), x.id);
                o.dataset.nama = x.nama;
                o.dataset.dalam = x.leluhur.length - 1;
                sub.add(o);
            });
            sub.value = isi.some(x => x.id === terpilih) ? terpilih : '';
            sub.disabled = !induk;
            pilihanCari(sub);
            catat();
        }

        function catat() {
            nilai.value = sub.value || judul.value;
        }
        judul.addEventListener('change', () => isiSub(0));
        sub.addEventListener('change', catat);

        return (daftar, terpilih, pilihan = {}) => {
            list = daftar;
            opsi = pilihan;
            const t = list.find(x => x.id === +terpilih);
            const utama = list.filter(x => !x.leluhur.length);
            judul.innerHTML = '';
            judul.add(new Option(opsi.kosongJudul || '-- Pilih Judul --', ''));
            utama.forEach(x => judul.add(new Option(x.nama, x.id)));
            judul.value = t ? akar(t) : '';
            judul.disabled = !utama.length;
            judul.dataset.wajib = opsi.wajib ? '1' : '';
            pilihanCari(judul);
            isiSub(t ? t.id : 0);
        };
    }
</script>
