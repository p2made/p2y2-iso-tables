<?php
/**
 * views/continent/_search.php
 *
 * @author Pedro Plowman
 * @copyright Copyright &copy; Pedro Plowman, 2026
 * @link https://github.com/p2made
 * @license MIT
 */

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var common\models\IsoContinentSearch $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="iso-continent-search">

	<?php $form = ActiveForm::begin([
		'action' => ['index'],
		'method' => 'get',
	]); ?>

	<?= $form->field($model, 'continent_code') ?>

	<?= $form->field($model, 'continent_en') ?>

	<?= $form->field($model, 'continent_fr') ?>

	<?= $form->field($model, 'continent_es') ?>

	<?= $form->field($model, 'continent_ru') ?>

	<?php // echo $form->field($model, 'continent_zh') ?>

	<?php // echo $form->field($model, 'continent_ar') ?>

	<div class="form-group">
		<?= Html::submitButton(Yii::t('p2m/iso', 'Search'), ['class' => 'btn btn-primary']) ?>
		<?= Html::resetButton(Yii::t('p2m/iso', 'Reset'), ['class' => 'btn btn-outline-secondary']) ?>
	</div>

	<?php ActiveForm::end(); ?>

</div>
