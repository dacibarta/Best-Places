<?php
define('SERVER_ROOT', $_SERVER['DOCUMENT_ROOT'] . '/bestplaces/');
define('SITE_ROOT', 'http://localhost/bestplaces/');

// Figyeljük, hogy be van-e jelentkezve a felhasználó
session_start();

// Az oldal betöltése és az útvonalak kezelése
require_once 'controllers/Router.php';
