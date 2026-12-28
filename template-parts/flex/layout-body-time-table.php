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
$filter_sports = [];
$filter_rooms  = [];

$current_year = (int) wp_date('Y');
$initial_year = absint($calendar_year) ?: $current_year;
$initial_month_timestamp = $calendar_month
  ? strtotime($calendar_month . ' 1 ' . $initial_year)
  : false;
$initial_month = $initial_month_timestamp ? (int) date('n', $initial_month_timestamp) : (int) wp_date('n');
$fallback_weekday = 1;

foreach ($calendar_days as $calendar_day) {
  $slots = isset($calendar_day['slots']) && is_array($calendar_day['slots']) ? $calendar_day['slots'] : [];
  foreach ($slots as $slot) {
    $sport = isset($slot['sport']) ? trim($slot['sport']) : '';
    $room  = isset($slot['room']) ? trim($slot['room']) : '';
    if ($sport) {
      $filter_sports[$sport] = $sport;
    }
    if ($room) {
      $filter_rooms[$room] = $room;
    }
  }
}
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

      <div class="body-time-table__controls">
        <div class="body-time-table__period">
          <label>
            <span><?php esc_html_e('Month', 'projecttheme'); ?></span>
            <select class="body-time-table__period-control" data-calendar-month>
              <?php for ($month = 1; $month <= 12; $month++): ?>
                <option value="<?php echo esc_attr($month); ?>" <?php selected($initial_month, $month); ?>>
                  <?php echo esc_html(wp_date('F', mktime(0, 0, 0, $month, 1, $initial_year))); ?>
                </option>
              <?php endfor; ?>
            </select>
          </label>
          <label>
            <span><?php esc_html_e('Year', 'projecttheme'); ?></span>
            <select class="body-time-table__period-control" data-calendar-year>
              <?php for ($year = min($current_year - 1, $initial_year); $year <= max($current_year + 5, $initial_year); $year++): ?>
                <option value="<?php echo esc_attr($year); ?>" <?php selected($initial_year, $year); ?>>
                  <?php echo esc_html($year); ?>
                </option>
              <?php endfor; ?>
            </select>
          </label>
          <div class="body-time-table__week-navigation" role="group" aria-label="<?php esc_attr_e('Change week', 'projecttheme'); ?>">
            <button type="button" data-week-offset="-1" aria-label="<?php esc_attr_e('Previous week', 'projecttheme'); ?>">&larr;</button>
            <span data-week-label aria-live="polite"></span>
            <button type="button" data-week-offset="1" aria-label="<?php esc_attr_e('Next week', 'projecttheme'); ?>">&rarr;</button>
          </div>
        </div>

        <div class="body-time-table__filters">
          <label>
            <span><?php esc_html_e('Sport', 'projecttheme'); ?></span>
            <select data-filter-sport>
              <option value=""><?php esc_html_e('All sports', 'projecttheme'); ?></option>
              <?php foreach ($filter_sports as $sport): ?>
                <option value="<?php echo esc_attr($sport); ?>"><?php echo esc_html($sport); ?></option>
              <?php endforeach; ?>
            </select>
          </label>
          <label>
            <span><?php esc_html_e('Hall / room', 'projecttheme'); ?></span>
            <select data-filter-room>
              <option value=""><?php esc_html_e('All halls and rooms', 'projecttheme'); ?></option>
              <?php foreach ($filter_rooms as $room): ?>
                <option value="<?php echo esc_attr($room); ?>"><?php echo esc_html($room); ?></option>
              <?php endforeach; ?>
            </select>
          </label>
          <label class="body-time-table__availability-filter">
            <input type="checkbox" data-filter-available>
            <span><?php esc_html_e('Show available slots only', 'projecttheme'); ?></span>
          </label>
        </div>
        <p class="body-time-table__filter-status" data-filter-status data-singular="<?php echo esc_attr__('available slot shown.', 'projecttheme'); ?>" data-plural="<?php echo esc_attr__('available slots shown.', 'projecttheme'); ?>" aria-live="polite"></p>
      </div>

      <div class="body-time-table__calendar-scroll" role="region" aria-label="<?php echo esc_attr__('Weekly schedule', 'projecttheme'); ?>" tabindex="0">
        <div class="body-time-table__days" data-timetable>
          <?php foreach ($calendar_days as $calendar_day): ?>
            <?php
            $day_name = isset($calendar_day['day']) ? trim($calendar_day['day']) : '';
            $slots    = isset($calendar_day['slots']) && is_array($calendar_day['slots']) ? $calendar_day['slots'] : [];
            if (!$day_name && !$slots) {
              continue;
            }
            $normalized_day = strtolower(remove_accents(trim($day_name)));
            $weekday_number = 0;
            $english_weekdays = ['', 'monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday', 'sunday'];
            for ($weekday = 1; $weekday <= 7; $weekday++) {
              $weekday_timestamp = strtotime('2024-01-01 +' . ($weekday - 1) . ' days');
              $localized_weekday = strtolower(remove_accents(wp_date('l', $weekday_timestamp)));
              if ($normalized_day === $english_weekdays[$weekday] || $normalized_day === $localized_weekday) {
                $weekday_number = $weekday;
                break;
              }
            }
            if (!$weekday_number) {
              $weekday_number = $fallback_weekday;
            }
            $fallback_weekday = ($fallback_weekday % 7) + 1;
            ?>
            <section class="body-time-table__day" data-weekday="<?php echo esc_attr($weekday_number); ?>">
              <h3 class="body-time-table__day-heading"><?php echo esc_html($day_name); ?></h3>
              <div class="body-time-table__slots">
                <?php foreach ($slots as $slot): ?>
                  <?php
                  $time       = isset($slot['time']) ? trim($slot['time']) : '';
                  $activity   = isset($slot['activity']) ? trim($slot['activity']) : '';
                  $sport      = isset($slot['sport']) ? trim($slot['sport']) : '';
                  $room       = isset($slot['room']) ? trim($slot['room']) : '';
                  $status     = isset($slot['status']) ? $slot['status'] : 'reserved';
                  $is_available = $status === 'available';
                  if (!$time && !$activity && !$is_available) {
                    continue;
                  }
                  $slot_label = $activity ?: ($is_available ? __('Available', 'projecttheme') : __('Reserved', 'projecttheme'));
                  ?>
                  <<?php echo $is_available ? 'button' : 'div'; ?><?php if ($is_available): ?> type="button" aria-haspopup="dialog" aria-label="<?php echo esc_attr(sprintf(__('Book available slot at %1$s for %2$s', 'projecttheme'), $time, $day_name)); ?>"<?php endif; ?> class="body-time-table__slot<?php echo $is_available ? ' is-available' : ''; ?>" data-available="<?php echo $is_available ? 'true' : 'false'; ?>" data-sport="<?php echo esc_attr($sport); ?>" data-room="<?php echo esc_attr($room); ?>" data-time="<?php echo esc_attr($time); ?>" data-activity="<?php echo esc_attr($activity); ?>">
                    <?php if ($time): ?>
                      <span class="body-time-table__slot-time"><?php echo esc_html($time); ?></span>
                    <?php endif; ?>
                    <span><?php echo esc_html($slot_label); ?></span>
                  </<?php echo $is_available ? 'button' : 'div'; ?>>
                <?php endforeach; ?>
              </div>
            </section>
          <?php endforeach; ?>
        </div>
      </div>
    </section>
  <?php endif; ?>
<?php $dialog_heading_id = wp_unique_id('body-time-table-dialog-heading-'); ?>
<dialog class="body-time-table__dialog" data-booking-dialog aria-labelledby="<?php echo esc_attr($dialog_heading_id); ?>">
  <div class="body-time-table__dialog-content">
    <button type="button" class="body-time-table__dialog-close" data-dialog-close aria-label="<?php esc_attr_e('Close booking details', 'projecttheme'); ?>">&times;</button>
    <h2 id="<?php echo esc_attr($dialog_heading_id); ?>"><?php esc_html_e('Request this slot', 'projecttheme'); ?></h2>
    <p><?php esc_html_e('Review the selected time and contact us to complete your booking.', 'projecttheme'); ?></p>
    <dl>
      <div><dt><?php esc_html_e('Date', 'projecttheme'); ?></dt><dd data-booking-date></dd></div>
      <div><dt><?php esc_html_e('Time', 'projecttheme'); ?></dt><dd data-booking-time></dd></div>
      <div><dt><?php esc_html_e('Sport', 'projecttheme'); ?></dt><dd data-booking-sport></dd></div>
      <div><dt><?php esc_html_e('Hall / room', 'projecttheme'); ?></dt><dd data-booking-room></dd></div>
    </dl>
    <a class="body-time-table__booking-link" data-booking-email href="mailto:sports@area.at"><?php esc_html_e('Request this slot by email', 'projecttheme'); ?></a>
  </div>
</dialog>
</div>
