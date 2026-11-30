<?php
/**
 * views/language/_form.php
 *
 * @author Pedro Plowman
 * @copyright Copyright &copy; Pedro Plowman, 2026
 * @link https://github.com/p2made
 * @license MIT
 */

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var common\models\IsoLanguage $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="iso-language-form">

	<?php $form = ActiveForm::begin(); ?>

	<?= $form->field($model, 'iso639_3')->textInput(['maxlength' => true]) ?>

	<?= $form->field($model, 'part2b')->textInput(['maxlength' => true]) ?>

	<?= $form->field($model, 'part2t')->textInput(['maxlength' => true]) ?>

	<?= $form->field($model, 'part1')->textInput(['maxlength' => true]) ?>

	<?= $form->field($model, 'ref_name')->textInput(['maxlength' => true]) ?>

	<?= $form->field($model, 'scope')->textInput(['maxlength' => true]) ?>

	<?= $form->field($model, 'language_type')->textInput(['maxlength' => true]) ?>

	<?= $form->field($model, 'level')->textInput(['maxlength' => true]) ?>

	<div class="form-group">
		<?= Html::submitButton(Yii::t('app', 'Save'), ['class' => 'btn btn-success']) ?>
	</div>

	<?php ActiveForm::end(); ?>

</div>
