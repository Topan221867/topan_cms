<?php
/**
 * Front Controller TopanTAI CMS Plant A
 * File: public/index.php
 */
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once '../app/config/config.php';
require_once '../app/config/database.php';
require_once '../app/core/App.php';
require_once '../app/core/Controller.php';
require_once '../app/core/Database.php';
require_once '../app/core/Flasher.php';

$app = new App();

