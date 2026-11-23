<?php
/**
 * Responsive grid of sports with an image, title, and optional link.
 */
$sports = get_sub_field('sports');
?>
<?php if (is_array($sports) && $sports): ?>
  <div class="body-sports__grid">
    <?php foreach ($sports as $sport): ?>
      <?php
      $image_id = isset($sport['image']) ? $sport['image'] : 0;
      $title    = isset($sport['title']) ? $sport['title'] : '';
      $link     = isset($sport['link']) && is_array($sport['link']) ? $sport['link'] : [];
      $url      = !empty($link['url']) ? $link['url'] : '';
      $target   = !empty($link['target']) ? $link['target'] : '_self';
      $rel      = $target === '_blank' ? 'noopener noreferrer' : '';
      $tag      = $url ? 'a' : 'div';

      if (!$image_id && !$title) {
        continue;
      }
      ?>
      <<?php echo tag_escape($tag); ?> class="body-sports__card"<?php if ($url): ?> href="<?php echo esc_url($url); ?>" target="<?php echo esc_attr($target); ?>" rel="<?php echo esc_attr($rel); ?>"<?php endif; ?>>
        <?php
        if ($image_id) {
          echo wp_get_attachment_image($image_id, 'large', false, [
            'class'    => 'body-sports__image',
            'loading'  => 'lazy',
            'decoding' => 'async',
          ]);
        }
        ?>
        <?php if ($title): ?>
          <span class="body-sports__title"><?php echo esc_html($title); ?></span>
        <?php endif; ?>
      </<?php echo tag_escape($tag); ?>>
    <?php endforeach; ?>
  </div>
<?php endif; ?>