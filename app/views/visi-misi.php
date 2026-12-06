<?php
$heroEyebrow = 'Arah Organisasi';
$heroTitle = 'Visi, Misi, Maksud & Tujuan';
$heroLead = 'Sebagaimana tertuang dalam Anggaran Dasar BAB IV dan BAB V.';
require APP_ROOT . '/app/views/partials/page-hero.php';
?>

<section class="visi-band" aria-labelledby="visi">
    <div class="surya-ornament" aria-hidden="true"></div>
    <div class="container narrow reveal">
        <p class="eyebrow" id="visi">Visi</p>
        <blockquote class="visi-quote"><?= e(site('visi')) ?></blockquote>
    </div>
</section>

<section class="section" aria-labelledby="misi">
    <div class="container narrow">
        <div class="section-head reveal">
            <p class="eyebrow">Misi</p>
            <h2 class="section-title" id="misi">Menghimpun, Membina, Menggerakkan</h2>
        </div>
        <p class="misi-text reveal"><?= e(site('misi')) ?></p>
        <ul class="chips center-chips reveal">
            <?php foreach (['Perlindungan', 'Pelestarian', 'Penyelamatan', 'Pengamanan', 'Pengembangan', 'Pemanfaatan'] as $c): ?>
                <li><?= e($c) ?></li>
            <?php endforeach; ?>
        </ul>
        <div class="trisakti reveal">
            <div><span>Berdaulat</span>secara politik</div>
            <div><span>Berdikari</span>secara ekonomi</div>
            <div><span>Berkepribadian</span>dalam kebudayaan</div>
        </div>
    </div>
</section>

<section class="section section-alt" aria-labelledby="maksud">
    <div class="container two-col">
        <div class="reveal">
            <p class="eyebrow">Pasal 7</p>
            <h2 class="section-title" id="maksud">Maksud</h2>
            <ol class="num-list">
                <?php foreach (site('maksud') as $m): ?><li><?= e($m) ?></li><?php endforeach; ?>
            </ol>
        </div>
        <div class="reveal" style="--d: 1">
            <p class="eyebrow">Pasal 8</p>
            <h2 class="section-title">Tujuan</h2>
            <ol class="num-list">
                <?php foreach (site('tujuan') as $t): ?><li><?= e($t) ?></li><?php endforeach; ?>
            </ol>
        </div>
    </div>
</section>
