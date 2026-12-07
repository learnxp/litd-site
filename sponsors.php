<?php
require __DIR__ . '/top.php';
require __DIR__ . '/nav.php';
$escape = function ($value) { return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8'); };
$brand = $escape($R . 'branding/');
?>
<article class="litd-page litd-page-wide">
    <p class="litd-kicker">Sponsors and partners</p>
    <h1>The people who make Saturdays in the D possible</h1>

    <h2>Primary sponsor: Ally Financial</h2>
    <img class="litd-partner-logo" src="<?= $brand ?>partner-ally.png" alt="Ally Financial">
    <p>Saturdays in the D is proud to be powered by Ally Financial, whose support has been instrumental in bringing this mission to life. As the premier sponsor, Ally is a partner in creating lasting change for Detroit’s families.</p>
    <p>With a commitment to equity, education, and community, Ally helps provide learning experiences that open doors. Their investment reflects a belief in the potential of every Detroiter.</p>
    <p><strong>Thank you, Ally.</strong> Saturdays in the D would not be the same without you.</p>

    <h2>Supporting partners</h2>

    <h3>Michigan Central</h3>
    <img class="litd-partner-logo litd-partner-logo-sq" src="<?= $brand ?>partner-central.jpg" alt="Michigan Central">
    <p>Saturdays in the D partners with Michigan Central, a force in reimagining mobility, equity, and innovation in Detroit. Michigan Central brings together a diverse ecosystem of stakeholders and provides the infrastructure, services, and network needed to build breakthrough products and businesses, drive economic growth, and help create a more sustainable, equitable world.</p>
    <p>Michigan Central’s assets include workspaces, prototyping labs, manufacturing areas, and testing sites in Detroit, plus a network of members across startups, universities, investors, public sector partners, and nonprofits. Newlab serves as its venture platform. Rooted in Detroit’s legacy and committed to its future, Michigan Central is transforming a historic landmark into a hub for learning, technology, and community impact.</p>

    <h3>Southeast Michigan Community Alliance</h3>
    <img class="litd-partner-logo" src="<?= $brand ?>partner-semca.png" alt="SEMCA, Southeast Michigan Construction Academy">
    <p>SEMCA, a local Michigan Works agency, supports drone training through the region’s economic development initiative, Global Epicenter of Mobility (GEM), advancing upskilling in mobility careers across Southeast Michigan.</p>

    <h3>Also with us</h3>
    <ul class="litd-logo-grid litd-logo-grid-page">
        <li><img src="<?= $brand ?>partner-city.png" alt="City of Detroit"></li>
        <li><img src="<?= $brand ?>partner-um.png" alt="University of Michigan"></li>
        <li><img src="<?= $brand ?>partner-mayor.png" alt="Detroit Mayor’s Workforce Development Board"></li>
        <li><img src="<?= $brand ?>partner-mionline.png" alt="Michigan Online"></li>
        <li><img src="<?= $brand ?>partner-stacked.png" alt="University of Michigan Center for Innovation in Detroit"></li>
    </ul>

    <p>Interested in joining the team of sponsors and partners? Write to <a href="mailto:<?= $escape($LITD_EMAIL) ?>"><?= $escape($LITD_EMAIL) ?></a>.</p>
</article>
<?php require __DIR__ . '/foot.php';
