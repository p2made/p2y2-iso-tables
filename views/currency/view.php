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
use p2m\iso\helpers\ReferenceDisplay;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var p2m\iso\models\IsoCurrency $model */

$this->title = $model->iso4217;
$this->params['breadcrumbs'][] = ['label' => Yii::t('p2m/iso', 'Iso Currencies'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>
<div class="iso-currency-view">

	<h1><?= Html::encode($this->title) ?></h1>

	<?= DetailView::widget([
		'model' => $model,
		'attributes' => [
			'iso4217',
			'numeric',
			'name_en',
			'name_es',
			'name_fr',
			'symbol',
			ReferenceDisplay::attribute('currency', 'suffix'),
			'minor_unit',
			ReferenceDisplay::attribute('currency', 'marked_as_fund'),
		],
	]) ?>

</div>
