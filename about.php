<?php $page = 'about'; require 'includes/header.php';
$skills = $pdo->query("SELECT * FROM skills ORDER BY id")->fetchAll(); ?>
<section><h2><?= t('h_about') ?></h2><p class="about"><?= nl2br(e(L($P, 'about'))) ?></p></section>
<section><h2><?= t('h_skills') ?></h2>
  <div class="chips"><?php foreach ($skills as $s): ?><span class="chip"><?= e($s['name']) ?></span><?php endforeach; ?></div>
</section>
<?php require 'includes/footer.php'; ?>
