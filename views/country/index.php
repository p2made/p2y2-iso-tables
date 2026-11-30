<?php
/**
 * views/country/index.php
 *
 * @author Pedro Plowman
 * @copyright Copyright &copy; Pedro Plowman, 2026
 * @link https://github.com/p2made
 * @license MIT
 */

namespace p2m\iso\models\IsoCountry;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;

/** @var yii\web\View $this */
/** @var common\models\IsoCountrySearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = Yii::t('app', 'Iso Countries');
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="iso-country-index">

	<h1><?= Html::encode($this->title) ?></h1>

	<p>
		<?= Html::a(Yii::t('app', 'Create Iso Country'), ['create'], ['class' => 'btn btn-success']) ?>
	</p>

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
			//'name_es',
			//'name_ru',
			//'name_zh',
			//'name_ar',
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
