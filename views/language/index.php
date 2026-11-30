<?php
/**
 * views/language/index.php
 *
 * @author Pedro Plowman
 * @copyright Copyright &copy; Pedro Plowman, 2026
 * @link https://github.com/p2made
 * @license MIT
 */

namespace p2m\iso\models\IsoLanguage;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;

/** @var yii\web\View $this */
/** @var common\models\IsoLanguageSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = Yii::t('app', 'Iso Languages');
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="iso-language-index">

	<h1><?= Html::encode($this->title) ?></h1>

	<p>
		<?= Html::a(Yii::t('app', 'Create Iso Language'), ['create'], ['class' => 'btn btn-success']) ?>
	</p>

	<?php // echo $this->render('_search', ['model' => $searchModel]); ?>

	<?= GridView::widget([
		'dataProvider' => $dataProvider,
		'filterModel' => $searchModel,
		'columns' => [
			['class' => 'yii\grid\SerialColumn'],

			'iso639_3',
			'part2b',
			'part2t',
			'part1',
			'ref_name',
			//'scope',
			//'language_type',
			//'level',
			[
				'class' => ActionColumn::className(),
				'urlCreator' => function ($action, IsoLanguage $model, $key, $index, $column) {
					return Url::toRoute([$action, 'iso639_3' => $model->iso639_3]);
				 }
			],
		],
	]); ?>


</div>
