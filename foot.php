<?php
$home = htmlspecialchars($CFG->apphome, ENT_QUOTES, 'UTF-8');
$about = htmlspecialchars($CFG->litd_public['about'], ENT_QUOTES, 'UTF-8');
$sponsors = htmlspecialchars($CFG->litd_public['sponsors'], ENT_QUOTES, 'UTF-8');
$mail = htmlspecialchars($LITD_MAIL, ENT_QUOTES, 'UTF-8');
$ig = htmlspecialchars($LITD_INSTAGRAM, ENT_QUOTES, 'UTF-8');
$tt = htmlspecialchars($LITD_TIKTOK, ENT_QUOTES, 'UTF-8');
$foot = <<<HTML
<footer class="litd-footer">
    <div class="litd-footer-brand">
        <strong>Saturdays in the D</strong>
        <span>Community focused learning &amp; development</span>
    </div>
    <div class="litd-footer-links">
        <a href="{$about}">About</a>
        <a href="{$sponsors}">Sponsors</a>
        <a href="{$mail}">Mailing list</a>
        <a href="{$ig}">Instagram</a>
        <a href="{$tt}">TikTok</a>
        <a href="{$home}/privacy">Privacy</a>
        <a href="https://www.koseu.org">Powered by Tsugi</a>
    </div>
</footer>
HTML;
$OUTPUT->setAppFooter($foot);
$OUTPUT->footer();
