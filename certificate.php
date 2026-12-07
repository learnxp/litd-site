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
$empty_message = 'Published courses will appear in this list.';
$escape = function ($value) { return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8'); };
?>
<article class="litd-page litd-page-wide">
    <p class="litd-kicker">Certificate courses</p>
    <h1>Course offerings</h1>
    <p>Certificate courses feature a mix of online and in-person elements. In-person sessions are hosted at the U-M Detroit Center on Woodward. Online elements are provided through Michigan Online and Coursera. Learners have access to wrap-around services such as career counseling, peer mentorship, and free laptop loans for those who need one.</p>
    <p>Successful completion of these courses earns a non-credit certificate from the City of Detroit and the University of Michigan. All programs are free, and learners commit to attending the in-person sessions to be eligible for the certificate.</p>
    <p>We are pausing classes for the winter semester, and we will resume programming in the spring. We appreciate your continued participation and look forward to welcoming you back.</p>
    <p><a href="<?= $escape($LITD_MAIL) ?>">Join our mailing list</a> for the next session. The live list below comes from the <a href="<?= $escape($T) ?>catalog">Tsugi course catalog</a>.</p>
    <form class="litd-search" action="<?= $escape($R) ?>certificate" method="get" role="search">
        <label for="course-query" class="litd-sr">Search certificate courses</label>
        <input id="course-query" name="q" type="search" placeholder="Search courses" value="<?= $escape($query) ?>">
        <button type="submit">Search</button>
    </form>
<?php require __DIR__ . '/cards.php'; ?>
</article>
<?php require __DIR__ . '/foot.php';
