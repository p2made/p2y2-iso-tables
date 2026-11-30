<?php
/**
 * views/region/index.php
 *
 * @author Pedro Plowman
 * @copyright Copyright &copy; Pedro Plowman, 2026
 * @link https://github.com/p2made
 * @license MIT
 */

namespace p2m\iso\models\IsoRegion;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;

/** @var yii\web\View $this */
/** @var common\models\IsoRegionSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = Yii::t('app', 'Iso Regions');
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="iso-region-index">

	<h1><?= Html::encode($this->title) ?></h1>

	<p>
		<?= Html::a(Yii::t('app', 'Create Iso Region'), ['create'], ['class' => 'btn btn-success']) ?>
	</p>

	<?php // echo $this->render('_search', ['model' => $searchModel]); ?>

	<?= GridView::widget([
		'dataProvider' => $dataProvider,
		'filterModel' => $searchModel,
		'columns' => [
			['class' => 'yii\grid\SerialColumn'],

			'region_code',
			'parent_region',
			'region_name_en',
			'region_name_fr',
			'region_name_es',
			//'region_name_ru',
			//'region_name_zh',
			//'region_name_ar',
			[
				'class' => ActionColumn::className(),
				'urlCreator' => function ($action, IsoRegion $model, $key, $index, $column) {
					return Url::toRoute([$action, 'region_code' => $model->region_code]);
				 }
			],
		],
	]); ?>


</div>
