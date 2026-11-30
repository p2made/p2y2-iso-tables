<?php
/**
 * views/currencyCountry/_form.php
 *
 * @author Pedro Plowman
 * @copyright Copyright &copy; Pedro Plowman, 2026
 * @link https://github.com/p2made
 * @license MIT
 */

use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var common\models\IsoCurrencyCountry $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="iso-currency-country-form">

	<?php $form = ActiveForm::begin(); ?>

	<?= $form->field($model, 'iso4217')->textInput(['maxlength' => true]) ?>

	<?= $form->field($model, 'country_id')->textInput(['maxlength' => true]) ?>

	<div class="form-group">
		<?= Html::submitButton(Yii::t('app', 'Save'), ['class' => 'btn btn-success']) ?>
	</div>

	<?php ActiveForm::end(); ?>

</div>
