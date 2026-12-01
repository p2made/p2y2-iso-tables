<?php
/**
 * config/iso.php
 *
 * @author Pedro Plowman
 * @copyright Copyright &copy; Pedro Plowman, 2026
 * @link https://github.com/p2made
 * @license MIT
 */

/**
 * Optional developer browser.
 * Merge only when the ISO preview is selected.
 */

return [
	'name' => 'P2 ISO Data',
	'aliases' => [
		'@p2mIso' => dirname(__DIR__),
	],
	'defaultRoute' => 'site/index',
	'controllerMap' => [
		'site' => [
			'class' => \p2m\iso\controllers\IsoBrowserController::class,
		],
	],
	'components' => [
		'view' => [
			'theme' => [
				'class' => \yii\base\Theme::class,
				'pathMap' => [
					'@app/views' => '@p2mIso/views',
				],
			],
		],
		'i18n' => [
			'translations' => [
				'p2m/iso' => [
					'class' => \yii\i18n\PhpMessageSource::class,
					'basePath' => '@p2mIso/i18n',
					'sourceLanguage' => 'en',
					'fileMap' => ['p2m/iso' => 'iso.php'],
				],
			],
		],
	],
];
