<?php
/**
 * views/site/record.php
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
use yii\widgets\DetailView;

/** @var yii\web\View $this */
$this->title = (string) $model->getPrimaryKey();
$this->params['breadcrumbs'][] = ['label' => Yii::t('p2m/iso', $dataset['label']), 'url' => ['/site/table', 'table' => $table]];
$this->params['breadcrumbs'][] = $this->title;
?>
<h1><?= Html::encode($this->title) ?></h1>
<?= DetailView::widget([
	'model' => $model,
	'options' => [
		'class' => 'table table-striped table-bordered detail-view',
		'style' => 'table-layout: fixed; width: 100%; overflow-wrap: anywhere;',
	],
	'template' => '<tr><th style="width: 25%">{label}</th><td>{value}</td></tr>',
	'attributes' => array_map(static function ($attribute) use ($table) {
		return ReferenceDisplay::attribute($table, $attribute, true);
	}, $model->attributes()),
]) ?>
