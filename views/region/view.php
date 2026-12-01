<?php
/**
 * views/region/view.php
 *
 * @author Pedro Plowman
 * @copyright Copyright &copy; Pedro Plowman, 2026
 * @link https://github.com/p2made
 * @license MIT
 */

use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var p2m\iso\models\IsoRegion $model */

$this->title = $model->region_code;
$this->params['breadcrumbs'][] = ['label' => Yii::t('p2m/iso', 'Iso Regions'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>
<div class="iso-region-view">

	<h1><?= Html::encode($this->title) ?></h1>

	<?= DetailView::widget([
		'model' => $model,
		'template' => '<tr><th style="width: 25%">{label}</th><td>{value}</td></tr>',
		'attributes' => [
			'region_code',
			'parent_region',
			'region_name_en',
			'region_name_fr',
			'region_name_es',
			'region_name_ru',
			'region_name_zh',
			'region_name_ar',
		],
	]) ?>

</div>
