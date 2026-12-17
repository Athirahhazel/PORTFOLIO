<?php $page = 'contact'; require 'includes/header.php';
$wa = preg_replace('/\D/', '', $P['phone']); if ($wa && $wa[0] === '0') $wa = '6'.$wa; ?>
<section><h2><?= t('h_contact') ?></h2>
  <div class="contact">
    <?php if ($P['email']): ?><a href="mailto:<?= e($P['email']) ?>"><?= e($P['email']) ?></a><?php endif; ?>
    <?php if ($P['phone']): ?><a href="tel:<?= e($P['phone']) ?>"><?= e($P['phone']) ?></a><a href="https://wa.me/<?= e($wa) ?>" target="_blank" rel="noopener"><?= t('wa') ?></a><?php endif; ?>
    <?php if ($P['location']): ?><p><?= e($P['location']) ?></p><?php endif; ?>
  </div>
</section>
<?php require 'includes/footer.php'; ?>
