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
use p2m\iso\helpers\ReferenceDisplay;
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
			ReferenceDisplay::attribute('country', 'continent_code'),
			ReferenceDisplay::attribute('country', 'region_code'),
			ReferenceDisplay::attribute('country', 'sub_region_code'),
			ReferenceDisplay::attribute('country', 'intermediate_region_code'),
			[
				'class' => ActionColumn::class,
				'template' => '{view}',
			],
		],
	]); ?>

</div>
