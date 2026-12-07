<?php
require __DIR__ . '/top.php';
require __DIR__ . '/nav.php';
$escape = function ($value) { return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8'); };
?>
<article class="litd-page">
    <p class="litd-kicker">Workshops</p>
    <h1>Workshops and events</h1>
    <p class="litd-display-line">Be back soon.</p>
    <p><a href="<?= $escape($LITD_MAIL) ?>">Join our mailing list</a> for updates on workshops.</p>
</article>
<?php require __DIR__ . '/foot.php';
