<?php
require __DIR__ . '/top.php';
require __DIR__ . '/nav.php';
$escape = function ($value) { return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8'); };
?>
<article class="litd-page">
    <p class="litd-kicker">Youth</p>
    <h1>Youth programs</h1>
    <p>Youth programs are offered through the University of Michigan or community program partners. Any costs for Detroit youth enrolled in these programs are covered by Saturdays in the D.</p>
    <h2>Winter programs coming soon</h2>
    <p><a href="<?= $escape($LITD_MAIL) ?>">Join our mailing list</a> for updates on youth programming.</p>
</article>
<?php require __DIR__ . '/foot.php';
