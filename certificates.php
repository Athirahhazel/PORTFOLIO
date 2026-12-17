<?php $page = 'certs'; require 'includes/header.php';
$certs = $pdo->query("SELECT * FROM certificates ORDER BY year DESC,id DESC")->fetchAll(); ?>
<section><a class="back" href="portfolio.php">&lsaquo; <?= t('back') ?></a><h2><?= t('h_cert') ?></h2>
  <?php if ($adm): flash(); ?>
  <details class="up"><summary class="btn">+ Muat naik sijil</summary>
    <form method="post" action="manage.php" enctype="multipart/form-data"><?= hid2('addcert', 'certificates.php') ?>
      <label>Nama sijil</label><input name="title" required>
      <label>Penganjur</label><input name="issuer">
      <label>Tahun</label><input name="year" maxlength="10">
      <label>Fail sijil (gambar atau PDF, maksimum 8MB)</label><input type="file" name="file" accept="image/*,application/pdf" required>
      <p style="margin-top:12px"><button class="btn">Muat naik</button></p></form></details>
  <?php endif; ?>
  <?php if (!$certs) echo '<p class="note">'.t('empty').'</p>'; ?>
  <div class="grid">
  <?php foreach ($certs as $c): $img = !preg_match('/\.pdf$/i', $c['file']); ?>
    <article class="card cert">
      <a href="uploads/<?= e($c['file']) ?>" target="_blank" aria-label="<?= e($c['title']) ?>">
        <?php if ($img): ?><img src="uploads/<?= e($c['file']) ?>" alt="<?= e($c['title']) ?>" loading="lazy"><?php else: ?><div class="pdf">PDF</div><?php endif; ?>
      </a>
      <div class="body"><h3><?= e($c['title']) ?></h3><p class="meta"><?= e(trim($c['issuer'].' '.$c['year'])) ?></p><?php delbtn('delcert', $c['id'], 'certificates.php'); ?></div>
    </article>
  <?php endforeach; ?>
  </div>
</section>
<?php require 'includes/footer.php'; ?>
