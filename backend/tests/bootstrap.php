<?php

use Symfony\Component\Dotenv\Dotenv;

require dirname(__DIR__).'/vendor/autoload.php';

// Force APP_ENV=test before bootEnv runs.
// The Docker container exports APP_ENV=dev as a real OS env var; without this
// override bootEnv would see $_ENV['APP_ENV']='dev' and boot the kernel in the
// wrong environment, causing framework.test and test.client to be unavailable.
$_SERVER['APP_ENV'] = $_ENV['APP_ENV'] = 'test';
putenv('APP_ENV=test');

if (method_exists(Dotenv::class, 'bootEnv')) {
    (new Dotenv())->bootEnv(dirname(__DIR__).'/.env');
}

if ($_SERVER['APP_DEBUG'] ?? false) {
    umask(0000);
}
