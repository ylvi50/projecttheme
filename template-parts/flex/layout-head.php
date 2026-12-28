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
  <?php if (is_front_page() || is_page('home')): ?>
    <svg class="head__field-lines" viewBox="0 0 1440 800" aria-hidden="true" focusable="false">
      <rect pathLength="1" x="48" y="48" width="1344" height="704" rx="8"></rect>
      <path pathLength="1" d="M720 48v704"></path>
      <circle pathLength="1" cx="720" cy="400" r="108"></circle>
      <path pathLength="1" d="M48 250h190v300H48M1392 250h-190v300h190"></path>
      <path pathLength="1" d="M48 312h84v176H48M1392 312h-84v176h84"></path>
    </svg>
  <?php endif; ?>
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
