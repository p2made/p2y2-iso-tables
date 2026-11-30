<?php
/**
 * views/currencyCountry/index.php
 *
 * @author Pedro Plowman
 * @copyright Copyright &copy; Pedro Plowman, 2026
 * @link https://github.com/p2made
 * @license MIT
 */

namespace p2m\iso\models\IsoCurrencyCountry;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;

/** @var yii\web\View $this */
/** @var common\models\IsoCurrencyCountrySearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = Yii::t('app', 'Iso Currency Countries');
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="iso-currency-country-index">

	<h1><?= Html::encode($this->title) ?></h1>

	<p>
		<?= Html::a(Yii::t('app', 'Create Iso Currency Country'), ['create'], ['class' => 'btn btn-success']) ?>
	</p>

	<?php // echo $this->render('_search', ['model' => $searchModel]); ?>

	<?= GridView::widget([
		'dataProvider' => $dataProvider,
		'filterModel' => $searchModel,
		'columns' => [
			['class' => 'yii\grid\SerialColumn'],

			'iso4217',
			'country_id',
			[
				'class' => ActionColumn::className(),
				'urlCreator' => function ($action, IsoCurrencyCountry $model, $key, $index, $column) {
					return Url::toRoute([$action, 'iso4217' => $model->iso4217, 'country_id' => $model->country_id]);
				 }
			],
		],
	]); ?>


</div>
