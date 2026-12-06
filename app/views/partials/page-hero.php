<?php /** @var string $heroEyebrow @var string $heroTitle @var string $heroLead */ ?>
<section class="page-hero">
    <div class="surya-ornament" aria-hidden="true"></div>
    <div class="container narrow">
        <p class="eyebrow"><?= e($heroEyebrow) ?></p>
        <h1 class="page-title"><?= e($heroTitle) ?></h1>
        <?php if (!empty($heroLead)): ?><p class="page-lead"><?= e($heroLead) ?></p><?php endif; ?>
    </div>
</section>
