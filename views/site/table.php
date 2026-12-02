<?php
/**
 * views/site/table.php
 *
 * @author Pedro Plowman
 * @copyright Copyright &copy; Pedro Plowman, 2026
 * @link https://github.com/p2made
 * @license MIT
 */

/**
 * For test and demo browsing of p2y2-iso-tables data
 */

use yii\helpers\Html;
use p2m\iso\helpers\ReferenceDisplay;
use yii\grid\GridView;
use yii\grid\ActionColumn;

/** @var yii\web\View $this */
$this->title = Yii::t('p2m/iso', $dataset['label']);
$this->params['breadcrumbs'][] = $this->title;
$columns = [];
foreach ($model->attributes() as $attribute) {
	$column = ReferenceDisplay::attribute($table, $attribute, true);
	$column['label'] = $model->getAttributeLabel($attribute);
	$columns[] = $column;
}
$columns[] = [
	'class' => ActionColumn::class,
	'template' => '{view}',
	'urlCreator' => static function ($action, $row, $key) use ($table) {
		return \yii\helpers\Url::to(['/site/view', 'table' => $table, 'id' => $key]);
	},
];
?>
<h1><?= Html::encode($this->title) ?></h1>
<?= Html::beginForm(['/site/table'], 'get', ['class' => 'row g-2 mb-3']) ?>
	<?= Html::hiddenInput('table', $table) ?>
	<div class="col-sm-8 col-md-5">
		<?= Html::textInput('q', $q, ['class' => 'form-control', 'aria-label' => Yii::t('p2m/iso', 'Search'), 'placeholder' => Yii::t('p2m/iso', 'Search this dataset')]) ?>
	</div>
	<div class="col-auto"><?= Html::submitButton(Yii::t('p2m/iso', 'Search'), ['class' => 'btn btn-primary']) ?></div>
	<div class="col-auto"><?= Html::a(Yii::t('p2m/iso', 'Reset'), ['/site/table', 'table' => $table], ['class' => 'btn btn-outline-secondary']) ?></div>
<?= Html::endForm() ?>
<div class="table-responsive">
<?= GridView::widget(['dataProvider' => $dataProvider, 'columns' => $columns, 'tableOptions' => ['class' => 'table table-striped table-bordered']]) ?>
</div>
