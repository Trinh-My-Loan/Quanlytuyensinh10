<?php
define('MVC_ROOT', dirname(__FILE__));
$config = require MVC_ROOT.'/config/app.php';
date_default_timezone_set($config['timezone']);
if (session_id() === '') session_start();
header('Content-Type: text/html; charset=UTF-8');
header('Cache-Control: no-store');
require_once MVC_ROOT.'/app/core/helpers.php';
require_once MVC_ROOT.'/app/core/Database.php';
require_once MVC_ROOT.'/app/core/Controller.php';
require_once MVC_ROOT.'/app/models/User.php';
require_once MVC_ROOT.'/app/models/Period.php';
require_once MVC_ROOT.'/app/services/PeriodService.php';
require_once MVC_ROOT.'/app/controllers/PeriodController.php';
$databaseConfig = require MVC_ROOT.'/config/database.php';
$pdo = MvcDatabase::connect($databaseConfig);
