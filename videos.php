<?php $page = 'videos'; require 'includes/header.php';
$vids = $pdo->query("SELECT * FROM videos ORDER BY id DESC")->fetchAll(); ?>
<section><a class="back" href="portfolio.php">&lsaquo; <?= t('back') ?></a><h2><?= t('h_vid') ?></h2>
  <?php if ($adm): flash(); ?>
  <details class="up"><summary class="btn">+ Muat naik video</summary>
    <form method="post" action="manage.php" enctype="multipart/form-data"><?= hid2('addvid', 'videos.php') ?>
      <label>Tajuk video</label><input name="title" required>
      <label>Penerangan (pilihan)</label><textarea name="description" rows="2"></textarea>
      <label>Fail video (mp4 / webm / mov)</label><input type="file" name="file" accept="video/*" required>
      <p class="note">Had saiz ikut php.ini (lihat BACA_DULU.txt).</p>
      <p style="margin-top:12px"><button class="btn">Muat naik</button></p></form></details>
  <?php endif; ?>
  <?php if (!$vids) echo '<p class="note">'.t('empty').'</p>'; ?>
  <div class="grid">
  <?php foreach ($vids as $v): ?>
    <article class="card">
      <video controls playsinline preload="metadata" src="uploads/<?= e($v['file']) ?>"></video>
      <div class="body"><h3><?= e(L($v, 'title')) ?></h3><?php if (L($v, 'description')): ?><p><?= e(L($v, 'description')) ?></p><?php endif; ?>
      <?php delbtn('delvid', $v['id'], 'videos.php'); ?></div>
    </article>
  <?php endforeach; ?>
  </div>
</section>
<?php require 'includes/footer.php'; ?>
