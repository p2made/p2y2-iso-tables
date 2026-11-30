<?php
/**
 * views/countryLanguage/index.php
 *
 * @author Pedro Plowman
 * @copyright Copyright &copy; Pedro Plowman, 2026
 * @link https://github.com/p2made
 * @license MIT
 */

namespace p2m\iso\models\IsoCountryLanguage;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;

/** @var yii\web\View $this */
/** @var common\models\IsoCountryLanguageSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = Yii::t('app', 'Iso Country Languages');
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="iso-country-language-index">

	<h1><?= Html::encode($this->title) ?></h1>

	<p>
		<?= Html::a(Yii::t('app', 'Create Iso Country Language'), ['create'], ['class' => 'btn btn-success']) ?>
	</p>

	<?php // echo $this->render('_search', ['model' => $searchModel]); ?>

	<?= GridView::widget([
		'dataProvider' => $dataProvider,
		'filterModel' => $searchModel,
		'columns' => [
			['class' => 'yii\grid\SerialColumn'],

			'country_id',
			'iso639_3',
			[
				'class' => ActionColumn::className(),
				'urlCreator' => function ($action, IsoCountryLanguage $model, $key, $index, $column) {
					return Url::toRoute([$action, 'country_id' => $model->country_id, 'iso639_3' => $model->iso639_3]);
				 }
			],
		],
	]); ?>


</div>
