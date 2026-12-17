<?php $page = 'port'; require 'includes/header.php';
$cats = [
  ['systems.php', t('h_sys'), $pdo->query("SELECT COUNT(*) FROM projects")->fetchColumn()],
  ['games.php', t('h_game'), 0],
  ['videos.php', t('h_vid'), $pdo->query("SELECT COUNT(*) FROM videos")->fetchColumn()],
  ['designs.php', t('h_des'), $pdo->query("SELECT COUNT(*) FROM designs")->fetchColumn()],
  ['certificates.php', t('h_cert'), $pdo->query("SELECT COUNT(*) FROM certificates")->fetchColumn()],
]; ?>
<section><h2><?= t('h_port') ?></h2><p class="sub"><?= t('port_sub') ?></p>
  <div class="cats">
  <?php foreach ($cats as $c): ?>
    <a class="cat" href="<?= $c[0] ?>"><h3><?= e($c[1]) ?></h3></a>
  <?php endforeach; ?>
  </div>
</section>
<?php require 'includes/footer.php'; ?>
