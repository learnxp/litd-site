<?php
if ( ! isset($CFG) ) {
    http_response_code(404);
    exit;
}

/**
 * Public Learning in the D settings, included by tsugi/config.php before setup.php.
 * Keep deployment URLs, database credentials, and secrets in config.php.
 */
$CFG->servicename = 'Saturdays in the D';
$CFG->servicedesc = 'Community Focused Learning & Development';
$CFG->context_title = 'Community Learning';
$CFG->ownername = 'Saturdays in the D';
$CFG->owneremail = 'sitdprogram@umich.edu';
$CFG->providekeys = true;

$CFG->theme = array(
    'primary' => '#0b0033',
    'secondary' => '#fcb900',
    'text' => '#47484b',
    'text-light' => '#5c5e63',
    'font-url' => 'https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,400;0,9..40,500;0,9..40,700;0,9..40,800;1,9..40,400&display=swap',
    'font-family' => "'DM Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif",
    'font-size' => '18px',
);

// Multiple courses live in the Tsugi catalog. No site-wide lesson manifest.
$CFG->lessons = false;
$CFG->show_courses_widget = true;
$CFG->show_course_catalog = true;
$CFG->allow_course_create = true;
$CFG->privacy_url = $CFG->apphome . '/privacy';

// Marketing pages live on the public site. Privacy and the Tsugi catalog stay here.
$CFG->litd_public = array(
    'about' => 'https://www.learninginthed.com/about/',
    'courses' => 'https://www.learninginthed.com/register/courses/',
    'youth' => 'https://www.learninginthed.com/register/youth-programs/',
    'workshops' => 'https://www.learninginthed.com/register/workshops/',
    'sponsors' => 'https://www.learninginthed.com/sponsors-and-partners/',
);

$CFG->tool_folders = array('admin', '../tools', '../mod');
$CFG->install_folder = $CFG->dirroot . '/../mod';
$CFG->badge_path = $CFG->dirroot . '/../badges';

// Same chrome on direct Tsugi URLs, including a fresh catalog visit.
$CFG->extra_css = file_get_contents(__DIR__ . '/assets/litd.css');
$CFG->top_menu_callback = function () {
    require_once __DIR__ . '/buildmenu.php';
    return litdBuildMenu();
};
