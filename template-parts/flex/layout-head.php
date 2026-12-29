<?php
/**
 * Full-width hero with a centered heading and optional decorative image.
 */
$heading    = get_sub_field('heading');
$subheading = get_sub_field('subheading');
$image_id   = get_sub_field('image');
?>
<div class="head__content">
  <?php
  if ($image_id) {
    echo wp_get_attachment_image($image_id, 'full', false, [
      'class'       => 'head__image',
      'alt'         => '',
      'aria-hidden' => 'true',
      'loading'     => 'eager',
      'decoding'    => 'async',
    ]);
  }
  ?>
  <div class="head__copy">
    <?php if ($subheading): ?>
      <h1 class="head__subheading"><?php echo esc_html($subheading); ?></h1>
      <?php if ($heading): ?>
        <h2 class="head__heading"><?php echo esc_html($heading); ?></h2>
      <?php endif; ?>
    <?php elseif ($heading): ?>
      <h1 class="head__heading"><?php echo esc_html($heading); ?></h1>
    <?php endif; ?>
  </div>
</div>
