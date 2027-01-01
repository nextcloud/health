<?php

declare(strict_types=1);

require_once __DIR__ . '/../../../tests/bootstrap.php';
// Keep Nextcloud's runtime libraries ahead of Health's development dependencies,
// especially when the server and static analysis use different DBAL versions.
$healthLoader = require __DIR__ . '/../vendor/autoload.php';
$healthLoader->unregister();
$healthLoader->register(false);

\OC_App::loadApp(OCA\Health\AppInfo\Application::APP_ID);
OC_Hook::clear();
