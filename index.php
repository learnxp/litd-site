<?php
require __DIR__ . '/top.php';
require __DIR__ . '/nav.php';

$courses = [];
if ($PDOX) {
    try {
        $courses = \Tsugi\Controllers\Catalog::listingRows();
    } catch (Throwable $ex) {
        $courses = [];
    }
}
$query = trim(is_string($_GET['q'] ?? null) ? $_GET['q'] : '');
$escape = function ($value) { return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8'); };
$mail = $escape($LITD_MAIL);
$brand = $escape($R . 'branding/');
?>
<div class="litd-home">
    <section class="litd-hero" aria-labelledby="hero-title">
        <div class="litd-wrap">
            <h1 id="hero-title">Saturdays in the D</h1>
            <p>We are pausing courses this winter, but you can join our mailing list for spring/summer updates.</p>
            <p>We appreciate your continued participation and look forward to welcoming you back!</p>
            <p class="litd-hero-action"><a href="<?= $mail ?>">Join Our Mailing List</a></p>
        </div>
    </section>

    <section class="litd-gallery litd-wrap" aria-label="Saturdays in the D photos">
<?php
$photos = [
    ['gallery-1.jpg', 'Learners holding certificates together'],
    ['gallery-2.jpg', 'A learner writing during class'],
    ['gallery-3.jpg', 'A class group with certificates'],
    ['gallery-4.jpg', 'Learners working together at a table'],
    ['gallery-5.jpg', 'Graduates holding a certificate'],
    ['gallery-6.jpg', 'A classroom at the program'],
];
foreach ($photos as $photo) { ?>
        <figure><img src="<?= $brand . $photo[0] ?>" alt="<?= $escape($photo[1]) ?>" loading="lazy"></figure>
<?php } ?>
    </section>
    <p class="litd-dots" aria-hidden="true">· · ·</p>

    <section class="litd-about" aria-labelledby="about-title">
        <div class="litd-wrap litd-about-grid">
            <div>
                <h2 id="about-title">About Us</h2>
                <p>Saturdays in the D is a <strong>free</strong> community-focused program developed by the <a href="https://detroitmi.gov/" target="_blank" rel="noreferrer noopener">City of Detroit</a> in partnership with the <a href="https://detroit.umich.edu/umci/" target="_blank" rel="noreferrer noopener">University of Michigan Center for Innovation</a> located in Detroit and supported by Ally Financial. It offers a range of educational and professional development opportunities for Detroit residents, including enrichment activities for youth, workforce-focused workshops, and certification programs for adults, emphasizing skill building, career advancement, and college readiness.</p>
                <p>With additional wraparound services like technology loans, peer mentorship, and career counseling, the program empowers participants to explore new opportunities, develop competencies, and connect to thriving career pathways.</p>
                <p><a class="litd-text-link" href="<?= $escape($CFG->litd_public['about']) ?>">Read more about the program</a></p>
            </div>
            <figure class="litd-frame">
                <img src="<?= $brand ?>about-class.jpg" alt="Saturdays in the D learners in class" loading="lazy">
            </figure>
        </div>
    </section>

    <section class="litd-features" aria-labelledby="features-title">
        <div class="litd-wrap">
            <h2 id="features-title">Key Program Features</h2>
            <div class="litd-feature-grid">
                <article>
                    <h3>Skill-based Learning</h3>
                    <p class="litd-feature-lead">Enrich our growing community.</p>
                    <p>SITD offers hybrid certificate programs and workshops year round, and youth learning experiences and camps in the summer.</p>
                </article>
                <article>
                    <h3>Networking and Mentorship</h3>
                    <p class="litd-feature-lead">Acquire a robust support system.</p>
                    <p>Participants become part of a close cohort of learners and also gain access to peer mentors, admissions counseling, and career resources.</p>
                </article>
                <article>
                    <h3>Technology Loans</h3>
                    <p class="litd-feature-lead">Take support to the next level.</p>
                    <p>Don’t have a computer? Don’t let that stop you from learning. SITD provides free laptop loans for learners in our program who need them for the duration of the program.</p>
                </article>
            </div>
        </div>
    </section>

    <section class="litd-catalog" id="courses" aria-labelledby="catalog-title">
        <div class="litd-wrap">
            <div class="litd-section-head">
                <div>
                    <p class="litd-kicker">From the course catalog</p>
                    <h2 id="catalog-title">Certificate Courses</h2>
                    <p>Hybrid certificate programs mix in-person sessions at the U-M Detroit Center with online learning. Courses published in Tsugi show up here.</p>
                </div>
                <a class="litd-text-link" href="<?= $escape($T) ?>catalog">Full catalog</a>
            </div>
            <form class="litd-search" action="<?= $escape($R) ?>#courses" method="get" role="search">
                <label for="course-query" class="litd-sr">Search certificate courses</label>
                <input id="course-query" name="q" type="search" placeholder="What do you want to learn?" value="<?= $escape($query) ?>">
                <button type="submit">Search</button>
            </form>
<?php require __DIR__ . '/cards.php'; ?>
        </div>
    </section>

    <section class="litd-partners" aria-labelledby="partners-title">
        <div class="litd-wrap">
            <p class="litd-spark" aria-hidden="true">✴︎</p>
            <h2 id="partners-title">Special thanks to our partners + sponsors!</h2>
            <ul class="litd-logo-grid">
                <li><img src="<?= $brand ?>partner-ally.png" alt="Ally Financial"></li>
                <li><img src="<?= $brand ?>partner-city.png" alt="City of Detroit"></li>
                <li><img src="<?= $brand ?>partner-um.png" alt="University of Michigan"></li>
                <li><img src="<?= $brand ?>partner-semca.png" alt="SEMCA, Southeast Michigan Construction Academy"></li>
                <li><img src="<?= $brand ?>partner-central.jpg" alt="Michigan Central"></li>
                <li><img src="<?= $brand ?>partner-mayor.png" alt="Detroit Mayor’s Workforce Development Board"></li>
                <li><img src="<?= $brand ?>partner-mionline.png" alt="Michigan Online"></li>
                <li><img src="<?= $brand ?>partner-stacked.png" alt="University of Michigan Center for Innovation in Detroit"></li>
            </ul>
            <p class="litd-partners-more">Learn more about our partners and how to become one <a href="<?= $escape($CFG->litd_public['sponsors']) ?>">here</a>.</p>
        </div>
    </section>

    <section class="litd-free" aria-label="The program is free">
        <div class="litd-wrap">
            <h2>Plus this program is entirely free!</h2>
        </div>
    </section>

    <section class="litd-social litd-wrap">
        <h2>Follow us on Instagram</h2>
        <p><a class="litd-mail-link" href="<?= $escape($LITD_INSTAGRAM) ?>">@saturdaysinthed</a></p>
        <figure class="litd-banner">
            <img src="<?= $brand ?>class-2023.jpg" alt="Saturdays in the D Class of 2023">
            <figcaption>Saturdays in the D Class of 2023</figcaption>
        </figure>
    </section>
</div>
<?php require __DIR__ . '/foot.php';
