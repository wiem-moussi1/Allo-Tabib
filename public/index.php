<?php
session_start();

// Charge la config
require_once dirname(__DIR__) . '/config/config.php';

// Charge le core
require_once dirname(__DIR__) . '/core/Database.php';
require_once dirname(__DIR__) . '/core/Auth.php';
require_once dirname(__DIR__) . '/core/Model.php';
require_once dirname(__DIR__) . '/core/Controller.php';
require_once dirname(__DIR__) . '/core/App.php';

// Lance le routeur
$app = new \Core\App();