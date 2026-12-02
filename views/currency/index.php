<?php
/**
 * views/currency/index.php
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
/** @var p2m\iso\models\IsoCurrencySearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = Yii::t('p2m/iso', 'ISO Currencies');
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="iso-currency-index">

	<h1><?= Html::encode($this->title) ?></h1>

	<?php // echo $this->render('_search', ['model' => $searchModel]); ?>

	<?= GridView::widget([
		'dataProvider' => $dataProvider,
		'filterModel' => $searchModel,
		'columns' => [
			['class' => 'yii\grid\SerialColumn'],

			'iso4217',
			'numeric',
			'name_en',
			'name_es',
			'name_fr',
			'symbol',
			ReferenceDisplay::attribute('currency', 'suffix'),
			//'minor_unit',
			ReferenceDisplay::attribute('currency', 'marked_as_fund'),
			[
				'class' => ActionColumn::class,
				'template' => '{view}',
			],
		],
	]); ?>

</div>
