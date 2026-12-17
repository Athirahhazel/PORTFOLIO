<?php $page = 'systems'; require 'includes/header.php';
$projs = $pdo->query("SELECT * FROM projects ORDER BY sort,id")->fetchAll(); ?>
<section><a class="back" href="portfolio.php">&lsaquo; <?= t('back') ?></a><h2><?= t('h_sys') ?></h2>
  <?php if ($adm): flash(); ?>
  <details class="up"><summary class="btn">+ Tambah sistem</summary>
    <form method="post" action="manage.php" enctype="multipart/form-data"><?= hid2('addpro', 'systems.php') ?>
      <label>Nama sistem</label><input name="title" required>
      <label>Penerangan</label><textarea name="description" rows="2"></textarea>
      <label>Pautan sistem</label><input name="url" placeholder="https://">
      <label>Login demo (hanya admin nampak)</label><textarea name="private_info" rows="2"></textarea>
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
        <?php if ($p['private_info']): ?>
          <?php if ($adm): ?>
            <details class="demo"><summary><?= t('demo') ?></summary><p><?= nl2br(e($p['private_info'])) ?></p></details>
          <?php else: ?>
            <p class="note"><?= t('demo_hint') ?></p>
          <?php endif; ?>
        <?php endif; ?>
        <?php delbtn('delpro', $p['id'], 'systems.php'); ?>
      </div>
    </article>
  <?php endforeach; ?>
  </div>
</section>
<?php require 'includes/footer.php'; ?>
