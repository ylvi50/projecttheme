<?php
/**
 * Booking information, opening hours, and linked activity cards.
 */
$heading      = get_sub_field('heading');
$intro        = get_sub_field('intro');
$contact_name = get_sub_field('contact_name');
$phone        = get_sub_field('phone');
$email        = get_sub_field('email');
$cta          = get_sub_field('cta');
$opening_hours = get_sub_field('opening_hours');
$activity_cards = get_sub_field('activity_cards');
$hours_heading_tag = $heading ? 'h3' : 'h2';

$cta_url    = is_array($cta) && !empty($cta['url']) ? $cta['url'] : '';
$cta_title  = is_array($cta) && !empty($cta['title']) ? $cta['title'] : '';
$cta_target = is_array($cta) && !empty($cta['target']) ? $cta['target'] : '_self';
$cta_rel    = $cta_target === '_blank' ? 'noopener noreferrer' : '';
?>
<div class="body__content">
  <div class="body__booking">
    <div class="body__contact">
      <?php if ($heading): ?>
        <h2 class="body__heading"><?php echo esc_html($heading); ?></h2>
      <?php endif; ?>

      <?php if ($intro): ?>
        <p class="body__intro"><?php echo nl2br(esc_html($intro)); ?></p>
      <?php endif; ?>

      <div class="body__contact-details">
        <div class="body__contact-info">
          <?php if ($contact_name): ?>
            <p class="body__contact-name"><?php echo esc_html($contact_name); ?></p>
          <?php endif; ?>

          <?php if ($phone): ?>
            <a class="body__contact-link" href="tel:<?php echo esc_attr(preg_replace('/[^0-9+]/', '', $phone)); ?>">
              <span class="body__contact-icon" aria-hidden="true">&#9742;</span>
              <span><?php echo esc_html($phone); ?></span>
            </a>
          <?php endif; ?>

          <?php if ($email): ?>
            <a class="body__contact-link" href="mailto:<?php echo esc_attr(sanitize_email($email)); ?>">
              <span class="body__contact-icon" aria-hidden="true">&#9993;</span>
              <span><?php echo esc_html($email); ?></span>
            </a>
          <?php endif; ?>
        </div>

        <?php if ($cta_url): ?>
          <a
            class="body__cta"
            href="<?php echo esc_url($cta_url); ?>"
            target="<?php echo esc_attr($cta_target); ?>"
            rel="<?php echo esc_attr($cta_rel); ?>"
          >
            <?php echo esc_html($cta_title ?: __('Contact', 'projecttheme')); ?>
          </a>
        <?php endif; ?>
      </div>
    </div>

    <?php if (is_array($opening_hours) && $opening_hours): ?>
      <div class="body__hours" data-opening-hours>
        <<?php echo tag_escape($hours_heading_tag); ?> class="body__hours-heading"><?php echo esc_html__('Opening times', 'projecttheme'); ?></<?php echo tag_escape($hours_heading_tag); ?>>
        <p
          class="body__open-status"
          data-opening-status
          data-open-label="<?php esc_attr_e('Open now', 'projecttheme'); ?>"
          data-open-until-label="<?php esc_attr_e('Open now - until %s', 'projecttheme'); ?>"
          data-closed-label="<?php esc_attr_e('Closed', 'projecttheme'); ?>"
          data-unknown-label="<?php esc_attr_e('Opening status unavailable', 'projecttheme'); ?>"
          role="status"
          aria-live="polite"
          hidden
        ></p>
        <div class="body__hours-list">
          <?php foreach ($opening_hours as $hour): ?>
            <?php
            $day   = isset($hour['day']) ? $hour['day'] : '';
            $times = isset($hour['hours']) ? $hour['hours'] : '';
            if (!$day && !$times) {
              continue;
            }
            ?>
            <div class="body__hours-row" data-opening-row data-opening-day="<?php echo esc_attr($day); ?>" data-opening-times="<?php echo esc_attr($times); ?>">
              <span><?php echo esc_html($day); ?></span>
              <span><?php echo esc_html($times); ?></span>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    <?php endif; ?>
  </div>

  <?php if (is_array($activity_cards) && $activity_cards): ?>
    <div class="body__activities">
      <?php foreach ($activity_cards as $card): ?>
        <?php
        $image_id = isset($card['image']) ? $card['image'] : 0;
        $title    = isset($card['title']) ? $card['title'] : '';
        $link     = isset($card['link']) && is_array($card['link']) ? $card['link'] : [];
        $link_url = !empty($link['url']) ? $link['url'] : '';
        $target   = !empty($link['target']) ? $link['target'] : '_self';
        $tag      = $link_url ? 'a' : 'div';
        $rel      = $target === '_blank' ? 'noopener noreferrer' : '';
        ?>
        <<?php echo tag_escape($tag); ?> class="body__activity"<?php if ($link_url): ?> href="<?php echo esc_url($link_url); ?>" target="<?php echo esc_attr($target); ?>" rel="<?php echo esc_attr($rel); ?>"<?php endif; ?>>
          <?php
          if ($image_id) {
            echo wp_get_attachment_image($image_id, 'large', false, [
              'class'    => 'body__activity-image',
              'loading'  => 'lazy',
              'decoding' => 'async',
            ]);
          }
          ?>
          <?php if ($title): ?>
            <span class="body__activity-title"><?php echo esc_html($title); ?></span>
          <?php endif; ?>
        </<?php echo tag_escape($tag); ?>>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
</div>
