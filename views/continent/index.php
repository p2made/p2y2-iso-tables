<?php
/**
 * views/continent/index.php
 *
 * @author Pedro Plowman
 * @copyright Copyright &copy; Pedro Plowman, 2026
 * @link https://github.com/p2made
 * @license MIT
 */

namespace p2m\iso\models\IsoContinent;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;

/** @var yii\web\View $this */
/** @var common\models\IsoContinentSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = Yii::t('app', 'Iso Continents');
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="iso-continent-index">

	<h1><?= Html::encode($this->title) ?></h1>

	<p>
		<?= Html::a(Yii::t('app', 'Create Iso Continent'), ['create'], ['class' => 'btn btn-success']) ?>
	</p>

	<?php // echo $this->render('_search', ['model' => $searchModel]); ?>

	<?= GridView::widget([
		'dataProvider' => $dataProvider,
		'filterModel' => $searchModel,
		'columns' => [
			['class' => 'yii\grid\SerialColumn'],

			'continent_code',
			'continent_en',
			'continent_fr',
			'continent_es',
			'continent_ru',
			//'continent_zh',
			//'continent_ar',
			[
				'class' => ActionColumn::className(),
				'urlCreator' => function ($action, IsoContinent $model, $key, $index, $column) {
					return Url::toRoute([$action, 'continent_code' => $model->continent_code]);
				 }
			],
		],
	]); ?>


</div>
