<?php
declare(strict_types=1);

/**
 * Bootstrapper Utama Native PHP (Gaya CodeIgniter Sederhana).
 * Memuat Konfigurasi, Core MVC, Helper, Model, dan Controller dalam satu titik masuk.
 */
require_once __DIR__ . '/Config/App.php';
require_once __DIR__ . '/Helpers/security_helper.php';
require_once __DIR__ . '/Helpers/site_helper.php';
require_once __DIR__ . '/Helpers/kompakbima_api.php';

require_once __DIR__ . '/Core/Router.php';
require_once __DIR__ . '/Core/Controller.php';

require_once __DIR__ . '/Models/WebmasterModel.php';
require_once __DIR__ . '/Models/KompakbimaModel.php';

require_once __DIR__ . '/Controllers/HomeController.php';
require_once __DIR__ . '/Controllers/EventController.php';
require_once __DIR__ . '/Controllers/KompakbimaController.php';
require_once __DIR__ . '/Controllers/UltramanController.php';

start_kompakbima_session();
