<?php
/**
 * views/region/_form.php
 *
 * @author Pedro Plowman
 * @copyright Copyright &copy; Pedro Plowman, 2026
 * @link https://github.com/p2made
 * @license MIT
 */

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var common\models\IsoRegion $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="iso-region-form">

	<?php $form = ActiveForm::begin(); ?>

	<?= $form->field($model, 'region_code')->textInput(['maxlength' => true]) ?>

	<?= $form->field($model, 'parent_region')->textInput(['maxlength' => true]) ?>

	<?= $form->field($model, 'region_name_en')->textInput(['maxlength' => true]) ?>

	<?= $form->field($model, 'region_name_fr')->textInput(['maxlength' => true]) ?>

	<?= $form->field($model, 'region_name_es')->textInput(['maxlength' => true]) ?>

	<?= $form->field($model, 'region_name_ru')->textInput(['maxlength' => true]) ?>

	<?= $form->field($model, 'region_name_zh')->textInput(['maxlength' => true]) ?>

	<?= $form->field($model, 'region_name_ar')->textInput(['maxlength' => true]) ?>

	<div class="form-group">
		<?= Html::submitButton(Yii::t('app', 'Save'), ['class' => 'btn btn-success']) ?>
	</div>

	<?php ActiveForm::end(); ?>

</div>
