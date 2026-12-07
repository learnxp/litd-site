<?php
require __DIR__ . '/top.php';
require __DIR__ . '/nav.php';
$escape = function ($value) { return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8'); };
?>
<article class="litd-page">
    <h1>Privacy</h1>
    <p>Saturdays in the D uses this site to share programs and to run courses on Tsugi. This notice describes what the learning site collects. It is a starting policy for this server — update it before a public launch if your practices differ.</p>
    <h2>What we collect</h2>
    <p>If you create an account or sign in, we store the name and email address your login provider gives us, plus course enrollment and the work you submit in a class. A mailing-list signup is handled by the separate form we link to, not by this course site.</p>
    <h2>Cookies</h2>
    <p>Sign-in uses a cookie so the site can remember you. Learning tools launched from another system are often built to work without that cookie. If you turn cookies off, signing in on this site may not work.</p>
    <h2>How we use it</h2>
    <p>We use account and course data to run classes, issue certificates, and keep the site working. We do not sell personal information, and we do not run third-party ads.</p>
    <h2>Questions</h2>
    <p>Questions about this site can go to <a href="mailto:<?= $escape($LITD_EMAIL) ?>"><?= $escape($LITD_EMAIL) ?></a>.</p>
</article>
<?php require __DIR__ . '/foot.php';
