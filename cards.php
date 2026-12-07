<?php
/**
 * Published Tsugi catalog cards, shared by the homepage and certificate page.
 *
 * Expects $courses (list), $query (string), $escape (callable).
 */
if (!isset($courses) || !is_array($courses)) {
    $courses = [];
}
$query = isset($query) ? $query : '';
if (!isset($escape) || !is_callable($escape)) {
    $escape = function ($value) {
        return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
    };
}
$shown = array_filter($courses, function ($course) use ($query) {
    $haystack = ($course['title'] ?? '') . ' ' . ($course['short_description'] ?? '');
    return $query === '' || stripos($haystack, $query) !== false;
});
?>
<?php if ($query !== '') { ?>
<p class="litd-search-status" role="status"><?= count($shown) ?> results for “<?= $escape($query) ?>”</p>
<?php } ?>
<div class="litd-cards">
<?php $i = 0; foreach ($shown as $course) { $i++;
    $href = $escape($course['href'] ?? '#');
    $target = !empty($course['href_new_window']) ? ' target="_blank" rel="noopener noreferrer"' : '';
?>
    <article class="litd-card">
        <a class="litd-card-art" href="<?= $href ?>"<?= $target ?>>
<?php if (!empty($course['hero_url'])) { ?>
            <img src="<?= $escape($course['hero_url']) ?>" alt="" loading="lazy">
<?php } else { ?>
            <span class="litd-card-mark" aria-hidden="true">SITD</span>
<?php } ?>
            <span class="litd-card-flag"><?= !empty($course['enrolled']) ? 'Enrolled' : 'Free' ?></span>
        </a>
        <div class="litd-card-copy">
            <p class="litd-kicker">Certificate course</p>
            <h3><a href="<?= $href ?>"<?= $target ?>><?= $escape($course['title'] ?? 'Course') ?></a></h3>
            <p><?= $escape($course['short_description'] ?? '') ?></p>
            <a class="litd-card-link" href="<?= $href ?>"<?= $target ?>>View course</a>
        </div>
    </article>
<?php } ?>
<?php if (!$shown) { ?>
    <div class="litd-empty">
<?php if ($query !== '') { ?>
        No courses match that search.
<?php } else { ?>
        <?= isset($empty_message) ? $empty_message : 'We are pausing classes for the winter semester, but we will resume programming in the spring. Published catalog courses will show up here.' ?>
<?php } ?>
    </div>
<?php } ?>
</div>
