<?php

define('DB_HOST', '127.0.0.1');
define('DB_PORT', '3307');
define('DB_NAME', 'gestion_absences');
define('DB_USER', 'root');
define('DB_PASS', '');

define('BASE_URL', 'http://localhost/gestion-absences-ensah/');

define('UPLOAD_DIR', __DIR__ . '/../uploads/');

define('SEUIL_ABSENCES',   3);
define('SEUIL_ANNULATION', 24);
define('TENTATIVES_MAX',   5);
?>