<?php
/**
 * Photo galleries for the halls and other premises.
 */
$heading       = get_sub_field('heading');
$halls_heading = get_sub_field('halls_heading');
$halls         = get_sub_field('halls');
$areas_heading = get_sub_field('areas_heading');
$areas_rooms   = get_sub_field('areas_rooms');

$halls       = is_array($halls) ? $halls : [];
$areas_rooms = is_array($areas_rooms) ? $areas_rooms : [];
?>
<div class="body-premises">
  <?php if ($heading): ?>
    <h1 class="body-premises__heading"><?php echo esc_html($heading); ?></h1>
  <?php endif; ?>

  <?php if ($halls): ?>
    <section class="body-premises__group">
      <?php if ($halls_heading): ?>
        <h2 class="body-premises__group-heading"><?php echo esc_html($halls_heading); ?></h2>
      <?php endif; ?>
      <div class="body-premises__grid">
        <?php foreach ($halls as $hall): ?>
          <?php
          $image_id = isset($hall['image']) ? $hall['image'] : 0;
          $title    = isset($hall['title']) ? $hall['title'] : '';
          if (!$image_id && !$title) {
            continue;
          }
          ?>
          <figure class="body-premises__card">
            <?php
            if ($image_id) {
              echo wp_get_attachment_image($image_id, 'large', false, [
                'class'    => 'body-premises__image',
                'loading'  => 'lazy',
                'decoding' => 'async',
              ]);
            }
            ?>
            <?php if ($title): ?>
              <figcaption class="body-premises__caption"><?php echo esc_html($title); ?></figcaption>
            <?php endif; ?>
          </figure>
        <?php endforeach; ?>
      </div>
    </section>
  <?php endif; ?>

  <?php if ($areas_rooms): ?>
    <section class="body-premises__group">
      <?php if ($areas_heading): ?>
        <h2 class="body-premises__group-heading"><?php echo esc_html($areas_heading); ?></h2>
      <?php endif; ?>
      <div class="body-premises__grid">
        <?php foreach ($areas_rooms as $area): ?>
          <?php
          $image_id = isset($area['image']) ? $area['image'] : 0;
          $title    = isset($area['title']) ? $area['title'] : '';
          if (!$image_id && !$title) {
            continue;
          }
          ?>
          <figure class="body-premises__card">
            <?php
            if ($image_id) {
              echo wp_get_attachment_image($image_id, 'large', false, [
                'class'    => 'body-premises__image',
                'loading'  => 'lazy',
                'decoding' => 'async',
              ]);
            }
            ?>
            <?php if ($title): ?>
              <figcaption class="body-premises__caption"><?php echo esc_html($title); ?></figcaption>
            <?php endif; ?>
          </figure>
        <?php endforeach; ?>
      </div>
    </section>
  <?php endif; ?>
</div>
