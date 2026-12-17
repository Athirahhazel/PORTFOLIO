<?php $page = 'games'; require 'includes/header.php';
$projs = $pdo->query("SELECT * FROM games ORDER BY sort,id")->fetchAll(); ?>
<section><a class="back" href="portfolio.php">&lsaquo; <?= t('back') ?></a><h2><?= t('h_game') ?></h2>
  <?php if ($adm): flash(); ?>
  <details class="up"><summary class="btn">+ Tambah game</summary>
    <form method="post" action="manage.php" enctype="multipart/form-data"><?= hid2('addgame', 'games.php') ?>
      <label>Nama game</label><input name="title" required>
      <label>Penerangan</label><textarea name="description" rows="2"></textarea>
      <label>Pautan game</label><input name="url" placeholder="https://">
      <label>Tangkapan skrin (upload)</label><input type="file" name="image" accept="image/*">
      <p style="margin-top:12px"><button class="btn">Simpan</button></p></form></details>
  <?php endif; ?>
  <?php if (!$projs) echo '<p class="note">'.t('empty').'</p>'; ?>
  <div class="grid">
  <?php foreach ($projs as $p): ?>
    <article class="card">
      <?php if ($p['image']): ?><img class="shot" src="uploads/<?= e($p['image']) ?>" alt="<?= e(L($p, 'title')) ?>"><?php endif; ?>
      <div class="body">
        <h3><?= e(L($p, 'title')) ?></h3>
        <p><?= e(L($p, 'description')) ?></p>
        <?php if ($p['url']): ?><a class="btn" href="<?= e($p['url']) ?>" target="_blank" rel="noopener"><?= t('open') ?></a><?php endif; ?>
        <?php delbtn('delgame', $p['id'], 'games.php'); ?>
      </div>
    </article>
  <?php endforeach; ?>
  </div>
</section>
<?php require 'includes/footer.php'; ?>
