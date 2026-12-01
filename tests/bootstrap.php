<?php
// Use an installed Yii application's dependencies, without loading its config.
$vendor = getenv('ISO_TEST_VENDOR') ?: dirname(__DIR__) . '/vendor';
if (!is_file($vendor . '/autoload.php')) {
    throw new RuntimeException('Set ISO_TEST_VENDOR to the absolute path of the site vendor directory.');
}
defined('YII_ENABLE_ERROR_HANDLER') || define('YII_ENABLE_ERROR_HANDLER', false);
defined('YII_DEBUG') || define('YII_DEBUG', true);
defined('YII_ENV') || define('YII_ENV', 'test');
$loader = require $vendor . '/autoload.php';
require_once $vendor . '/yiisoft/yii2/Yii.php';
$loader->addPsr4('p2m\\iso\\', dirname(__DIR__), true);
