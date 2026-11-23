<?php
/**
 * Contact, social links, and sponsor links.
 */
$contact_heading = get_sub_field('contact_heading');
$address         = get_sub_field('address');
$phone           = get_sub_field('phone');
$email           = get_sub_field('email');
$social_heading  = get_sub_field('social_heading');
$social_links    = get_sub_field('social_links');
$sponsor_heading = get_sub_field('sponsor_heading');
$sponsors        = get_sub_field('sponsors');

$social_icons = [
  'instagram' => '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><rect x="3" y="3" width="18" height="18" rx="5"></rect><circle cx="12" cy="12" r="4"></circle><circle class="footer-module__icon-dot" cx="18" cy="6" r="1"></circle></svg>',
  'facebook'  => '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M14 21v-8h3l.5-4H14V7c0-1.2.4-2 2-2h1.7V1.4C17 1.2 15.8 1 14.5 1 11 1 9 3.1 9 6.8V9H6v4h3v8z"></path></svg>',
  'youtube'   => '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><rect x="2" y="5" width="20" height="14" rx="4"></rect><path class="footer-module__icon-play" d="m10 9 5 3-5 3z"></path></svg>',
];
?>
<div class="footer-module__pattern" aria-hidden="true"></div>
<div class="footer-module__columns">
  <section class="footer-module__column">
    <?php if ($contact_heading): ?>
      <h2 class="footer-module__heading"><?php echo esc_html($contact_heading); ?></h2>
    <?php endif; ?>

    <address class="footer-module__contact">
      <?php if ($address): ?>
        <span><?php echo nl2br(esc_html($address)); ?></span>
      <?php endif; ?>
      <?php if ($phone): ?>
        <a href="tel:<?php echo esc_attr(preg_replace('/[^0-9+]/', '', $phone)); ?>"><?php echo esc_html($phone); ?></a>
      <?php endif; ?>
      <?php if ($email): ?>
        <a href="mailto:<?php echo esc_attr(sanitize_email($email)); ?>"><?php echo esc_html($email); ?></a>
      <?php endif; ?>
    </address>
  </section>

  <section class="footer-module__column">
    <?php if ($social_heading): ?>
      <h2 class="footer-module__heading"><?php echo esc_html($social_heading); ?></h2>
    <?php endif; ?>

    <?php if (is_array($social_links) && $social_links): ?>
      <ul class="footer-module__socials">
        <?php foreach ($social_links as $social): ?>
          <?php
          $platform = isset($social['platform']) ? $social['platform'] : '';
          $label    = !empty($social['label']) ? $social['label'] : ucfirst($platform);
          $url      = isset($social['url']) ? $social['url'] : '';
          if (!$url) {
            continue;
          }
          ?>
          <li>
            <a class="footer-module__social-link" href="<?php echo esc_url($url); ?>" target="_blank" rel="noopener noreferrer" aria-label="<?php echo esc_attr($label); ?>">
              <?php if (isset($social_icons[$platform])): ?>
                <?php echo $social_icons[$platform]; ?>
              <?php else: ?>
                <span class="footer-module__social-text" aria-hidden="true"><?php echo esc_html($label); ?></span>
              <?php endif; ?>
            </a>
          </li>
        <?php endforeach; ?>
      </ul>
    <?php endif; ?>
  </section>

  <section class="footer-module__column">
    <?php if ($sponsor_heading): ?>
      <h2 class="footer-module__heading"><?php echo esc_html($sponsor_heading); ?></h2>
    <?php endif; ?>

    <?php if (is_array($sponsors) && $sponsors): ?>
      <ul class="footer-module__sponsors">
        <?php foreach ($sponsors as $sponsor): ?>
          <?php
          $name = isset($sponsor['name']) ? $sponsor['name'] : '';
          $url  = isset($sponsor['url']) ? $sponsor['url'] : '';
          if (!$name) {
            continue;
          }
          ?>
          <li>
            <?php if ($url): ?>
              <a href="<?php echo esc_url($url); ?>" target="_blank" rel="noopener noreferrer"><?php echo esc_html($name); ?></a>
            <?php else: ?>
              <?php echo esc_html($name); ?>
            <?php endif; ?>
          </li>
        <?php endforeach; ?>
      </ul>
    <?php endif; ?>
  </section>
</div>
