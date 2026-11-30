<?php
/**
 * views/currency/view.php
 *
 * @author Pedro Plowman
 * @copyright Copyright &copy; Pedro Plowman, 2026
 * @link https://github.com/p2made
 * @license MIT
 */

use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var common\models\IsoCurrency $model */

$this->title = $model->iso4217;
$this->params['breadcrumbs'][] = ['label' => Yii::t('p2m/iso', 'Iso Currencies'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>
<div class="iso-currency-view">

	<h1><?= Html::encode($this->title) ?></h1>

	<p>
		<?= Html::a(Yii::t('p2m/iso', 'Update'), ['update', 'iso4217' => $model->iso4217], ['class' => 'btn btn-primary']) ?>
		<?= Html::a(Yii::t('p2m/iso', 'Delete'), ['delete', 'iso4217' => $model->iso4217], [
			'class' => 'btn btn-danger',
			'data' => [
				'confirm' => Yii::t('p2m/iso', 'Are you sure you want to delete this item?'),
				'method' => 'post',
			],
		]) ?>
	</p>

	<?= DetailView::widget([
		'model' => $model,
		'attributes' => [
			'iso4217',
			'numeric',
			'name_en',
			'name_es',
			'name_fr',
			'symbol',
			'suffix',
			'minor_unit',
			'marked_as_fund',
		],
	]) ?>

</div>
