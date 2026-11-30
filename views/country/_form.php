<?php
/**
 * views/country/_form.php
 *
 * @author Pedro Plowman
 * @copyright Copyright &copy; Pedro Plowman, 2026
 * @link https://github.com/p2made
 * @license MIT
 */

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var common\models\IsoCountry $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="iso-country-form">

	<?php $form = ActiveForm::begin(); ?>

	<?= $form->field($model, 'alpha_3')->textInput(['maxlength' => true]) ?>

	<?= $form->field($model, 'alpha_2')->textInput(['maxlength' => true]) ?>

	<?= $form->field($model, 'numeric')->textInput(['maxlength' => true]) ?>

	<?= $form->field($model, 'name_en')->textInput(['maxlength' => true]) ?>

	<?= $form->field($model, 'name_fr')->textInput(['maxlength' => true]) ?>

	<?= $form->field($model, 'name_es')->textInput(['maxlength' => true]) ?>

	<?= $form->field($model, 'name_ru')->textInput(['maxlength' => true]) ?>

	<?= $form->field($model, 'name_zh')->textInput(['maxlength' => true]) ?>

	<?= $form->field($model, 'name_ar')->textInput(['maxlength' => true]) ?>

	<?= $form->field($model, 'continent_code')->textInput(['maxlength' => true]) ?>

	<?= $form->field($model, 'region_code')->textInput(['maxlength' => true]) ?>

	<?= $form->field($model, 'sub_region_code')->textInput(['maxlength' => true]) ?>

	<?= $form->field($model, 'intermediate_region_code')->textInput(['maxlength' => true]) ?>

	<div class="form-group">
		<?= Html::submitButton(Yii::t('app', 'Save'), ['class' => 'btn btn-success']) ?>
	</div>

	<?php ActiveForm::end(); ?>

</div>
