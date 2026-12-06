<?php
$pengurus = site('pengurus');
$ketum = $pengurus[0];
$ketua = array_values(array_filter($pengurus, fn ($p) => str_starts_with($p['jabatan'], 'Ketua ') && $p['organ'] === 'Pengurus' && $p !== $ketum));
$lain = array_values(array_filter($pengurus, fn ($p) => in_array($p['jabatan'], ['Sekretaris', 'Bendahara'], true)));
$pengawas = array_values(array_filter($pengurus, fn ($p) => $p['organ'] === 'Pengawas'));

$heroEyebrow = 'Struktur Organisasi';
$heroTitle = 'Susunan Organ Perkumpulan';
$heroLead = 'Sesuai Lampiran Keputusan Menteri Hukum dan HAM RI Nomor AHU-0000144.AH.01.07.TAHUN 2023.';
require APP_ROOT . '/app/views/partials/page-hero.php';

$card = function (array $p, string $class = '') {
    $inisial = implode('', array_map(fn ($w) => mb_substr($w, 0, 1), array_slice(preg_split('/\s+/', preg_replace('/,.*$/', '', $p['nama'])), 0, 2)));
    return '<div class="person ' . $class . '"><span class="avatar" aria-hidden="true">' . e($inisial) . '</span>'
        . '<p class="person-role">' . e($p['jabatan']) . '</p><p class="person-name">' . e($p['nama']) . '</p></div>';
};
?>

<section class="section">
    <div class="container">
        <div class="org-chart reveal" role="list" aria-label="Bagan pengurus">
            <div class="org-level" role="listitem"><?= $card($ketum, 'lead') ?></div>
            <div class="org-level" role="listitem"><?php foreach ($ketua as $p) echo $card($p); ?></div>
            <div class="org-level" role="listitem"><?php foreach ($lain as $p) echo $card($p); ?></div>
        </div>
        <div class="org-pengawas reveal">
            <p class="eyebrow">Organ Pengawas</p>
            <?php foreach ($pengawas as $p) echo $card($p, 'pengawas'); ?>
        </div>
    </div>
</section>

<section class="section section-alt" aria-labelledby="tugas">
    <div class="container">
        <div class="section-head reveal">
            <p class="eyebrow">Tata Kerja</p>
            <h2 class="section-title" id="tugas">Tugas &amp; Fungsi Jabatan</h2>
            <p class="section-desc">Ringkasan kewenangan, tanggung jawab, tugas, dan fungsi setiap jabatan dalam Dewan Pimpinan Pengurus Pusat.</p>
        </div>
        <div class="jabatan-grid">
            <?php foreach (site('jabatan') as $i => $j): ?>
                <article class="jabatan-card reveal" style="--d: <?= $i % 2 ?>">
                    <span class="jabatan-abbr"><?= e($j['singkat']) ?></span>
                    <h3><?= e($j['nama']) ?></h3>
                    <p><?= e($j['tugas']) ?></p>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>
