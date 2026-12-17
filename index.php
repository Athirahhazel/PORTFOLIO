<?php $page = 'home'; require 'includes/header.php'; ?>
<header class="hero">
  <div class="panel">
  <?php if ($P['photo']): ?>
    <img class="avatar" src="uploads/<?= e($P['photo']) ?>" alt="<?= e($P['name']) ?>">
  <?php else: ?>
    <div class="avatar ph"><?= e(mb_substr($P['name'], 0, 1)) ?></div>
  <?php endif; ?>
  <p class="hi"><?= t('hi') ?></p>
  <h1><?= e($P['name']) ?></h1>
  <p class="role"><?= e(L($P, 'title')) ?></p>
  <a class="btn" href="portfolio.php"><?= t('n_port') ?></a>
  <a class="btn alt" href="about.php"><?= t('btn_about') ?></a>
  <?php if ($P['cv']): ?><a class="btn alt" href="uploads/<?= e($P['cv']) ?>" target="_blank"><?= t('cv') ?></a><?php endif; ?>
  </div>
  <img class="scene" src="assets/scene.svg" alt="">
</header>
<?php require 'includes/footer.php'; ?>
