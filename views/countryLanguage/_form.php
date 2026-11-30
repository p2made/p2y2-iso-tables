<?php
/**
 * views/countryLanguage/_form.php
 *
 * @author Pedro Plowman
 * @copyright Copyright &copy; Pedro Plowman, 2026
 * @link https://github.com/p2made
 * @license MIT
 */

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var common\models\IsoCountryLanguage $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="iso-country-language-form">

	<?php $form = ActiveForm::begin(); ?>

	<?= $form->field($model, 'country_id')->textInput(['maxlength' => true]) ?>

	<?= $form->field($model, 'iso639_3')->textInput(['maxlength' => true]) ?>

	<div class="form-group">
		<?= Html::submitButton(Yii::t('app', 'Save'), ['class' => 'btn btn-success']) ?>
	</div>

	<?php ActiveForm::end(); ?>

</div>
