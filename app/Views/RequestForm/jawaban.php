<?php

use App\Libraries\RequestForm as RF;

/**
 * Jawaban request: ringkasan, tabel + export Excel, detail.
 *  $mode 'kelola'  : pembuat request (memantau status; review lama bila request tanpa penanggung jawab)
 *  $mode 'tangani' : penanggung jawab (Approve -> Resolved / Batalkan, satu per satu atau centang banyak)
 */
$tgl     = static fn ($d) => $d ? date('d M Y H:i', strtotime($d)) : '-';
$isian   = array_values(array_filter($fields, static fn ($f) => $f['tipe'] !== 'bagian'));
$adaPj   = $approval && $pj;
$tangani = $adaPj && $bisaTangani;          // tampilkan centang + tombol approve / resolved / batalkan
$reviewLama = !$approval && $pemilik;      // database belum di-update: review lama oleh pembuat
$jmlStat = array_fill_keys(array_keys(RF::STATUS_JAWABAN), 0);
foreach ($jawaban as $j) {
    if ($j['target']) {
        $jmlStat[$j['status']]++;
    }
}
$jmlTerisi = array_sum($jmlStat);
$badge = RF::STATUS_JAWABAN;
if (!$approval) {
    $badge['terkirim'] = ['Terkirim', 'biru'];
}
?>
<?= view('RequestForm/_atas', ['judulHalaman' => $judulHalaman]) ?>
<?= view('RequestForm/_gaya') ?>
<style>
    .rj-stat { display: grid; grid-template-columns: repeat(auto-fit, minmax(160px, 1fr)); gap: 14px; margin-bottom: 20px; }
    .rj-stat > div { border: 1px solid #e5e7eb; border-radius: 12px; padding: 14px 16px; }
    .dark .rj-stat > div { border-color: rgba(255, 255, 255, .1); }
    .rj-stat b { display: block; font-size: 24px; font-weight: 800; }
    .rj-detail dt { font-size: 13px; font-weight: 700; margin-top: 14px; }
    .rj-detail dd { font-size: 14px; margin-top: 4px; padding: 8px 12px; background: #f8fafc; border-radius: 8px; white-space: pre-wrap; word-break: break-word; }
    .dark .rj-detail dd { background: rgba(255, 255, 255, .04); }
    .rj-detail dd.kosong { color: #94a3b8; font-style: italic; }
    .rj-detail h4 { margin-top: 18px; padding-bottom: 6px; border-bottom: 2px solid #04a9f5; font-weight: 700; }
    #tblJawaban td { font-size: 13px; }
    #tblJawaban td.isi { max-width: 220px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
    .dark .dataTables_wrapper, .dark .dataTables_wrapper .dataTables_info, .dark .dataTables_wrapper label { color: #bfc8d6 !important; }
</style>

<div class="rfo-page p-6">
    <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
        <div class="flex items-center gap-4">
            <span class="rfo-title-ic is-sky"><i class="ti ti-list-check"></i></span>
            <div>
                <h1 class="rfo-title"><?= esc($req['judul']) ?></h1>
                <p class="rfo-subtitle"><?= $mode === 'tangani' ? 'Approval · pembuat ' . esc($pembuat) : 'Jawaban request' ?> · <?= esc(RF::labelHalaman($req['halaman'])) ?> · <?= $req['batas_waktu'] ? 'Batas ' . $tgl($req['batas_waktu']) : 'Tanpa batas waktu' ?>
                    · <?= $req['status'] === 'aktif' ? 'Aktif' : 'Ditutup' ?></p>
            </div>
        </div>
        <div class="flex gap-2 flex-wrap">
            <a href="<?= site_url('Request') ?>#<?= $mode === 'tangani' ? 'tugas' : 'kelola' ?>" class="rq-btn"><i class="ti ti-arrow-left"></i> Kembali</a>
            <a href="<?= site_url('Request/isi/' . $req['id']) ?>" class="rq-btn"><i class="ti ti-eye"></i> Lihat Form</a>
            <?php if ($pemilik) : ?>
                <a href="<?= site_url('Request/kelola/ubah/' . $req['id']) ?>" class="rq-btn biru"><i class="ti ti-edit"></i> Ubah Request</a>
            <?php endif; ?>
        </div>
    </div>

    <?php if (session()->getFlashdata('error')) : ?>
        <div class="rq-alert err"><i class="ti ti-alert-circle"></i> <?= esc(session()->getFlashdata('error')) ?></div>
    <?php endif; ?>

    <?php if ($approval && $req['status'] !== 'ditutup') : ?>
        <div class="rq-alert info"><i class="ti ti-lock-open"></i>
            <div>Request masih <b>aktif</b>. Penanggung jawab dipilih &amp; Approve / Resolved / Batalkan dilakukan setelah request <b>ditutup</b>.</div>
        </div>
    <?php elseif ($approval && !$adaPj && $pemilik) : ?>
        <div class="rq-alert warn"><i class="ti ti-user-question"></i>
            <div>Request sudah ditutup. Pilih <b>Penanggung Jawab</b> lewat tombol hijau di <a href="<?= site_url('Request') ?>#kelola" style="text-decoration:underline">Kelola Request</a>.</div>
        </div>
    <?php endif; ?>
    <?php if ($adaPj) : ?>
        <div class="rq-meta" style="margin:-10px 0 16px"><i class="ti ti-user-check"></i> Penanggung jawab:
            <?php foreach ($pj as $p) : ?><span class="rq-badge hijau"><?= esc($p['username'] ?? '(akun terhapus)') ?></span> <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <div class="rj-stat">
        <div><span class="rq-meta">Akun pengisi</span><b><?= $jmlTarget ?></b></div>
        <div><span class="rq-meta">Sudah mengisi</span><b class="text-sky-500"><?= $jmlTerisi ?></b></div>
        <?php if ($adaPj) : ?>
            <div><span class="rq-meta">Menunggu approval</span><b class="text-sky-500"><?= $jmlStat['terkirim'] ?></b></div>
            <div><span class="rq-meta">Diproses</span><b class="text-amber-500"><?= $jmlStat['diproses'] ?></b></div>
            <div><span class="rq-meta">Resolved</span><b class="text-emerald-500"><?= $jmlStat['selesai'] ?></b></div>
            <div><span class="rq-meta">Dibatalkan</span><b class="text-red-500"><?= $jmlStat['dibatalkan'] ?></b></div>
        <?php else : ?>
            <div><span class="rq-meta">Disetujui</span><b class="text-emerald-500"><?= $jmlStat['disetujui'] ?></b></div>
            <div><span class="rq-meta">Perlu revisi</span><b class="text-amber-500"><?= $jmlStat['revisi'] ?></b></div>
        <?php endif; ?>
        <div><span class="rq-meta">Belum mengisi</span><b class="text-red-500"><?= count($belum) ?></b></div>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="rq-tabs">
                <div class="rq-tab active" data-tab="jawaban"><i class="ti ti-inbox"></i> Jawaban (<?= count($jawaban) ?>)</div>
                <div class="rq-tab" data-tab="belum"><i class="ti ti-user-x"></i> Belum mengisi (<?= count($belum) ?>)</div>
            </div>

            <div class="rq-panel active" id="panel-jawaban">
                <?php if (!$jawaban) : ?>
                    <div class="rq-kosong"><i class="ti ti-mailbox"></i>Belum ada yang mengisi request ini.</div>
                <?php else : ?>
                    <?php if ($tangani) : ?>
                        <div class="rj-aksi">
                            <span class="rq-meta"><b id="jmlCentang">0</b> dicentang</span>
                            <button type="button" class="rq-btn kecil" onclick="centangStatus('terkirim')"><i class="ti ti-checks"></i> Pilih semua menunggu</button>
                            <button type="button" class="rq-btn kecil" onclick="centangStatus('diproses')"><i class="ti ti-checks"></i> Pilih semua diproses</button>
                            <button type="button" class="rq-btn kecil" onclick="centangStatus(null)"><i class="ti ti-square-off"></i> Kosongkan</button>
                            <span style="flex:1"></span>
                            <button type="button" class="rq-btn biru" onclick="prosesTerpilih('approve')"><i class="ti ti-thumb-up"></i> Approve</button>
                            <button type="button" class="rq-btn hijau" onclick="prosesTerpilih('resolve')"><i class="ti ti-circle-check"></i> Resolved</button>
                            <button type="button" class="rq-btn merah" onclick="prosesTerpilih('batal')"><i class="ti ti-circle-x"></i> Batalkan</button>
                            <button type="button" class="rq-btn kecil" onclick="prosesTerpilih('buka')" title="Kembalikan ke Menunggu approval"><i class="ti ti-arrow-back-up"></i></button>
                        </div>
                    <?php endif; ?>
                    <div class="rq-tbl-wrap">
                        <table class="rq-tbl display" id="tblJawaban" style="width:100%">
                            <thead>
                                <tr>
                                    <?php if ($tangani) : ?><th class="noexport" style="width:28px"><input type="checkbox" id="centangSemua" title="Pilih semua"></th><?php endif; ?>
                                    <th>Akun</th>
                                    <th>Status</th>
                                    <?php if ($adaPj) : ?><th>Approve oleh</th><th>Resolved oleh</th><?php endif; ?>
                                    <th>Dikirim</th>
                                    <?php foreach ($isian as $f) : ?><th><?= esc($f['label']) ?></th><?php endforeach; ?>
                                    <th class="noexport" style="text-align:right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($jawaban as $j) : [$bt, $bw] = $badge[$j['status']]; ?>
                                    <tr>
                                        <?php if ($tangani) : ?>
                                            <td><?php if ($j['target']) : ?><input type="checkbox" class="pilih" value="<?= (int) $j['id'] ?>" data-status="<?= esc($j['status'], 'attr') ?>"><?php endif; ?></td>
                                        <?php endif; ?>
                                        <td><b><?= esc($j['username'] ?? '(akun terhapus)') ?></b>
                                            <?php if (!$j['target']) : ?><br><span class="rq-badge" title="Akun ini sudah tidak dipilih sebagai pengisi">bukan pengisi lagi</span><?php endif; ?></td>
                                        <td><span class="rq-badge <?= $bw ?>"><?= $bt ?></span>
                                            <?php if ($j['status'] === 'dibatalkan' && $j['catatan_admin']) : ?><div class="rq-meta" title="<?= esc($j['catatan_admin'], 'attr') ?>" style="max-width:180px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap"><?= esc($j['catatan_admin']) ?></div><?php endif; ?></td>
                                        <?php if ($adaPj) : ?>
                                            <td style="white-space:nowrap"><?= $j['approve_oleh'] ? esc($j['approver'] ?? '-') . '<div class="rq-meta">' . $tgl($j['approve_at']) . '</div>' : '<span class="rq-meta">-</span>' ?></td>
                                            <td style="white-space:nowrap"><?= $j['selesai_oleh'] ? esc($j['resolver'] ?? '-') . '<div class="rq-meta">' . $tgl($j['selesai_at']) . '</div>' : ($j['status'] === 'dibatalkan' ? '<span class="rq-meta">dibatalkan ' . esc($j['reviewer'] ?? '-') . '</span>' : '<span class="rq-meta">-</span>') ?></td>
                                        <?php endif; ?>
                                        <td style="white-space:nowrap" data-order="<?= esc($j['diubah_at'] ?: $j['dikirim_at'], 'attr') ?>"><?= $tgl($j['diubah_at'] ?: $j['dikirim_at']) ?></td>
                                        <?php foreach ($isian as $f) : $t = RF::teksJawaban($f, $j['isi'][$f['id']] ?? null); ?>
                                            <td class="isi" title="<?= esc($t, 'attr') ?>"><?= esc($t) ?></td>
                                        <?php endforeach; ?>
                                        <td style="text-align:right;white-space:nowrap">
                                            <button type="button" class="rq-btn kecil biru" onclick="bukaDetail(<?= (int) $j['id'] ?>)"><i class="ti ti-eye"></i> Detail</button>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>

            <div class="rq-panel" id="panel-belum">
                <?php if (!$belum) : ?>
                    <div class="rq-kosong"><i class="ti ti-circle-check"></i>Semua akun pengisi sudah mengisi.</div>
                <?php else : ?>
                    <div class="flex flex-wrap gap-2">
                        <?php foreach ($belum as $b) : ?>
                            <span class="rq-badge merah" style="font-size:13px;padding:6px 12px"><i class="ti ti-user"></i> <?= esc($b['username'] ?? '(akun terhapus)') ?></span>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- ===== DETAIL + REVIEW ===== -->
<?php foreach ($jawaban as $j) : [$bt, $bw] = $badge[$j['status']]; ?>
    <div class="rq-modal" id="detail-<?= (int) $j['id'] ?>">
        <form class="rq-box" method="post" action="<?= site_url($reviewLama ? 'Request/kelola/review' : 'Request/tangani/proses') ?>">
            <?= csrf_field() ?>
            <?php if ($reviewLama) : ?>
                <input type="hidden" name="jawaban_id" value="<?= (int) $j['id'] ?>">
            <?php else : ?>
                <input type="hidden" name="jawaban_id[]" value="<?= (int) $j['id'] ?>">
                <input type="hidden" name="request_id" value="<?= (int) $req['id'] ?>">
                <input type="hidden" name="dari" value="<?= esc($mode, 'attr') ?>">
            <?php endif; ?>
            <div class="rq-box-head">
                <h3><i class="ti ti-user"></i> <?= esc($j['username'] ?? '(akun terhapus)') ?> <span class="rq-badge <?= $bw ?>"><?= $bt ?></span></h3>
                <button type="button" class="rb-x rq-btn kecil" onclick="tutupModal(this)"><i class="ti ti-x"></i></button>
            </div>
            <div class="rq-box-body">
                <div class="rq-meta">Dikirim <?= $tgl($j['dikirim_at']) ?><?= $j['diubah_at'] ? ' · diubah ' . $tgl($j['diubah_at']) : '' ?>
                    <?= $j['direview_at'] ? ' · direview ' . esc($j['reviewer'] ?? '-') . ', ' . $tgl($j['direview_at']) : '' ?></div>
                <dl class="rj-detail">
                    <?php foreach ($fields as $f) :
                        if ($f['tipe'] === 'bagian') : ?>
                            <h4><?= esc($f['label']) ?></h4>
                        <?php continue;
                        endif;
                        $v = $j['isi'][$f['id']] ?? null; ?>
                        <dt><?= esc($f['label']) ?></dt>
                        <?php if ($f['tipe'] === 'file') : ?>
                            <?php if (is_array($v) && !empty($v['file'])) : ?>
                                <dd><i class="ti ti-paperclip"></i>
                                    <a href="<?= site_url('Request/file/' . $j['id'] . '/' . $f['id']) ?>" target="_blank" class="text-sky-500 font-semibold"><?= esc($v['nama'] ?? 'file') ?></a>
                                    · <a href="<?= site_url('Request/file/' . $j['id'] . '/' . $f['id']) ?>?unduh=1" class="text-sky-500">Unduh</a></dd>
                            <?php else : ?>
                                <dd class="kosong">Tidak ada file</dd>
                            <?php endif; ?>
                        <?php else : $t = RF::teksJawaban($f, $v); ?>
                            <dd class="<?= $t === '' ? 'kosong' : '' ?>"><?= $t === '' ? 'Tidak dijawab' : esc($t) ?></dd>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </dl>

                <?php if ($adaPj) : ?>
                    <div class="rq-meta" style="margin-top:16px">
                        <?= $j['approve_oleh'] ? 'Approve: <b>' . esc($j['approver'] ?? '-') . '</b>, ' . $tgl($j['approve_at']) : '' ?>
                        <?= $j['selesai_oleh'] ? ' · Resolved: <b>' . esc($j['resolver'] ?? '-') . '</b>, ' . $tgl($j['selesai_at']) : '' ?>
                        <?php if ($j['catatan_admin']) : ?><br>Catatan: <?= nl2br(esc($j['catatan_admin'])) ?><?php endif; ?>
                    </div>
                <?php endif; ?>

                <?php if ($reviewLama) : ?>
                    <div class="rq-field" style="margin-top:20px">
                        <label class="rq-label">Catatan untuk pengisi <span class="rq-meta">(wajib bila minta revisi)</span></label>
                        <textarea class="rq-input" name="catatan" rows="2" placeholder="Contoh: Foto perangkat kurang jelas, mohon upload ulang"><?= esc($j['catatan_admin'] ?? '') ?></textarea>
                    </div>
                <?php elseif ($tangani && $j['target'] && $j['status'] !== 'selesai') : ?>
                    <div class="rq-field" style="margin-top:20px">
                        <label class="rq-label">Catatan <span class="rq-meta">(wajib bila dibatalkan, terlihat oleh pengisi)</span></label>
                        <textarea class="rq-input" name="catatan" rows="2" placeholder="Contoh: Sudah dikerjakan, perangkat sudah diganti"></textarea>
                    </div>
                <?php endif; ?>
            </div>
            <div class="rq-box-foot">
                <?php if ($reviewLama) : ?>
                    <?php if ($j['status'] !== 'terkirim') : ?>
                        <button type="submit" name="status" value="terkirim" class="rq-btn" style="margin-right:auto">Batalkan review</button>
                    <?php endif; ?>
                    <button type="submit" name="status" value="revisi" class="rq-btn kuning"><i class="ti ti-arrow-back-up"></i> Minta Revisi</button>
                    <button type="submit" name="status" value="disetujui" class="rq-btn hijau"><i class="ti ti-check"></i> Setujui</button>
                <?php elseif ($tangani && $j['target']) : ?>
                    <?php if ($j['status'] !== 'terkirim') : ?>
                        <button type="submit" name="aksi" value="buka" class="rq-btn" style="margin-right:auto" title="Kembalikan ke Menunggu approval"><i class="ti ti-arrow-back-up"></i> Buka lagi</button>
                    <?php endif; ?>
                    <?php if (in_array($j['status'], ['terkirim', 'diproses'], true)) : ?>
                        <button type="submit" name="aksi" value="batal" class="rq-btn merah"><i class="ti ti-circle-x"></i> Batalkan</button>
                    <?php endif; ?>
                    <?php if ($j['status'] === 'terkirim') : ?>
                        <button type="submit" name="aksi" value="approve" class="rq-btn biru"><i class="ti ti-thumb-up"></i> Approve</button>
                    <?php elseif ($j['status'] === 'diproses') : ?>
                        <button type="submit" name="aksi" value="resolve" class="rq-btn hijau"><i class="ti ti-circle-check"></i> Resolved</button>
                    <?php endif; ?>
                <?php else : ?>
                    <button type="button" class="rq-btn" onclick="tutupModal(this)">Tutup</button>
                <?php endif; ?>
            </div>
        </form>
    </div>
<?php endforeach; ?>

<?php if ($tangani) : ?>
    <!-- form proses banyak jawaban (diisi lewat JavaScript dari centang di semua halaman tabel) -->
    <form id="formProses" method="post" action="<?= site_url('Request/tangani/proses') ?>" style="display:none">
        <?= csrf_field() ?>
        <input type="hidden" name="request_id" value="<?= (int) $req['id'] ?>">
        <input type="hidden" name="dari" value="<?= esc($mode, 'attr') ?>">
        <input type="hidden" name="aksi">
        <input type="hidden" name="catatan">
    </form>
<?php endif; ?>

<style>
    .rj-aksi { display: flex; flex-wrap: wrap; gap: 8px; align-items: center; margin-bottom: 14px; padding: 10px 12px; border: 1px dashed #cbd5e1; border-radius: 10px; }
    .dark .rj-aksi { border-color: rgba(255, 255, 255, .15); }
    #tblJawaban input[type=checkbox], #centangSemua { width: 16px; height: 16px; accent-color: #04a9f5; cursor: pointer; }
</style>

<script>
    function pilihTab(nama) {
        document.querySelectorAll('.rq-tab').forEach(t => t.classList.toggle('active', t.dataset.tab === nama));
        document.querySelectorAll('.rq-panel').forEach(p => p.classList.toggle('active', p.id === 'panel-' + nama));
    }
    document.querySelectorAll('.rq-tab').forEach(t => t.addEventListener('click', () => pilihTab(t.dataset.tab)));

    function bukaDetail(id) {
        document.getElementById('detail-' + id).classList.add('show');
        document.body.style.overflow = 'hidden';
    }
    function tutupModal(el) {
        el.closest('.rq-modal').classList.remove('show');
        document.body.style.overflow = '';
    }
    document.querySelectorAll('.rq-modal').forEach(m => m.addEventListener('click', e => { if (e.target === m) tutupModal(m.firstElementChild); }));
    document.addEventListener('keydown', e => {
        if (e.key === 'Escape') document.querySelectorAll('.rq-modal.show').forEach(m => tutupModal(m.firstElementChild));
    });
    // minta revisi / batalkan wajib ada catatan
    document.querySelectorAll('.rq-modal form').forEach(f => f.addEventListener('submit', e => {
        if (e.submitter && e.submitter.value === 'batal' && f.catatan && !f.catatan.value.trim()) {
            e.preventDefault();
            f.catatan.focus();
            Swal.fire({ icon: 'info', title: 'Tulis alasan pembatalan', text: 'Supaya pengisi tahu kenapa dibatalkan.', confirmButtonColor: '#04a9f5' });
            return;
        }
        if (e.submitter && e.submitter.value === 'revisi' && !f.catatan.value.trim()) {
            e.preventDefault();
            f.catatan.focus();
            Swal.fire({ icon: 'info', title: 'Tulis catatan revisi', text: 'Supaya pengisi tahu apa yang harus diperbaiki.', confirmButtonColor: '#04a9f5' });
        }
    }));

    let tabel = null;
    const kolomDikirim = <?= ($tangani ? 1 : 0) + 2 + ($adaPj ? 2 : 0) ?>;
    if (window.jQuery && jQuery.fn.DataTable && document.getElementById('tblJawaban')) {
        tabel = jQuery('#tblJawaban').DataTable({
            order: [[kolomDikirim, 'desc']],
            pageLength: 25,
            scrollX: true,
            dom: 'Bfrtip',
            buttons: [{
                extend: 'excelHtml5',
                text: '<i class="ti ti-file-spreadsheet"></i> Export Excel',
                title: <?= json_encode('Jawaban Request - ' . $req['judul'], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE) ?>,
                exportOptions: { columns: ':not(.noexport)' }
            }],
            columnDefs: [{ targets: 'noexport', orderable: false }],
            language: {
                search: 'Cari:', info: 'Menampilkan _START_–_END_ dari _TOTAL_ jawaban', infoEmpty: 'Tidak ada data',
                zeroRecords: 'Tidak ditemukan', paginate: { previous: '‹', next: '›' }
            }
        });
    }

    <?php if ($tangani) : ?>
    // ===== centang banyak + pilih semua (termasuk baris di halaman tabel lain) =====
    const semuaCentang = () => tabel ? Array.from(tabel.$('input.pilih')) : Array.from(document.querySelectorAll('#tblJawaban input.pilih'));
    function hitungCentang() {
        const semua = semuaCentang();
        const n = semua.filter(c => c.checked).length;
        document.getElementById('jmlCentang').textContent = n;
        const head = document.getElementById('centangSemua');
        head.checked = n > 0 && n === semua.length;
        head.indeterminate = n > 0 && n < semua.length;
    }
    function centangStatus(status) {
        semuaCentang().forEach(c => c.checked = status !== null && c.dataset.status === status);
        hitungCentang();
    }
    document.getElementById('centangSemua').addEventListener('change', e => {
        semuaCentang().forEach(c => c.checked = e.target.checked);
        hitungCentang();
    });
    document.getElementById('tblJawaban').addEventListener('change', e => { if (e.target.classList.contains('pilih')) hitungCentang(); });

    const NAMA_AKSI = { approve: 'Approve', resolve: 'Resolved', batal: 'Batalkan', buka: 'Kembalikan ke Menunggu approval' };
    function prosesTerpilih(aksi) {
        const ids = semuaCentang().filter(c => c.checked).map(c => c.value);
        if (!ids.length) {
            Swal.fire({ icon: 'info', title: 'Belum ada yang dicentang', text: 'Centang jawaban dulu, atau pakai "Pilih semua".', confirmButtonColor: '#04a9f5' });
            return;
        }
        Swal.fire({
            title: NAMA_AKSI[aksi] + ' ' + ids.length + ' jawaban?',
            text: aksi === 'resolve' ? 'Hanya jawaban berstatus Diproses (sudah di-approve) yang diubah.' :
                aksi === 'approve' ? 'Hanya jawaban berstatus Menunggu approval yang diubah.' : '',
            input: aksi === 'buka' ? undefined : 'textarea',
            inputPlaceholder: aksi === 'batal' ? 'Alasan pembatalan (wajib, terlihat oleh pengisi)' : 'Catatan (opsional, terlihat oleh pengisi)',
            inputValidator: v => aksi === 'batal' && !String(v || '').trim() ? 'Alasan pembatalan wajib diisi' : undefined,
            icon: aksi === 'batal' ? 'warning' : 'question',
            showCancelButton: true,
            confirmButtonColor: aksi === 'batal' ? '#dc2626' : '#04a9f5',
            cancelButtonColor: '#6b7280',
            confirmButtonText: 'Ya, ' + NAMA_AKSI[aksi],
            cancelButtonText: 'Batal'
        }).then(r => {
            if (!r.isConfirmed) return;
            const f = document.getElementById('formProses');
            f.aksi.value = aksi;
            f.catatan.value = typeof r.value === 'string' ? r.value : '';
            f.querySelectorAll('input[name="jawaban_id[]"]').forEach(i => i.remove());
            ids.forEach(id => {
                const i = document.createElement('input');
                i.type = 'hidden'; i.name = 'jawaban_id[]'; i.value = id;
                f.appendChild(i);
            });
            f.submit();
        });
    }
    hitungCentang();
    <?php endif; ?>
</script>
<?= view('RequestForm/_bawah') ?>
