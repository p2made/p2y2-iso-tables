<?php
/**
 * views/currency/_form.php
 *
 * @author Pedro Plowman
 * @copyright Copyright &copy; Pedro Plowman, 2026
 * @link https://github.com/p2made
 * @license MIT
 */

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var common\models\IsoCurrency $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="iso-currency-form">

	<?php $form = ActiveForm::begin(); ?>

	<?= $form->field($model, 'iso4217')->textInput(['maxlength' => true]) ?>

	<?= $form->field($model, 'numeric')->textInput(['maxlength' => true]) ?>

	<?= $form->field($model, 'name_en')->textInput(['maxlength' => true]) ?>

	<?= $form->field($model, 'name_es')->textInput(['maxlength' => true]) ?>

	<?= $form->field($model, 'name_fr')->textInput(['maxlength' => true]) ?>

	<?= $form->field($model, 'symbol')->textInput(['maxlength' => true]) ?>

	<?= $form->field($model, 'suffix')->textInput() ?>

	<?= $form->field($model, 'minor_unit')->textInput() ?>

	<?= $form->field($model, 'marked_as_fund')->textInput() ?>

	<div class="form-group">
		<?= Html::submitButton(Yii::t('app', 'Save'), ['class' => 'btn btn-success']) ?>
	</div>

	<?php ActiveForm::end(); ?>

</div>
