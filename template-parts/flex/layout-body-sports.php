<?php
/**
 * Searchable sports cards with details and timetable links.
 */
$sports = get_sub_field('sports');
$sports = is_array($sports) ? $sports : [];

$category_labels = [
  'ball_sports'      => __('Ball sports', 'projecttheme'),
  'martial_arts'     => __('Martial arts', 'projecttheme'),
  'dance_gymnastics' => __('Dance & Gymnastics', 'projecttheme'),
  'fitness'          => __('Fitness', 'projecttheme'),
  'other'            => __('Other', 'projecttheme'),
];
$setting_labels = [
  'indoor'  => __('Indoor', 'projecttheme'),
  'outdoor' => __('Outdoor', 'projecttheme'),
  'both'    => __('Indoor & Outdoor', 'projecttheme'),
];
$sport_cards       = [];
$active_categories = [];
$active_settings   = [];

foreach ($sports as $sport) {
  $image_id = isset($sport['image']) ? absint($sport['image']) : 0;
  $title    = isset($sport['title']) ? trim($sport['title']) : '';
  if (!$image_id && !$title) {
    continue;
  }

  $category = isset($sport['category']) && is_string($sport['category']) ? $sport['category'] : '';
  if (!isset($category_labels[$category])) {
    $normalized_title = strtolower(remove_accents($title));
    if (preg_match('/boxing|karate|judo|taekwondo|kickboxing|wrestling|martial/', $normalized_title)) {
      $category = 'martial_arts';
    } elseif (preg_match('/dance|dancing|ballet|gymnastics|zumba/', $normalized_title)) {
      $category = 'dance_gymnastics';
    } elseif (preg_match('/basketball|volleyball|football|soccer|handball|badminton|badmiton|lacrosse|tennis|hockey|floorball|squash|pickleball/', $normalized_title)) {
      $category = 'ball_sports';
    } elseif (preg_match('/fitness|yoga|pilates|crossfit|gym/', $normalized_title)) {
      $category = 'fitness';
    } else {
      $category = 'other';
    }
  }

  $setting = isset($sport['setting']) && is_string($sport['setting']) && isset($setting_labels[$sport['setting']])
    ? $sport['setting']
    : '';
  $link    = isset($sport['link']) && is_array($sport['link']) ? $sport['link'] : [];
  $target  = !empty($link['target']) ? $link['target'] : '_self';

  $sport_cards[] = [
    'image_id'      => $image_id,
    'title'         => $title,
    'category'      => $category,
    'setting'       => $setting,
    'coach'         => isset($sport['coach']) ? trim($sport['coach']) : '',
    'training_times'=> isset($sport['training_times']) ? trim($sport['training_times']) : '',
    'url'           => !empty($link['url']) ? $link['url'] : '',
    'target'        => $target,
  ];
  $active_categories[$category] = true;
  if ($setting === 'both') {
    $active_settings['indoor'] = true;
    $active_settings['outdoor'] = true;
  } elseif ($setting) {
    $active_settings[$setting] = true;
  }
}

$time_table_url = projecttheme_get_time_table_url();
$dialog_id      = wp_unique_id('sports-details-');
?>
<?php if ($sport_cards): ?>
  <section class="body-sports" data-sports-module>
    <div class="body-sports__filters">
      <label class="body-sports__search">
        <span><?php esc_html_e('Search sports', 'projecttheme'); ?></span>
        <input type="search" data-sport-search autocomplete="off">
      </label>

      <div class="body-sports__filter-group" role="group" aria-label="<?php esc_attr_e('Filter sports by category', 'projecttheme'); ?>">
        <button type="button" class="is-active" data-sport-category="all" aria-pressed="true"><?php esc_html_e('All sports', 'projecttheme'); ?></button>
        <?php foreach ($category_labels as $key => $label): ?>
          <?php if (isset($active_categories[$key])): ?>
            <button type="button" data-sport-category="<?php echo esc_attr($key); ?>" aria-pressed="false"><?php echo esc_html($label); ?></button>
          <?php endif; ?>
        <?php endforeach; ?>
      </div>

      <?php if ($active_settings): ?>
        <div class="body-sports__filter-group" role="group" aria-label="<?php esc_attr_e('Filter sports by setting', 'projecttheme'); ?>">
          <button type="button" class="is-active" data-sport-setting="all" aria-pressed="true"><?php esc_html_e('Indoor & outdoor', 'projecttheme'); ?></button>
          <?php foreach (['indoor', 'outdoor'] as $setting_key): ?>
            <?php if (isset($active_settings[$setting_key])): ?>
              <button type="button" data-sport-setting="<?php echo esc_attr($setting_key); ?>" aria-pressed="false"><?php echo esc_html($setting_labels[$setting_key]); ?></button>
            <?php endif; ?>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </div>

    <p
      class="body-sports__result-status"
      data-sport-results
      data-singular="<?php esc_attr_e('sport shown.', 'projecttheme'); ?>"
      data-plural="<?php esc_attr_e('sports shown.', 'projecttheme'); ?>"
      data-empty="<?php esc_attr_e('No sports match your filters.', 'projecttheme'); ?>"
      role="status"
      aria-live="polite"
    ></p>
    <div class="body-sports__grid">
      <?php foreach ($sport_cards as $sport_card): ?>
        <?php
        $availability_url = $sport_card['title']
          ? add_query_arg('sport', $sport_card['title'], $time_table_url)
          : $time_table_url;
        ?>
        <button
          type="button"
          class="body-sports__card"
          data-sport-card
          data-sport-name="<?php echo esc_attr($sport_card['title']); ?>"
          data-sport-category="<?php echo esc_attr($sport_card['category']); ?>"
          data-sport-category-label="<?php echo esc_attr($category_labels[$sport_card['category']]); ?>"
          data-sport-setting="<?php echo esc_attr($sport_card['setting']); ?>"
          data-sport-setting-label="<?php echo esc_attr($sport_card['setting'] ? $setting_labels[$sport_card['setting']] : ''); ?>"
          data-sport-coach="<?php echo esc_attr($sport_card['coach']); ?>"
          data-sport-training="<?php echo esc_attr($sport_card['training_times']); ?>"
          data-sport-url="<?php echo esc_url($sport_card['url']); ?>"
          data-sport-target="<?php echo esc_attr($sport_card['target']); ?>"
          data-sport-availability="<?php echo esc_url($availability_url); ?>"
          aria-haspopup="dialog"
          aria-controls="<?php echo esc_attr($dialog_id); ?>"
          aria-label="<?php echo esc_attr($sport_card['title'] ? sprintf(__('View details for %s', 'projecttheme'), $sport_card['title']) : __('View sport details', 'projecttheme')); ?>"
        >
          <?php
          if ($sport_card['image_id']) {
            echo wp_get_attachment_image($sport_card['image_id'], 'large', false, [
              'class'    => 'body-sports__image',
              'loading'  => 'lazy',
              'decoding' => 'async',
            ]);
          }
          ?>
          <span class="body-sports__title"><?php echo esc_html($sport_card['title']); ?></span>
        </button>
      <?php endforeach; ?>
    </div>

    <dialog class="body-sports__dialog" id="<?php echo esc_attr($dialog_id); ?>" aria-labelledby="<?php echo esc_attr($dialog_id); ?>-title" data-sport-dialog>
      <div class="body-sports__dialog-content">
        <button type="button" class="body-sports__dialog-close" data-sport-close aria-label="<?php esc_attr_e('Close sport details', 'projecttheme'); ?>">&times;</button>
        <p class="body-sports__dialog-category" data-sport-detail-category></p>
        <h2 id="<?php echo esc_attr($dialog_id); ?>-title" data-sport-detail-title></h2>
        <dl class="body-sports__details">
          <div data-sport-coach-row>
            <dt><?php esc_html_e('Coach / Trainer', 'projecttheme'); ?></dt>
            <dd data-sport-detail-coach></dd>
          </div>
          <div data-sport-training-row>
            <dt><?php esc_html_e('Training times', 'projecttheme'); ?></dt>
            <dd data-sport-detail-training></dd>
          </div>
          <div data-sport-setting-row>
            <dt><?php esc_html_e('Setting', 'projecttheme'); ?></dt>
            <dd data-sport-detail-setting></dd>
          </div>
        </dl>
        <div class="body-sports__dialog-actions">
          <a class="body-sports__availability-link" data-sport-availability-link href="<?php echo esc_url($time_table_url); ?>">
            <?php esc_html_e('Check timetable availability', 'projecttheme'); ?>
          </a>
          <a class="body-sports__more-link" data-sport-more-link href="#" hidden>
            <?php esc_html_e('More information', 'projecttheme'); ?>
          </a>
        </div>
      </div>
    </dialog>
  </section>
<?php endif; ?>
