<?php
require __DIR__ . '/top.php';
require __DIR__ . '/nav.php';
$escape = function ($value) { return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8'); };
?>
<article class="litd-page">
    <p class="litd-kicker">About</p>
    <h1>Unlocking potential with community learning</h1>
    <p class="litd-lede"><a href="<?= $escape($LITD_MAIL) ?>">Join our mailing list</a> and get notified of new programs.</p>
    <p>Saturdays in the D (SITD) is a free program offered by the <a href="https://detroitmi.gov/">City of Detroit</a> in partnership with the <a href="https://detroit.umich.edu/umci/">University of Michigan Center for Innovation</a>. It gives residents free opportunities to continue learning in unconventional ways with the quality of traditional education. From hands-on workshops to creative classes, SITD makes learning feel fresh, accessible, and rooted in everyday life. It’s a community-centered space where Detroiters of all ages come together to learn, grow, connect, and have fun.</p>
    <h2>Discover, connect, and thrive together</h2>
    <p>In 2023 Saturdays in the D expanded through a collaboration between the City of Detroit and the University of Michigan. In addition to youth programming for students in grades 6–12, it now provides professional development opportunities to adult residents.</p>
    <p>SITD has become an umbrella program that includes a wide variety of experiences with different structures, audiences, and activities — not always on Saturdays — with one shared goal: to promote learning and skill development for Detroiters.</p>
    <p>Saturdays in the D is supported by Ally Financial through financial support, peer mentors, and financial literacy opportunities.</p>
    <figure class="litd-frame litd-frame-wide">
        <img src="<?= $escape($R) ?>branding/about-class.jpg" alt="Learners gathered for a Saturdays in the D class">
    </figure>
    <p><a class="litd-text-link" href="<?= $escape($CFG->litd_public['courses']) ?>">Certificate courses</a> · <a class="litd-text-link" href="<?= $escape($CFG->litd_public['youth']) ?>">Youth programs</a> · <a class="litd-text-link" href="<?= $escape($CFG->litd_public['sponsors']) ?>">Sponsors and partners</a></p>
</article>
<?php require __DIR__ . '/foot.php';
