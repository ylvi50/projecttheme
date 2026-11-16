<?php
/**
 * Bild links – Text rechts
 * Felder: image (ID), headline (text), text (wysiwyg)
 */


$img_id   = get_sub_field('image');
$headline = get_sub_field('heading');
$body     = get_sub_field('body');

?>
<div class="row align-items-center g-5">
  <div class="col-md-6">
    <?php
    if ($img_id) {
      echo wp_get_attachment_image($img_id, 'large', false, [
        'class'    => 'first_try__image img-fluid',
        'loading'  => 'lazy',
        'decoding' => 'async',
      ]);
    }
    ?>
  </div>
  <div class="col-md-6">
    <?php if ($headline): ?><h2 class="first_try__heading mb-3"><?php echo esc_html($headline); ?></h2><?php endif; ?>
    <?php if ($body): ?><div class="first_try__body rte"><?php echo wp_kses_post($body); ?></div><?php endif; ?>
  </div>
</div>