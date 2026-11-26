<?php
declare(strict_types=1);

define('BASE_URL', 'http://localhost/pangeran-condet-erp/');
define('APP_NAME', 'Pangeran Condet');
define('APP_TAGLINE', 'Your Local Crunchy Fix');
define('CURRENCY', 'Rp ');

date_default_timezone_set('Asia/Jakarta');

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
