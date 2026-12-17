<?php $page = 'designs'; require 'includes/header.php';
$dess = $pdo->query("SELECT * FROM designs ORDER BY id DESC")->fetchAll(); ?>
<section><a class="back" href="portfolio.php">&lsaquo; <?= t('back') ?></a><h2><?= t('h_des') ?></h2>
  <?php if ($adm): flash(); ?>
  <details class="up"><summary class="btn">+ Muat naik poster</summary>
    <form method="post" action="manage.php" enctype="multipart/form-data"><?= hid2('adddes', 'designs.php') ?>
      <label>Keterangan (pilihan)</label><input name="title">
      <label>Gambar poster (jpg, png, webp, gif)</label><input type="file" name="file" accept="image/*" required>
      <p style="margin-top:12px"><button class="btn">Muat naik</button></p></form></details>
  <?php endif; ?>
  <?php if (!$dess) echo '<p class="note">'.t('empty').'</p>'; ?>
  <div class="grid des">
  <?php foreach ($dess as $d): ?>
    <article class="card des">
      <a href="uploads/<?= e($d['file']) ?>" target="_blank"><img src="uploads/<?= e($d['file']) ?>" alt="<?= e($d['title']) ?>" loading="lazy"></a>
      <?php if ($d['title'] || $adm): ?><div class="body"><?php if ($d['title']): ?><p class="meta"><?= e($d['title']) ?></p><?php endif; ?><?php delbtn('deldes', $d['id'], 'designs.php'); ?></div><?php endif; ?>
    </article>
  <?php endforeach; ?>
  </div>
</section>
<?php require 'includes/footer.php'; ?>
