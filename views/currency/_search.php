<?php
/**
 * views/currency/_search.php
 *
 * @author Pedro Plowman
 * @copyright Copyright &copy; Pedro Plowman, 2026
 * @link https://github.com/p2made
 * @license MIT
 */

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var p2m\iso\models\IsoCurrencySearch $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="iso-currency-search">

	<?php $form = ActiveForm::begin([
		'action' => ['index'],
		'method' => 'get',
	]); ?>

	<?= $form->field($model, 'iso4217') ?>

	<?= $form->field($model, 'numeric') ?>

	<?= $form->field($model, 'name_en') ?>

	<?= $form->field($model, 'name_es') ?>

	<?= $form->field($model, 'name_fr') ?>

	<?= $form->field($model, 'symbol') ?>

	<?= $form->field($model, 'suffix') ?>

	<?= $form->field($model, 'minor_unit') ?>

	<?= $form->field($model, 'marked_as_fund') ?>

	<div class="form-group">
		<?= Html::submitButton(Yii::t('p2m/iso', 'Search'), ['class' => 'btn btn-primary']) ?>
		<?= Html::resetButton(Yii::t('p2m/iso', 'Reset'), ['class' => 'btn btn-outline-secondary']) ?>
	</div>

	<?php ActiveForm::end(); ?>

</div>
