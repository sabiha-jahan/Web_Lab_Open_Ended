<?php
/**
 * Reusable event visuals and event card (used on home and events pages).
 * Images are stored locally, so the project works without an external image service.
 */
function event_image_file(array $ev): string {
    $category = strtolower(trim((string)($ev['category'] ?? '')));
    $map = [
        'competition' => 'technology.svg',
        'workshop' => 'workshop.svg',
        'cultural' => 'cultural.svg',
        'career' => 'career.svg',
        'sports' => 'sports.svg',
        'seminar' => 'seminar.svg',
        'social' => 'cultural.svg',
        'other' => 'seminar.svg',
    ];
    return 'assets/images/events/' . ($map[$category] ?? 'seminar.svg');
}
function seats_bar(array $ev): string {
    if (!$ev['capacity']) return '<p class="hint">Open attendance, no seat limit</p>';
    $pct = min(100, round($ev['taken'] / $ev['capacity'] * 100));
    $cls = $pct >= 100 ? 'full' : ($pct >= 80 ? 'low' : '');
    $left = seats_left($ev);
    return '<div class="seats ' . $cls . '" role="img" aria-label="' . $pct . '% full"><i style="width:' . $pct . '%"></i></div>'
         . '<p class="hint" style="margin:0">' . ($left === 0 ? 'Fully booked' : $left . ' of ' . (int)$ev['capacity'] . ' seats left') . '</p>';
}
function render_event_card(array $ev): void { ?>
  <article class="card">
    <a class="event-image" href="<?= url('event.php?id=' . (int)$ev['id']) ?>" aria-label="View <?= e($ev['title']) ?>">
      <img src="<?= url(event_image_file($ev)) ?>" alt="<?= e($ev['category'] . ' event: ' . $ev['title']) ?>" loading="lazy">
      <span class="event-image-shade"></span>
      <span class="event-image-label"><?= e($ev['category']) ?></span>
    </a>
    <div class="ev-top">
      <div class="datebox"><b><?= date('j', strtotime($ev['event_date'])) ?></b><span><?= date('M', strtotime($ev['event_date'])) ?></span></div>
      <div><span class="cat"><?= e($ev['category']) ?></span><h3><a href="<?= url('event.php?id=' . (int)$ev['id']) ?>"><?= e($ev['title']) ?></a></h3></div>
    </div>
    <ul class="meta">
      <li><?= fmt_time($ev['start_time']) ?><?= $ev['end_time'] ? ' to ' . fmt_time($ev['end_time']) : '' ?></li>
      <li><?= e($ev['location']) ?></li>
    </ul>
    <?= seats_bar($ev) ?>
    <div class="card-foot">
      <?= is_full($ev) ? '<span class="badge off">Full</span>' : '<span class="badge ok">Open</span>' ?>
      <a class="link" href="<?= url('event.php?id=' . (int)$ev['id']) ?>">View details</a>
    </div>
  </article>
<?php }
