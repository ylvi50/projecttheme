<?php
/**
 * Interactive photo galleries for the halls and other premises.
 */
$heading       = get_sub_field('heading');
$halls_heading = get_sub_field('halls_heading');
$halls         = get_sub_field('halls');
$areas_heading = get_sub_field('areas_heading');
$areas_rooms   = get_sub_field('areas_rooms');

$halls       = is_array($halls) ? $halls : [];
$areas_rooms = is_array($areas_rooms) ? $areas_rooms : [];
$groups      = [
  [
    'key'     => 'halls',
    'heading' => $halls_heading,
    'items'   => $halls,
  ],
  [
    'key'     => 'areas',
    'heading' => $areas_heading,
    'items'   => $areas_rooms,
  ],
];

$time_table_url = projecttheme_get_time_table_url();
?>
<div class="body-premises">
  <?php if ($heading): ?>
    <h1 class="body-premises__heading"><?php echo esc_html($heading); ?></h1>
  <?php endif; ?>

  <?php if ($halls || $areas_rooms): ?>
    <div class="body-premises__filters" role="group" aria-label="<?php esc_attr_e('Filter premises by category', 'projecttheme'); ?>">
      <button type="button" class="is-active" data-premises-filter="all" aria-pressed="true"><?php esc_html_e('All', 'projecttheme'); ?></button>
      <?php if ($halls): ?>
        <button type="button" data-premises-filter="halls" aria-pressed="false"><?php esc_html_e('Halls', 'projecttheme'); ?></button>
      <?php endif; ?>
      <?php if ($areas_rooms): ?>
        <button type="button" data-premises-filter="areas" aria-pressed="false"><?php esc_html_e('Areas & Rooms', 'projecttheme'); ?></button>
      <?php endif; ?>
    </div>
  <?php endif; ?>

  <?php foreach ($groups as $group): ?>
    <?php if ($group['items']): ?>
      <section class="body-premises__group" data-premises-group="<?php echo esc_attr($group['key']); ?>">
        <?php if ($group['heading']): ?>
          <h2 class="body-premises__group-heading"><?php echo esc_html($group['heading']); ?></h2>
        <?php endif; ?>
        <div class="body-premises__grid">
          <?php foreach ($group['items'] as $item): ?>
            <?php
            $image_id  = isset($item['image']) ? absint($item['image']) : 0;
            $title     = isset($item['title']) ? trim($item['title']) : '';
            $size      = isset($item['size']) ? trim((string) $item['size']) : '';
            $floor     = isset($item['floor']) ? trim($item['floor']) : '';
            $equipment = isset($item['equipment']) ? trim($item['equipment']) : '';
            $capacity  = isset($item['capacity']) ? absint($item['capacity']) : 0;
            if (!$image_id && !$title) {
              continue;
            }
            $room_url = $title ? add_query_arg('room', $title, $time_table_url) : $time_table_url;
            ?>
            <figure class="body-premises__card">
              <button
                type="button"
                class="body-premises__card-trigger"
                data-premises-open
                data-premises-name="<?php echo esc_attr($title); ?>"
                data-premises-size="<?php echo esc_attr($size); ?>"
                data-premises-floor="<?php echo esc_attr($floor); ?>"
                data-premises-equipment="<?php echo esc_attr($equipment); ?>"
                data-premises-capacity="<?php echo esc_attr($capacity); ?>"
                data-premises-url="<?php echo esc_url($room_url); ?>"
                aria-haspopup="dialog"
                aria-label="<?php echo esc_attr($title ? sprintf(__('View details for %s', 'projecttheme'), $title) : __('View premise details', 'projecttheme')); ?>"
              >
                <span class="body-premises__image-wrap">
                  <?php
                  if ($image_id) {
                    echo wp_get_attachment_image($image_id, 'large', false, [
                      'class'    => 'body-premises__image',
                      'loading'  => 'lazy',
                      'decoding' => 'async',
                    ]);
                  }
                  ?>
                  <?php if ($capacity): ?>
                    <span class="body-premises__badge">
                      <?php
                      $capacity_label = $capacity === 1
                        ? __('Capacity: %d person', 'projecttheme')
                        : __('Capacity: %d people', 'projecttheme');
                      echo esc_html(sprintf($capacity_label, $capacity));
                      ?>
                    </span>
                  <?php endif; ?>
                </span>
                <?php if ($title): ?>
                  <span class="body-premises__caption"><?php echo esc_html($title); ?></span>
                <?php endif; ?>
              </button>
            </figure>
          <?php endforeach; ?>
        </div>
      </section>
    <?php endif; ?>
  <?php endforeach; ?>

  <?php $dialog_heading_id = wp_unique_id('premises-dialog-heading-'); ?>
  <dialog
    class="body-premises__dialog"
    data-premises-dialog
    data-empty-label="<?php echo esc_attr__('Not specified', 'projecttheme'); ?>"
    data-size-unit="<?php echo esc_attr__('m²', 'projecttheme'); ?>"
    data-person-one="<?php echo esc_attr__('person', 'projecttheme'); ?>"
    data-person-many="<?php echo esc_attr__('people', 'projecttheme'); ?>"
    aria-labelledby="<?php echo esc_attr($dialog_heading_id); ?>"
  >
    <div class="body-premises__dialog-content">
      <button type="button" class="body-premises__dialog-close" data-premises-close aria-label="<?php esc_attr_e('Close details', 'projecttheme'); ?>">&times;</button>
      <h2 id="<?php echo esc_attr($dialog_heading_id); ?>" data-premises-title></h2>
      <dl>
        <div><dt><?php esc_html_e('Size', 'projecttheme'); ?></dt><dd data-premises-size></dd></div>
        <div><dt><?php esc_html_e('Flooring', 'projecttheme'); ?></dt><dd data-premises-floor></dd></div>
        <div><dt><?php esc_html_e('Equipment', 'projecttheme'); ?></dt><dd data-premises-equipment></dd></div>
        <div><dt><?php esc_html_e('Max. persons', 'projecttheme'); ?></dt><dd data-premises-capacity></dd></div>
      </dl>
      <a class="body-premises__availability-link" data-premises-availability href="<?php echo esc_url($time_table_url); ?>">
        <?php esc_html_e('Check availability', 'projecttheme'); ?>
      </a>
    </div>
  </dialog>
</div>
