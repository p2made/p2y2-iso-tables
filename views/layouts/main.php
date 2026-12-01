<?php
/**
 * views/layouts/main.php
 *
 * @author Pedro Plowman
 * @copyright Copyright &copy; Pedro Plowman, 2026
 * @link https://github.com/p2made
 * @license MIT
 */

/**
 * For test and demo browsing of p2y2-iso-tables data
 */

use yii\bootstrap5\BootstrapPluginAsset;
use yii\bootstrap5\Breadcrumbs;
use yii\bootstrap5\Nav;
use yii\bootstrap5\NavBar;
use yii\helpers\Html;
use yii\web\YiiAsset;

/** @var yii\web\View $this */
/** @var string $content */
YiiAsset::register($this);
BootstrapPluginAsset::register($this);
$this->registerCss('main { padding-top: 5rem; padding-bottom: 2rem; }');
?>
<?php $this->beginPage() ?>
<!DOCTYPE html>
<html lang="<?= Html::encode(Yii::$app->language) ?>" class="h-100">
<head>
	<meta charset="<?= Html::encode(Yii::$app->charset) ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php $this->registerCsrfMetaTags() ?>
	<title><?= Html::encode($this->title) ?></title>
	<?php $this->head() ?>
</head>
<body class="d-flex flex-column h-100">
<?php $this->beginBody() ?>
<header>
<?php
NavBar::begin([
	'brandLabel' => Yii::t('p2m/iso', 'ISO Data'), 'brandUrl' => ['/site/index'],
	'options' => ['class' => 'navbar navbar-expand-lg navbar-dark bg-dark fixed-top'],
]);
$items = [['label' => Yii::t('p2m/iso', 'Home'), 'url' => ['/site/index'], 'active' => Yii::$app->controller->action->id === 'index']];
foreach (['country' => 'Countries', 'language' => 'Languages', 'currency' => 'Currencies', 'continent' => 'Continents', 'region' => 'Regions'] as $table => $label) {
	$items[] = ['label' => Yii::t('p2m/iso', $label), 'url' => ['/site/table', 'table' => $table], 'active' => Yii::$app->request->get('table') === $table];
}
echo Nav::widget(['options' => ['class' => 'navbar-nav'], 'items' => $items]);
NavBar::end();
?>
</header>
<main class="container flex-shrink-0">
	<?= Breadcrumbs::widget(['homeLink' => ['label' => Yii::t('p2m/iso', 'ISO Data'), 'url' => ['/site/index']], 'links' => $this->params['breadcrumbs'] ?? []]) ?>
	<?= $content ?>
</main>
<footer class="mt-auto py-3 bg-light"><div class="container"><?= Html::encode(Yii::$app->name) ?></div></footer>
<?php $this->endBody() ?>
</body>
</html>
<?php $this->endPage() ?>
