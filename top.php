<?php
use \Tsugi\Core\LTIX;

if ( ! defined('COOKIE_SESSION') ) define('COOKIE_SESSION', true);

require_once "tsugi/config.php";

$LITD_MAIL = 'https://docs.google.com/forms/d/e/1FAIpQLSco37wXxgWy7D_J1lK-ogdTpXmQ78kkpY8R3FftFfiFcA0K7A/viewform?usp=header';
$LITD_INSTAGRAM = 'https://www.instagram.com/saturdaysinthed/';
$LITD_TIKTOK = 'https://www.tiktok.com/@saturdaysinthed';
$LITD_EMAIL = 'sitdprogram@umich.edu';

// Do this early to allow sanity-db.php to check in more detail after
// Headers has been sent
$PDOX = false;
try {
    define('PDO_WILL_CATCH', true);
    $PDOX = LTIX::getConnection();
    $LAUNCH = LTIX::session_start();
} catch(PDOException $ex){
    $PDOX = false;  // sanity-db-will re-check this below
}

$OUTPUT->header();
