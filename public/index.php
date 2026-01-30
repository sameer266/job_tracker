<?php 

session_start();
ob_start();

error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once __DIR__ . '/../vendor/autoload.php'; 

require_once __DIR__ . '/../app/config/config.php';  

require_once __DIR__ . '/../app/config/database.php';

require_once __DIR__ . '/../app/core/App.php';
require_once __DIR__ . '/../app/core/Auth.php';

require_once __DIR__ . '/../app/core/Controller.php';
require_once __DIR__ . '/../app/core/Model.php';

$app = new App();






