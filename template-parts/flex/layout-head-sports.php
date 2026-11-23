<?php
/**
 * Centered heading for the sports page.
 */
$heading = get_sub_field('heading');
?>
<?php if ($heading): ?>
  <h1 class="head-sports__heading"><?php echo esc_html($heading); ?></h1>
<?php endif; ?>
