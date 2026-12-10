<?php
/** Build the shared site navigation for home, catalog, and account pages. */
function litdBuildMenu() {
    global $CFG;

    $home = rtrim($CFG->apphome, '/');
    $tsugi = rtrim($CFG->wwwroot, '/');
    $public = $CFG->litd_public;
    $escape = function ($value) {
        return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
    };
    $set = new \Tsugi\UI\MenuSet();
    $logo = $home . '/branding/logo.png';
    $set->setHome(
        '<span class="litd-brand">'
            . '<img class="litd-logo" src="' . $escape($logo) . '" alt="">'
            . '<span class="litd-wordmark">'
            . '<span class="litd-name">Saturdays in the D</span>'
            . '<span class="litd-tag">Community Focused Learning &amp; Development</span>'
            . '</span>'
            . '</span>',
        $home
    );
    // Tsugi opens off-site menu links in a new tab unless a target is already set.
    $same = 'target="_self"';
    $set->addLeft('Course Catalog', $tsugi . '/catalog');
    $set->addLeft('Youth Programs', $public['youth'], false, $same);
    $set->addLeft('Workshops & Events', $public['workshops'], false, $same);

    if ( \Tsugi\Core\ReqScope::isLoggedInLegacy() ) {
        $set->addLeft('Instructor', $tsugi.'/instructor');
        $account = new \Tsugi\UI\Menu();
        $account->addLink('Profile', $home.'/profile');
        if ( !empty($CFG->google_map_api_key) ) {
            $account->addLink('Learner map', $home.'/map');
        }
        if ( !empty($CFG->badge_encrypt_password) ) {
            $account->addLink('Badges', $home.'/badges');
        }
        if ( !empty($CFG->google_classroom_secret) ) {
            $account->addLink('Google Classroom', $tsugi.'/gclass/login');
        }
        if ( ($_COOKIE['adminmenu'] ?? '') === 'true' ) {
            $account->addLink('Administer', $tsugi.'/admin/');
        }
        $account->addLink('Log out', $home.'/logout');
        $set->addRight(\Tsugi\UI\Output::avatarMenuTrigger(), $account);
    } else {
        $set->addRight('Log in', $home . '/login', false, 'class="litd-login"');
    }
    return $set;
}
