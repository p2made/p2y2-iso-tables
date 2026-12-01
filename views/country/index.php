<?php
/**
 * views/country/index.php
 *
 * @author Pedro Plowman
 * @copyright Copyright &copy; Pedro Plowman, 2026
 * @link https://github.com/p2made
 * @license MIT
 */

use yii\helpers\Html;
use yii\grid\ActionColumn;
use yii\grid\GridView;

/** @var yii\web\View $this */
/** @var p2m\iso\models\IsoCountrySearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = Yii::t('p2m/iso', 'ISO Countries');
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="iso-country-index">

	<h1><?= Html::encode($this->title) ?></h1>

	<?php // echo $this->render('_search', ['model' => $searchModel]); ?>

	<?= GridView::widget([
		'dataProvider' => $dataProvider,
		'filterModel' => $searchModel,
		'columns' => [
			['class' => 'yii\grid\SerialColumn'],

			'alpha_3',
			'alpha_2',
			'numeric',
			'name_en',
			'name_fr',
			'name_es',
			'name_ru',
			'name_zh',
			'name_ar',
			//'continent_code',
			//'region_code',
			//'sub_region_code',
			//'intermediate_region_code',
			[
				'class' => ActionColumn::className(),
				'urlCreator' => function ($action, IsoCountry $model, $key, $index, $column) {
					return Url::toRoute([$action, 'alpha_2' => $model->alpha_2]);
				 }
			],
		],
	]); ?>

</div>
