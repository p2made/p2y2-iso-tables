<?php
/**
 * views/continent/view.php
 *
 * @author Pedro Plowman
 * @copyright Copyright &copy; Pedro Plowman, 2026
 * @link https://github.com/p2made
 * @license MIT
 */

use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var p2m\iso\models\IsoContinent $model */

$this->title = $model->continent_code;
$this->params['breadcrumbs'][] = ['label' => Yii::t('p2m/iso', 'Iso Continents'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>
<div class="iso-continent-view">

	<h1><?= Html::encode($this->title) ?></h1>

	<?= DetailView::widget([
		'model' => $model,
		'template' => '<tr><th style="width:25%">{label}</th><td>{value}</td></tr>',
		'attributes' => [
			'continent_code',
			'continent_en',
			'continent_fr',
			'continent_es',
			'continent_ru',
			'continent_zh',
			'continent_ar',
		],
	]) ?>

</div>
