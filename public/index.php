<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once "../app/core/App.php";
require_once "../app/core/Controller.php";
require_once "../app/core/Database.php";

$app = new App();
