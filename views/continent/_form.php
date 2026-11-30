<?php
/**
 * views/continent/_form.php
 *
 * @author Pedro Plowman
 * @copyright Copyright &copy; Pedro Plowman, 2026
 * @link https://github.com/p2made
 * @license MIT
 */

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var common\models\IsoContinent $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="iso-continent-form">

	<?php $form = ActiveForm::begin(); ?>

	<?= $form->field($model, 'continent_code')->textInput(['maxlength' => true]) ?>

	<?= $form->field($model, 'continent_en')->textInput(['maxlength' => true]) ?>

	<?= $form->field($model, 'continent_fr')->textInput(['maxlength' => true]) ?>

	<?= $form->field($model, 'continent_es')->textInput(['maxlength' => true]) ?>

	<?= $form->field($model, 'continent_ru')->textInput(['maxlength' => true]) ?>

	<?= $form->field($model, 'continent_zh')->textInput(['maxlength' => true]) ?>

	<?= $form->field($model, 'continent_ar')->textInput(['maxlength' => true]) ?>

	<div class="form-group">
		<?= Html::submitButton(Yii::t('app', 'Save'), ['class' => 'btn btn-success']) ?>
	</div>

	<?php ActiveForm::end(); ?>

</div>
