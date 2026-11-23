<?php
/**
 * Opening hours, upcoming events, and weekly activity schedule.
 */
$heading          = get_sub_field('heading');
$opening_times    = get_sub_field('opening_times');
$next_events      = get_sub_field('next_events');
$calendar_heading = get_sub_field('calendar_heading');
$calendar_caption = get_sub_field('calendar_caption');
$calendar_month   = get_sub_field('calendar_month');
$calendar_year    = get_sub_field('calendar_year');
$calendar_days    = get_sub_field('calendar_days');

$opening_times = is_array($opening_times) ? $opening_times : [];
$next_events   = is_array($next_events) ? $next_events : [];
$calendar_days = is_array($calendar_days) ? $calendar_days : [];
?>
<div class="body-time-table">
  <?php if ($heading): ?>
    <h1 class="body-time-table__heading"><?php echo esc_html($heading); ?></h1>
  <?php endif; ?>

  <div class="body-time-table__overview">
    <?php if ($opening_times): ?>
      <section class="body-time-table__opening">
        <h2 class="body-time-table__section-heading"><?php echo esc_html__('Opening times', 'projecttheme'); ?></h2>
        <div class="body-time-table__opening-list">
          <?php foreach ($opening_times as $opening_time): ?>
            <?php
            $day   = isset($opening_time['day']) ? $opening_time['day'] : '';
            $hours = isset($opening_time['hours']) ? $opening_time['hours'] : '';
            if (!$day && !$hours) {
              continue;
            }
            ?>
            <div class="body-time-table__opening-row">
              <span><?php echo esc_html($day); ?></span>
              <span><?php echo esc_html($hours); ?></span>
            </div>
          <?php endforeach; ?>
        </div>
      </section>
    <?php endif; ?>

    <?php if ($next_events): ?>
      <section class="body-time-table__events">
        <h2 class="body-time-table__section-heading"><?php echo esc_html__('Next Events', 'projecttheme'); ?></h2>
        <div class="body-time-table__event-list">
          <?php foreach ($next_events as $event): ?>
            <?php
            $image_id = isset($event['image']) ? $event['image'] : 0;
            $title    = isset($event['title']) ? $event['title'] : '';
            $time     = isset($event['time']) ? $event['time'] : '';
            $event_day   = isset($event['event_day']) ? absint($event['event_day']) : 0;
            $event_month = isset($event['event_month']) ? $event['event_month'] : '';
            if (!$image_id && !$title) {
              continue;
            }
            ?>
            <article class="body-time-table__event">
              <?php
              if ($image_id) {
                echo wp_get_attachment_image($image_id, 'large', false, [
                  'class'    => 'body-time-table__event-image',
                  'loading'  => 'lazy',
                  'decoding' => 'async',
                ]);
              }
              ?>
              <div class="body-time-table__event-content">
                <div class="body-time-table__event-details">
                  <?php if ($title): ?>
                    <h3 class="body-time-table__event-title"><?php echo esc_html($title); ?></h3>
                  <?php endif; ?>
                  <?php if ($time): ?>
                    <span class="body-time-table__event-time">
                      <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false">
                        <circle cx="12" cy="12" r="9"></circle>
                        <path d="M12 7v5l3 2"></path>
                      </svg>
                      <?php echo esc_html($time); ?>
                    </span>
                  <?php endif; ?>
                </div>
                <?php if ($event_day || $event_month): ?>
                  <div class="body-time-table__event-date">
                    <?php if ($event_day): ?>
                      <span class="body-time-table__event-day"><?php echo esc_html($event_day); ?></span>
                    <?php endif; ?>
                    <?php if ($event_month): ?>
                      <span><?php echo esc_html($event_month); ?></span>
                    <?php endif; ?>
                  </div>
                <?php endif; ?>
              </div>
            </article>
          <?php endforeach; ?>
        </div>
      </section>
    <?php endif; ?>
  </div>

  <?php if ($calendar_days): ?>
    <section class="body-time-table__calendar">
      <h2 class="body-time-table__calendar-heading">
        <?php echo esc_html($calendar_heading ?: __('Calendar', 'projecttheme')); ?>
      </h2>
      <?php if ($calendar_caption): ?>
        <p class="body-time-table__calendar-caption"><?php echo esc_html($calendar_caption); ?></p>
      <?php endif; ?>

      <?php if ($calendar_month || $calendar_year): ?>
        <div class="body-time-table__period" aria-label="<?php echo esc_attr__('Displayed schedule period', 'projecttheme'); ?>">
          <?php if ($calendar_month): ?>
            <span class="body-time-table__period-control"><?php echo esc_html($calendar_month); ?></span>
          <?php endif; ?>
          <?php if ($calendar_year): ?>
            <span class="body-time-table__period-control"><?php echo esc_html($calendar_year); ?></span>
          <?php endif; ?>
        </div>
      <?php endif; ?>

      <div class="body-time-table__calendar-scroll" role="region" aria-label="<?php echo esc_attr__('Weekly schedule', 'projecttheme'); ?>" tabindex="0">
        <div class="body-time-table__days">
          <?php foreach ($calendar_days as $calendar_day): ?>
            <?php
            $day_name = isset($calendar_day['day']) ? $calendar_day['day'] : '';
            $slots    = isset($calendar_day['slots']) && is_array($calendar_day['slots']) ? $calendar_day['slots'] : [];
            if (!$day_name && !$slots) {
              continue;
            }
            ?>
            <section class="body-time-table__day">
              <?php if ($day_name): ?>
                <h3 class="body-time-table__day-heading"><?php echo esc_html($day_name); ?></h3>
              <?php endif; ?>
              <div class="body-time-table__slots">
                <?php foreach ($slots as $slot): ?>
                  <?php
                  $time       = isset($slot['time']) ? $slot['time'] : '';
                  $activity   = isset($slot['activity']) ? $slot['activity'] : '';
                  $status     = isset($slot['status']) ? $slot['status'] : 'reserved';
                  $is_available = $status === 'available';
                  if (!$time && !$activity && !$is_available) {
                    continue;
                  }
                  $slot_label = $activity ?: ($is_available ? __('Available', 'projecttheme') : __('Reserved', 'projecttheme'));
                  ?>
                  <div class="body-time-table__slot<?php echo $is_available ? ' is-available' : ''; ?>">
                    <?php if ($time): ?>
                      <span class="body-time-table__slot-time"><?php echo esc_html($time); ?></span>
                    <?php endif; ?>
                    <span><?php echo esc_html($slot_label); ?></span>
                  </div>
                <?php endforeach; ?>
              </div>
            </section>
          <?php endforeach; ?>
        </div>
      </div>
    </section>
  <?php endif; ?>
</div>
