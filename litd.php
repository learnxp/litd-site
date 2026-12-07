<?php

use \Tsugi\Core\LTIX;

define('COOKIE_SESSION', true);
require_once "tsugi/config.php";

$launch = LTIX::session_start();

// Make PHP paths pretty .../about => about.php
$router = new Tsugi\Util\FileRouter();
$file = $router->fileCheck();
if ( $file ) {
    require_once($file);
    return;
}

// Tsugi / Koseu LMS routes: /login, /catalog is under tsugi, /profile, /courses/{id}, ...
$app = new \Koseu\Core\Application($launch);
$app['debug'] = true;

$app->run();
